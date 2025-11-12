@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-3xl font-bold mb-4">User Dashboard</h1>
    <p class="text-gray-700">Hello, {{ Auth::user()->name }}!</p>

    <div class="mt-6 bg-white shadow-md rounded-lg p-4">
        <h2 class="text-xl font-semibold mb-2">Your Activity</h2>
        <ul class="list-disc list-inside text-gray-600">
            <li><a href="/blogs" class="text-blue-500">View Blogs</a></li>
            <li><a href="/services" class="text-blue-500">Explore Services</a></li>
        </ul>
    </div>
</div>
@endsection
