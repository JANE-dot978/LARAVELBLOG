@extends('adminn.app')

@section('content')
<section class="max-w-3xl mx-auto py-12">
  <h1 class="text-4xl font-bold mb-4 text-indigo-700">{{ $service->name }}</h1>
  <p class="text-gray-700 mb-6">{{ $service->description }}</p>
  <p class="text-xl font-semibold">Price: Ksh {{ number_format($service->price, 2) }}</p>

  <div class="mt-8">
    <a href="{{ route('services.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600">Back</a>
    <a href="{{ route('services.edit', $service->id) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Edit</a>
  </div>
</section>
@endsection
