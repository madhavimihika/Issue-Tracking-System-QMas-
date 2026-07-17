<?php

namespace App\Http\Controllers;

use App\Models\testFormServices;
use App\Http\Requests\StoretestFormServicesRequest;
use App\Http\Requests\UpdatetestFormServicesRequest;

class TestFormServicesController extends Controller
{
    
    public function index()
    {
        
    }

    
    public function create()
    {
        
    }

    
   public function store(StoretestFormServicesRequest $request)
{
    $service = testFormServices::create([
        'service_name' => $request->service_name,
        'service_description' => $request->service_description,
        'service_type' => $request->service_type,
    ]);

    return view('testFormCard', compact('service'));
}

    
    public function show(testFormServices $testFormServices)
    {
        
    }

    
    public function edit(testFormServices $testFormServices)
    {
        
    }

    
    public function update(UpdatetestFormServicesRequest $request, testFormServices $testFormServices)
    {
        
    }


    public function destroy(testFormServices $testFormServices)
    {
        
    }
}
