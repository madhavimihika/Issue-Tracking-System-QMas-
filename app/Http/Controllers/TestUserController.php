<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TestUser;  // Change from User to TestUser
use Illuminate\Support\Facades\Hash;

class TestUserController extends Controller
{
    public function showForm(){
        return view('testUser');  // or testWindow based on your file
    }
public function saveTestUser(Request $request)
{
    try {
        // Validate
        $validated = $request->validate([
            'first_name' => 'required|min:3|max:255',
            'last_name' => 'required|min:3|max:255',
            'email' => 'required|email|unique:test_user',
            'nic' => 'required|unique:test_user',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|min:8|confirmed',
            'terms' => 'required|accepted',
        ], [
            'terms.accepted' => 'You must accept the terms and conditions.',
        ]);

        // Method 1: Create without mass assignment
        $user = new TestUser();
        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        $user->email = $request->email;
        $user->nic = $request->nic;
        $user->phone = $request->phone;
        $user->password = Hash::make($request->password);
        $user->save();

        // Method 2: OR use create with only specific fields
        // $user = TestUser::create([
        //     'first_name' => $request->first_name,
        //     'last_name' => $request->last_name,
        //     'email' => $request->email,
        //     'nic' => $request->nic,
        //     'phone' => $request->phone,
        //     'password' => Hash::make($request->password),
        // ]);

        return redirect()->back()->with('success', 'User created successfully!');
        
    } catch (\Exception $e) {
        return redirect()->back()
            ->withInput()
            ->withErrors(['error' => 'Failed to create user: ' . $e->getMessage()]);
    }
}
}