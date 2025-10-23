<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    // Show all services
    public function index()
    {
        // Fetch all services from the database
        $service = Service::paginate(6);

        // Pass them to the view
        return view('service', compact('service'));
    }

    // Optional: Show a single service (for later use)
    public function show($id)
    {
        $service = Service::findOrFail($id);
        return view('service-detail', compact('service'));
    }
    public function create(){
        return view('admin.service.create');

    }
    public function store($request){
        $request->validate([
            'description'=> 'required|string',
            'price'=> 'required'
        ]);

    }
}
