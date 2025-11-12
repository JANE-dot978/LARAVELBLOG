<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $services = Service:: paginate('6');
        return response()->json([
            'success' => true,
            'data'=> $services
        ]);
       
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    // ✅ Validate incoming data
    $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'required|string',
        'price' => 'required|numeric|min:0',
    ]);

    // ✅ Create a new service record
    $service = Service::create($validatedData);

    // ✅ Return JSON response
    return response()->json([
        'success' => true,
        'message' => 'Service created successfully!',
        'data' => $service
    ], 201);
}
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, string $id)
{
    // ✅ Find the service
    $service = Service::find($id);

    if (!$service) {
        return response()->json([
            'success' => false,
            'message' => 'Service not found.'
        ], 404);
    }

    // ✅ Validate input
    $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'required|string',
        'price' => 'required|numeric|min:0',
    ]);

    // ✅ Update the record
    $service->update($validatedData);

    return response()->json([
        'success' => true,
        'message' => 'Service updated successfully!',
        'data' => $service
    ]);
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
{
    $service = Service::find($id);

    if (!$service) {
        return response()->json([
            'success' => false,
            'message' => 'Service not found.'
        ], 404);
    }

    $service->delete();

    return response()->json([
        'success' => true,
        'message' => 'Service deleted successfully!'
    ]);
}

}
