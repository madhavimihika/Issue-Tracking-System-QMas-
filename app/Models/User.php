<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * @method bool isSubPostMaster()
 * @method bool isPostMaster()
 * @method bool isAdminLevel()
 * @method bool canSendToAnyOffice()
 * @method bool canOnlySendToControlOffice()
 * @method \App\Models\Location|null getControlOffice()
 * @method array getAllowedSendingOffices()
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'first_name',
        'last_name',
        'name', 
        'email',
        'password',
        'nic', 
        'role',
        'dpmg_id',
        'division_id',
        'location_id',
        'branch_name',
        'division_name',
        'dpmg_name',
    ];

    // Relationships
    public function location()
    {
        return $this->belongsTo(Location::class, 'location_id', 'location_id');
    }

    public function division()
    {
        return $this->belongsTo(Divsuprtnd::class, 'division_id');
    }

    public function dpmg()
    {
        return $this->belongsTo(Dpmg::class, 'dpmg_id');
    }

    // ==========================================
    // USER TYPE DETECTION - FIXED
    // ==========================================

    public function isSubPostMaster()
    {
        return $this->location && $this->location->location_type === '1' && $this->location->class === 'Sub';
    }

    public function isPostMaster()
    {
        return $this->location && $this->location->location_type === '0' && in_array($this->location->class, ['Class I', 'Class II', 'Supra']);
    }

    public function isAdminLevel()
    {
        return in_array($this->role, ['admin', 'dpmg', 'pmg']);
    }

    public function isDSDivision()
    {
        // FIXED: Include all division-related roles
        return in_array($this->role, ['division_it', 'division_helpdesk', 'division_accounts', 'division_hr']);
    }

    public function isDPMG()
    {
        return $this->role === 'dpmg';
    }

    public function isPMG()
    {
        return $this->role === 'pmg';
    }

    public function isIT()
    {
        return $this->role === 'division_it';
    }

    public function isHelpDesk()
    {
        return $this->role === 'division_helpdesk';
    }

    public function isAccounts()
    {
        return $this->role === 'division_accounts';
    }

    public function isHR()
    {
        return $this->role === 'division_hr';
    }

    public function isRAO()
    {
        return $this->role === 'rao';
    }

    public function getReceivingOfficeName()
    {
        if ($this->isDPMG()) {
            return $this->dpmg?->name ?? 'DPMG';
        }

        if ($this->isPMG()) {
            return 'PMG';
        }

        if ($this->isDSDivision()) {
            return $this->division?->name;
        }

        if ($this->isSubPostMaster() || $this->isPostMaster()) {
            return $this->location?->name;
        }

        return null;
    }

    public function getReceivingOfficeType()
    {
        if ($this->isDPMG()) {
            return 'dpmg';
        }

        if ($this->isPMG()) {
            return 'pmg';
        }

        if ($this->isDSDivision()) {
            return 'division';
        }

        if ($this->isSubPostMaster() || $this->isPostMaster()) {
            return 'location';
        }

        return 'unknown';
    }

    /**
     * Get the control office for Sub Post Master
     */
    public function getControlOffice()
    {
        if ($this->isSubPostMaster() && $this->location) {
            // Method 1: Check if location has direct control_postoffice_id field
            if (isset($this->location->control_postoffice_id) && $this->location->control_postoffice_id) {
                $controlPostOffice = Location::where('location_id', $this->location->control_postoffice_id)
                    ->first();

                if ($controlPostOffice) {
                    return $controlPostOffice;
                }
            }
            
            // Method 2: Find parent Post Office by divsup_id
            $controlPostOffice = Location::where('divsup_id', $this->location->divsup_id)
                ->where('location_type', '0')
                ->whereIn('class', ['Class I', 'Class II', 'Supra'])
                ->first();
            
            if ($controlPostOffice) {
                return $controlPostOffice;
            }
            
            // Method 3: Fallback - return the DS Division if no post office found
            if ($this->location->divsup_id) {
                $division = Divsuprtnd::find($this->location->divsup_id);
                if ($division) {
                    return $division;
                }
            }
            
            // Method 4: Try to find by matching name pattern
            if (strpos($this->location->name, 'SPO') !== false) {
                $mainOfficeName = str_replace('SPO', 'Main', $this->location->name);
                $mainOfficeName = str_replace('Sub', '', $mainOfficeName);
                $mainOffice = Location::where('name', 'like', '%' . trim($mainOfficeName) . '%')
                    ->where('location_type', '0')
                    ->whereIn('class', ['Class I', 'Class II', 'Supra'])
                    ->first();
                
                if ($mainOffice) {
                    return $mainOffice;
                }
            }
        }

        return null;
    }

    public function createToken($name = 'API Token')
    {
        return \Illuminate\Support\Str::random(60);
    }

    public function getAllowedSendingOffices()
    {
        if ($this->isSubPostMaster()) {
            $controlOffice = $this->getControlOffice();
            return [
                'type' => 'restricted',
                'user_type' => 'sub_post_master',
                'can_send_anywhere' => false,
                'can_only_send_to_control' => true,
                'control_office' => $controlOffice ? [
                    'id' => $controlOffice instanceof Location ? ($controlOffice->location_id ?? $controlOffice->id) : ($controlOffice->id ?? null),
                    'name' => $controlOffice->name,
                    'type' => $controlOffice instanceof Location ? 'post_office' : 'division',
                    'code' => $controlOffice->shortcode ?? $controlOffice->code ?? '-'
                ] : null,
                'message' => 'You can only send complaints to your control post office'
            ];
        } 
        elseif ($this->isPostMaster() || $this->isAdminLevel()) {
            return [
                'type' => 'full_access',
                'user_type' => $this->isPostMaster() ? 'post_master' : 'admin_level',
                'can_send_anywhere' => true,
                'can_only_send_to_control' => false,
                'message' => 'You have full access to send complaints to any office'
            ];
        }
        
        return [
            'type' => 'unknown',
            'user_type' => 'unknown',
            'can_send_anywhere' => false,
            'can_only_send_to_control' => false,
            'message' => 'Unknown user type. Please contact administrator.'
        ];
    }
    
    // Get dashboard title based on role
    public function getDashboardTitle()
    {
        $role = $this->role;
        
        if ($role === 'pmg') {
            return 'PMG Dashboard';
        } elseif ($role === 'dpmg') {
            return 'DPMG Dashboard';
        } elseif (in_array($role, ['division_it', 'division_helpdesk', 'division_accounts'])) {
            return 'IT Division Dashboard';
        } elseif ($role === 'division_hr') {
            return 'HR Division Dashboard';
        } else {
            return 'Division Dashboard';
        }
    }
    public function getAuthIdentifierName()
{
    return 'nic'; // Use NIC for authentication instead of email
}
    
    // Get role display name
    public function getRoleDisplayName()
    {
        $role = $this->role;
        
        if ($role === 'pmg') {
            return 'Post Master General';
        } elseif ($role === 'dpmg') {
            return 'Deputy Post Master General';
        } elseif ($role === 'division_it') {
            return 'IT Division';
        } elseif ($role === 'division_helpdesk') {
            return 'Help Desk Division';
        } elseif ($role === 'division_accounts') {
            return 'Accounts Division';
        } elseif ($role === 'division_hr') {
            return 'HR Division';
        } elseif ($role === 'rao') {
            return 'Regional Accounts Office';
        } elseif ($this->isSubPostMaster()) {
            return 'Sub Post Master';
        } elseif ($this->isPostMaster()) {
            return 'Post Master';
        } else {
            return ucfirst(str_replace('_', ' ', $role));
        }
    }
}