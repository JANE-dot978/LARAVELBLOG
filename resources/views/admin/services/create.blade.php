@extends('adminn.app')

@section('content')
<section class="max-w-2xl mx-auto py-12">
  <h1 class="text-3xl font-bold mb-6">Add New Service</h1>

  <form action="{{ route('services.store') }}" method="POST" class="bg-white p-6 rounded-lg shadow-md">
    @csrf

    <div class="mb-4">
      <label class="block text-gray-700 mb-2">Service Name</label>
      <input type="text" name="name" class="w-full border-gray-300 rounded-md shadow-sm" required>
    </div>

    <div class="mb-4">
      <label class="block text-gray-700 mb-2">Description</label>
      <textarea name="description" rows="4" class="w-full border-gray-300 rounded-md shadow-sm" required></textarea>
    </div>

    <div class="mb-4">
      <label class="block text-gray-700 mb-2">Price (Ksh)</label>
      <input type="number" name="price" class="w-full border-gray-300 rounded-md shadow-sm" required>
    </div>

    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Save Service</button>
  </form>
</section>
@endsection
