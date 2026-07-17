<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        // Validate login credentials
        $credentials = $request->validate([
            'nic' => 'required|string',
            'password' => 'required|string',
        ]);

        // Debug - log the attempt
        \Log::info('Login attempt with NIC: ' . $credentials['nic']);
        
        // Check if user exists with this NIC
        $user = \App\Models\User::where('nic', $credentials['nic'])->first();
        
        if (!$user) {
            \Log::info('User NOT found for NIC: ' . $credentials['nic']);
            return back()->withErrors([
                'nic' => 'No account found with this NIC number.',
            ])->withInput($request->only('nic'));
        }

        \Log::info('User found: ' . $user->name);
        
        // Check password
        if (!Hash::check($credentials['password'], $user->password)) {
            \Log::info('Password mismatch for user: ' . $user->name);
            return back()->withErrors([
                'nic' => 'Invalid NIC or password.',
            ])->withInput($request->only('nic'));
        }

        // Login the user manually
        Auth::login($user, $request->has('remember'));
        
        \Log::info('Login successful for: ' . $user->name);
        
        // Redirect based on role
        switch ($user->role) {
            case 'admin':
                return redirect('/adminDashboard');
            case 'division_it':
            case 'division_helpdesk':
                return redirect('/divisionDashboard');
            case 'dpmg':
            case 'pmg':
                return redirect('/divisionDashboard');
            case 'branch_staff':
            default:
                return redirect('/branchDashboard');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login');
    }
}