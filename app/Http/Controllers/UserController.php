<?php

namespace App\Http\Controllers;

use App\Models\User;

class UserController extends Controller
{
    public function showUsers(){
        $users = User::all();
        return view('users.show', compact('users'));
    }
}
