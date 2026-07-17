<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;  

class BranchDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $userLocationName = $user->location ? $user->location->name : null;
        
        Log::info('Branch Dashboard - User: ' . $user->name . ', Location: ' . $userLocationName);
        
        // FIXED: Get complaints ASSIGNED TO this location (routed_to = user's location)
        $recentComplaints = Complaint::where('routed_to', $userLocationName)
            ->orWhere('receiver_location_name', $userLocationName)
            ->orderBy('submitted_at', 'desc')
            ->take(10)
            ->get();
        
        Log::info('Assigned complaints found: ' . $recentComplaints->count());
        
        // Stats for assigned complaints
        $stats = [
            'pending' => Complaint::where('routed_to', $userLocationName)->where('status', 'submitted')->count(),
            'in_progress' => Complaint::where('routed_to', $userLocationName)->where('status', 'in_progress')->count(),
            'resolved' => Complaint::where('routed_to', $userLocationName)->where('status', 'resolved')->count(),
            'total' => Complaint::where('routed_to', $userLocationName)->count(),
        ];

        return view('Dashboard.branchDashboard', compact('recentComplaints', 'stats'));
    }
}