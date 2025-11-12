@extends('adminn.app')

@section('content')

<section class="max-w-3xl mx-auto py-12 px-6">
  <h1 class="text-3xl font-bold mb-6 text-gray-800">Edit Service</h1>

{{-- Success message --}}
@if (session('success')) <div class="mb-4 p-4 rounded-lg bg-green-100 border border-green-400 text-green-800">
{{ session('success') }} </div>
@endif

{{-- Validation errors --}}
@if ($errors->any()) <div class="mb-4 p-4 rounded-lg bg-red-100 border border-red-400 text-red-800"> <ul class="list-disc ml-5">
@foreach ($errors->all() as $error) <li>{{ $error }}</li>
@endforeach </ul> </div>
@endif

  <form action="{{ route('services.update', $service->id) }}" method="POST" class="bg-white p-8 rounded-2xl shadow-lg border border-gray-100">
    @csrf
    @method('PUT')

```
<div class="mb-6">
  <label class="block text-gray-700 font-medium mb-2">Service Name</label>
  <input type="text" name="name" value="{{ $service->name }}" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-indigo-400 focus:outline-none" required>
</div>

<div class="mb-6">
  <label class="block text-gray-700 font-medium mb-2">Description</label>
  <textarea name="description" rows="4" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-indigo-400 focus:outline-none" required>{{ $service->description }}</textarea>
</div>

<div class="mb-6">
  <label class="block text-gray-700 font-medium mb-2">Price (Ksh)</label>
  <input type="number" name="price" value="{{ $service->price }}" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-indigo-400 focus:outline-none" required>
</div>

<div class="flex items-center justify-between">
  <a href="{{ route('services.index') }}" class="px-4 py-2 rounded-md bg-gray-200 text-gray-800 hover:bg-gray-300 transition">← Back</a>

  <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700 shadow-sm transition">
    Update Service
  </button>
</div>
```

  </form>
</section>
@endsection
