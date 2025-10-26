@extends('frontend.app')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-center py-20 shadow-lg">
  <h1 class="text-5xl font-extrabold mb-4">Our Services</h1>
  <p class="text-lg text-indigo-100 max-w-2xl mx-auto">
    Explore the professional services we offer — crafted to make your life easier and your events unforgettable.
  </p>
</section>

<!-- Services Section -->
<section class="container mx-auto py-16 px-6">
  @if($services->count())
  <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-3">
    @foreach ($services as $item)
    <div class="group bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden transform hover:-translate-y-2">
      <div class="bg-gradient-to-r from-indigo-500 to-purple-500 h-3"></div>

      <div class="p-8 text-center">
        <div class="flex justify-center mb-5">
          <div class="bg-indigo-100 p-4 rounded-full group-hover:bg-indigo-200 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-indigo-600 group-hover:text-indigo-700" fill="none"
              viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M13 16h-1v-4h-1m4-4h-4m0 0H7v4h1m5 4h2m-3 4h3m-6 0h.01M13 12v8m0 0a9 9 0 11-9-9h9z" />
            </svg>
          </div>
        </div>

        <h3 class="text-2xl font-bold text-gray-800 mb-3 group-hover:text-indigo-600 transition">
          {{ $item->name }}
        </h3>
        <p class="text-gray-600 mb-6 leading-relaxed">
          {{ Str::limit($item->description, 120, '...') }}
        </p>
        <p class="text-xl font-semibold text-indigo-700 mb-4">
          Ksh {{ number_format($item->price, 2) }}
        </p>

        <a href="#" class="inline-block bg-indigo-600 text-white py-2 px-5 rounded-full text-sm font-medium hover:bg-indigo-700 transition">
          Learn More
        </a>
      </div>
    </div>
    @endforeach
  </div>

  <!-- Pagination -->
  <div class="mt-12 flex justify-center">
    {{ $services->links() }}
  </div>
  @else
  <div class="text-center py-16">
    <h2 class="text-2xl font-semibold text-gray-700 mb-3">No services available yet.</h2>
    <p class="text-gray-500">Please check back later as we keep adding new offerings.</p>
  </div>
  @endif
</section>

<!-- Animation -->
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const cards = document.querySelectorAll('.group');
    cards.forEach((card, index) => {
      card.style.opacity = '0';
      card.style.transform = 'translateY(20px)';
      setTimeout(() => {
        card.style.transition = 'all 0.5s ease-out';
        card.style.opacity = '1';
        card.style.transform = 'translateY(0)';
      }, index * 150);
    });
  });
</script>
@endsection
