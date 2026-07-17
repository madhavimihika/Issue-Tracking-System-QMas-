<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Dpmg;
use App\Models\Divsuprtnd;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class reportIssueFormController extends Controller
{
    /**
     * Display the test form with services
     */
    public function index()
    {
        $Services = [
            ['name' => 'SLT', 'category' => 'Payment'],
            ['name' => 'Water Bill', 'category' => 'Payment'],
            ['name' => 'Holiday Home', 'category' => 'Payment'],
            ['name' => 'User Registration', 'category' => 'User Management'],
            ['name' => 'NSB', 'category' => 'User Management'],
            ['name' => 'PMT', 'category' => 'Receipt'],
        ];
        return view('test', compact('Services'));
    }

    /**
     * Display the complaint report form
     */
    public function create()
    {
        $services = Service::all();
        $userLocation = null;
        if (Auth::check()) {
            $user = Auth::user();
            $userLocation = [
                'dpmg' => $user->dpmg_id ? Dpmg::find($user->dpmg_id) : null,
                'division' => $user->division_id ? Divsuprtnd::find($user->division_id) : null,
                'location' => $user->location_id ? Location::find($user->location_id) : null,
            ];
        }

        return view('reportIssueForm', compact('services', 'userLocation'));
    }

    /**
     * Store the complaint
     */
    public function store(Request $request)
    {
        // Validate request data
        $validated = $request->validate([
            'service' => 'nullable|string',
            'category' => 'nullable|string',
            'description' => 'required|string',
            'attachments' => 'nullable|array',
        ]);

        // Process the complaint
        // You can save to database here
        
        return redirect()->route('complaints.success')
                       ->with('success', 'Complaint submitted successfully');
    }
}

