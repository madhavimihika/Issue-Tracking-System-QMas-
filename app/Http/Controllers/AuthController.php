<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Controllers\BranchController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showRegister()
    {
        return redirect()->action([BranchController::class, 'showRegistrationForm']);
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'nic' => 'required|string|unique:users',
            'password' => 'required|min:8|confirmed',
            'role' => 'nullable|in:branch_staff,division_it,division_helpdesk,dpmg,pmg,admin',
            'dpmg_id' => 'nullable|integer|exists:dpmgs,id',
            'division_id' => 'nullable|integer|exists:divsuprtnds,id',
            'location_id' => 'nullable|integer|exists:locations,location_id',
        ]);

        User::create([
            'name' => $request->first_name . ' ' . $request->last_name,
            'email' => $request->email,
            'nic' => $request->nic,
            'password' => Hash::make($request->password),
            'role' => $request->role ?? 'branch_staff',
            'dpmg_id' => $request->dpmg_id,
            'division_id' => $request->division_id,
            'location_id' => $request->location_id,
        ]);

        return redirect('/')->with('success', 'Account created successfully!');
    }

    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'nic' => 'required|string',
            'password' => 'required|string',
        ]);

        $credentials = ['nic' => $request->nic, 'password' => $request->password];
        
        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            $role = $user->role;
            
            // Role to Dashboard Mapping
            if ($role === 'pmg') {
                return redirect('/pmg/dashboard');
            } 
            elseif ($role === 'dpmg') {
                return redirect('/dpmg/dashboard');
            } 
            elseif ($role === 'division_it' || $role === 'division_helpdesk') {
                // Both IT and Help Desk go to Division Dashboard
                return redirect('/divisionDashboard');
            } 
           elseif ($role === 'admin') {
            return redirect('/adminDashboard');  // ADD THIS
        }  
            else {
                // branch_staff or any other role
                return redirect('/branchDashboard');
            }
        }

        return back()->withErrors([
            'nic' => 'The provided credentials do not match our records.',
        ])->onlyInput('nic');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}