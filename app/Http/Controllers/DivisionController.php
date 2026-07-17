<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DivisionController extends Controller
{
    public function dashboard()
    {
        return view('divisionDashboard');
    }
}