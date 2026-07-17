<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Dpmg;
use App\Models\Divsuprtnd;
use App\Models\Location;

class Branch extends Model
{
    use HasFactory;

    protected $table = 'branch'; // Your table name
    
    protected $fillable = [
        'branch_code',
        'branch_name',
        'address',
        'telephone',
        'email',
        'district',
        'is_active',
        'dpmg_id',
        'division_id',
        'location_id',
    ];

    // A branch has many users
    public function users()
    {
        return $this->hasMany(User::class, 'branch_id');
    }

    // optional relations to location tables
    public function dpmg()
    {
        return $this->belongsTo(Dpmg::class, 'dpmg_id');
    }

    public function division()
    {
        return $this->belongsTo(Divsuprtnd::class, 'division_id');
    }

    public function location()
    {
        return $this->belongsTo(Location::class, 'location_id');
    }

    // Scope for active branches
    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }

    // Get formatted branch name with code
    public function getFullNameAttribute()
    {
        return $this->branch_name . ' (' . $this->branch_code . ')';
    }
}