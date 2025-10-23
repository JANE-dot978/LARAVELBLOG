@extends('frontend.app')

@section('content')

<section class="bg-gradient-to-r from-indigo-500 to-purple-500 text-white text-center py-16">
  <h1 class="text-4xl font-bold mb-3">Our Services</h1>
  <p class="text-lg">Explore the services we offer to make your life easier.</p>
</section>

<section class="container mx-auto py-16 px-6 grid md:grid-cols-3 gap-8">
  @foreach ($service as $item)
  <div class="bg-white rounded-2xl shadow hover:shadow-lg transition overflow-hidden p-6 text-center">
    <h3 class="text-2xl font-semibold text-indigo-600 mb-3">{{ $item->name }}</h3>
    <p class="text-gray-600 mb-4">{{ $item->description }}</p>
    <p class="font-bold text-gray-800">Ksh {{ number_format($item->price, 2) }}</p>
  </div>
  @endforeach
</section>

<!-- Pagination Links -->
<div class="pagination-links flex justify-center mt-8">
  {{ $service->links() }}
</div>

@endsection
