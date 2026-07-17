<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BranchController extends Controller
{
    /**
     * Show the form for adding a new branch (for /addSubPo route)
     */
    public function showAddBranchForm()
    {
        
        $dpmgs = [];
        $divsuprtnds = [];
        $locations = [];

        try {
        if (Schema::hasTable('dpmgs')) {
            $dpmgs = DB::table('dpmgs')->select('id', 'name')->orderBy('name')->get();
        }
        if (Schema::hasTable('divsuprtnds')) {
            $divsuprtnds = DB::table('divsuprtnds')->select('id', 'name', 'dpmg_id')->orderBy('name')->get();
        }
        if (Schema::hasTable('locations')) {
            $locations = DB::table('locations')->select('location_id', 'name', 'shortcode', 'divsup_id')->orderBy('name')->get();
        }
    } catch (\Exception $e) {
        // ignore DB errors here — the view will simply have empty lists
    }

    // FIXED: Use 'addSubPo' instead of 'addBranchForm'
    return view('admin.addSubPo', compact('dpmgs', 'divsuprtnds', 'locations'));
}
    public function create()
    {
        return $this->showAddBranchForm();
    }

    /**
     * Store method (for adding new branches)
     */
    public function store(Request $request)
    {
        $request->validate([
            'branch_code' => 'nullable|unique:branches,branch_code',
            'branch_name' => 'nullable|string|max:255',
            'address' => 'required|string|max:500',
            'telephone' => 'nullable|string|max:20',
            'email' => 'nullable|email|unique:branches,email',
            'district' => 'nullable|string|max:100',
            'dpmg_id' => 'nullable|integer|exists:dpmgs,id',
            'division_id' => 'nullable|integer|exists:divsuprtnds,id',
            'location_id' => 'required_without_all:branch_code,branch_name|nullable|integer|exists:locations,location_id',
        ]);

        $branch = Branch::create([
            'branch_code' => $request->branch_code,
            'branch_name' => $request->branch_name,
            'address' => $request->address,
            'telephone' => $request->telephone,
            'email' => $request->email,
            'district' => $request->district,
            'is_active' => 1,
            'dpmg_id' => $request->dpmg_id,
            'division_id' => $request->division_id,
            'location_id' => $request->location_id,
        ]);

        return redirect()->route('branches.index')
                         ->with('success', 'Branch Added Successfully! Branch Code: ' . ($branch->branch_code ?? 'N/A'));
    }

    /**
     * Display a listing of all branches
     */
    public function index()
    {
        $branches = Branch::with(['dpmg', 'division', 'location'])
                         ->withCount('users')
                         ->orderBy('branch_name')
                         ->paginate(15);
        
        return view('branches.index', compact('branches'));
    }

    /**
     * Display the specified branch
     */
    public function show($id)
    {
        $branch = Branch::with(['users', 'dpmg', 'division', 'location'])
                       ->withCount('users')
                       ->findOrFail($id);
        
        return view('branches.show', compact('branch'));
    }

    /**
     * Show the form for editing the specified branch
     */
    public function edit($id)
    {
        $branch = Branch::findOrFail($id);
        
        // Load dropdown data
        $dpmgs = [];
        $divsuprtnds = [];
        $locations = [];

        try {
            if (Schema::hasTable('dpmgs')) {
                $dpmgs = DB::table('dpmgs')->select('id', 'name')->orderBy('name')->get();
            }
            if (Schema::hasTable('divsuprtnds')) {
                $divsuprtnds = DB::table('divsuprtnds')->select('id', 'name', 'dpmg_id')->orderBy('name')->get();
            }
            if (Schema::hasTable('locations')) {
                $locations = DB::table('locations')->select('location_id', 'name', 'shortcode', 'divsup_id')->orderBy('name')->get();
            }
        } catch (\Exception $e) {
            // ignore DB errors
        }
        
        return view('branches.edit', compact('branch', 'dpmgs', 'divsuprtnds', 'locations'));
    }

    /**
     * Update branch information
     */
    public function update(Request $request, $id)
    {
        $branch = Branch::findOrFail($id);
        
        $request->validate([
            'branch_code' => [
                'nullable',
                Rule::unique('branches', 'branch_code')->ignore($branch->id),
            ],
            'branch_name' => 'nullable|string|max:255',
            'address' => 'required|string|max:500',
            'telephone' => 'nullable|string|max:20',
            'email' => [
                'nullable',
                'email',
                Rule::unique('branches', 'email')->ignore($branch->id),
            ],
            'district' => 'nullable|string|max:100',
            'dpmg_id' => 'nullable|integer|exists:dpmgs,id',
            'division_id' => 'nullable|integer|exists:divsuprtnds,id',
            'location_id' => 'required_without_all:branch_code,branch_name|nullable|integer|exists:locations,location_id',
            'is_active' => 'sometimes|boolean',
        ]);

        $branch->update([
            'branch_code' => $request->branch_code,
            'branch_name' => $request->branch_name,
            'address' => $request->address,
            'telephone' => $request->telephone,
            'email' => $request->email,
            'district' => $request->district,
            'dpmg_id' => $request->dpmg_id,
            'division_id' => $request->division_id,
            'location_id' => $request->location_id,
            'is_active' => $request->has('is_active') ? $request->is_active : $branch->is_active,
        ]);

        return redirect()->route('branches.show', $branch->id)
                         ->with('success', 'Branch Updated Successfully!');
    }

    /**
     * Get active branches (for API/AJAX)
     */
    public function getActiveBranches()
    {
        $branches = Branch::where('is_active', 1)
                         ->orderBy('branch_name')
                         ->get(['id', 'branch_code', 'branch_name', 'district']);
        
        return response()->json($branches);
    }

    
    public function showRegistrationForm()
    {
        $dpmgs = [];
        $divsuprtnds = [];
        $locations = [];

        try {
            if (Schema::hasTable('dpmgs')) {
                $dpmgs = DB::table('dpmgs')->select('id', 'name')->orderBy('name')->get();
            }
            if (Schema::hasTable('divsuprtnds')) {
                $divsuprtnds = DB::table('divsuprtnds')->select('id', 'name', 'dpmg_id')->orderBy('name')->get();
            }
            if (Schema::hasTable('locations')) {
                $locations = DB::table('locations')->select('location_id', 'name', 'shortcode', 'divsup_id')->orderBy('name')->get();
            }
        } 
        catch (\Exception $e) {
            // ignore DB errors
        }
        return view('createAccount', compact('dpmgs', 'divsuprtnds', 'locations'));
    }


    public function getBranchesByDistrict($district)
    {
        $branches = Branch::where('district', $district)
                         ->where('is_active', 1)
                         ->orderBy('branch_name')
                         ->get(['id', 'branch_code', 'branch_name']);
        
        return response()->json($branches);
    }

    public function toggleStatus($id)
    {
        $branch = Branch::findOrFail($id);
        $branch->is_active = !$branch->is_active;
        $branch->save();

        $status = $branch->is_active ? 'activated' : 'deactivated';
        return redirect()->back()->with('success', "Branch {$status} Successfully!");
    }

    
    public function destroy($id)
    {
        $branch = Branch::findOrFail($id);
        
        // Check if branch has users
        if ($branch->users()->count() > 0) {
            return redirect()->back()->with('error', 'Cannot delete branch with assigned users!');
        }
        
        // Check if branch has complaints
        if ($branch->complaints()->count() > 0) {
            return redirect()->back()->with('error', 'Cannot delete branch with associated complaints!');
        }
        
        $branch->delete(); // Using soft deletes if trait is used
        
        return redirect()->route('branches.index')
                         ->with('success', 'Branch Deleted Successfully!');
    }

    /**
     * Restore soft deleted branch
     */
    public function restore($id)
    {
        $branch = Branch::withTrashed()->findOrFail($id);
        $branch->restore();
        
        return redirect()->route('branches.show', $branch->id)
                         ->with('success', 'Branch restored successfully!');
    }

    /**
     * Generate unique branch code
     */
    public function generateBranchCode(Request $request)
    {
        $prefix = $request->get('prefix', 'BR');
        $lastBranch = Branch::orderBy('id', 'desc')->first();
        
        if ($lastBranch && preg_match('/\d+$/', $lastBranch->branch_code, $matches)) {
            $lastNumber = intval($matches[0]);
            $newNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '001';
        }
        
        $branchCode = $prefix . $newNumber;
        
        return response()->json(['branch_code' => $branchCode]);
    }
}