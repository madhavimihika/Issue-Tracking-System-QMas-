<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    /**
     * Display a listing of services
     */
    public function index()
    {
        $services = Service::orderBy('priority', 'asc')->paginate(15);
        return view('admin.services.index', compact('services'));
    }

    /**
     * Show the form for creating a new service
     */
    public function create()
    {
        return view('admin.services.create');
    }

    /**
     * Store a newly created service
     */
    public function store(Request $request)
    {
        $request->validate([
            'service_code' => 'required|string|max:50|unique:services',
            'service_name' => 'required|string|max:255',
            'icon_class' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'priority' => 'nullable|integer',
        ]);

        $service = Service::create([
            'service_code' => strtoupper($request->service_code),
            'service_name' => $request->service_name,
            'icon_class' => $request->icon_class ?: 'bi-building',
            'description' => $request->description,
            'is_active' => $request->has('is_active'),
            'priority' => $request->priority ?? Service::max('priority') + 1,
        ]);

        return redirect()->route('admin.services.index')
            ->with('success', 'Service "' . $service->service_name . '" created successfully!');
    }

    /**
     * Show the form for editing the specified service
     */
    public function edit($id)
    {
        $service = Service::findOrFail($id);
        return view('admin.services.edit', compact('service'));
    }

    /**
     * Update the specified service
     */
    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $request->validate([
            'service_code' => 'required|string|max:50|unique:services,service_code,' . $id,
            'service_name' => 'required|string|max:255',
            'icon_class' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'priority' => 'nullable|integer',
        ]);

        $service->update([
            'service_code' => strtoupper($request->service_code),
            'service_name' => $request->service_name,
            'icon_class' => $request->icon_class ?: 'bi-building',
            'description' => $request->description,
            'is_active' => $request->has('is_active'),
            'priority' => $request->priority,
        ]);

        return redirect()->route('admin.services.index')
            ->with('success', 'Service "' . $service->service_name . '" updated successfully!');
    }

    /**
     * Remove the specified service
     */
    public function destroy($id)
    {
        $service = Service::findOrFail($id);
        
        // Check if service has categories
        if ($service->categories()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete service. It has ' . $service->categories()->count() . ' categories associated.'
            ], 400);
        }

        $serviceName = $service->service_name;
        $service->delete();

        return response()->json([
            'success' => true,
            'message' => 'Service "' . $serviceName . '" deleted successfully!'
        ]);
    }

    /**
     * Toggle service status
     */
    public function toggleStatus($id)
    {
        $service = Service::findOrFail($id);
        $service->is_active = !$service->is_active;
        $service->save();

        return response()->json([
            'success' => true,
            'is_active' => $service->is_active,
            'message' => 'Service status updated!'
        ]);
    }

    /**
     * Get all active services (for API)
     */
    public function getActiveServices()
    {
        $services = Service::where('is_active', true)
            ->orderBy('priority', 'asc')
            ->get();
        return response()->json($services);
    }
}