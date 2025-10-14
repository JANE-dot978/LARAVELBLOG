@extends('frontend.app')
@section('content')
<section class="bg-gradient-to-r from-indigo-500 to-purple-500 text-white text-center py-16">
    <h1 class="text-4xl font-bold mb-3">Our Latest Articles</h1>
    <p class="text-lg">Fresh insights, tips, and stories from our writers.</p>
  </section>

  <!-- 📰 Blog Posts -->
  <section class="container mx-auto py-16 px-6">
    <div class="grid md:grid-cols-3 gap-8">
      @foreach([1,2,3,4,5,6] as $post)
      <div class="bg-white rounded-2xl shadow hover:shadow-lg transition overflow-hidden">
        <img src="https://source.unsplash.com/800x400/?coding,{{ $post }}" alt="Blog image" class="w-full h-48 object-cover">
        <div class="p-6">
          <span class="text-sm text-gray-500">October {{ 10 + $post }}, 2025</span>
          <h3 class="text-xl font-semibold mt-2 mb-3">Sample Blog Post {{ $post }}</h3>
          <p class="text-gray-600 mb-4">This is a short excerpt of the blog post. You can link this to a single blog post page...</p>
          <a href="/blog/{{ $post }}" class="text-indigo-600 font-semibold hover:underline">Read More →</a>
        </div>
      </div>
      @endforeach
    </div>
  </section>

  <!-- 📩 Newsletter -->
  <section class="bg-indigo-600 py-12 text-center text-white">
    <h2 class="text-2xl font-semibold mb-4">Join Our Newsletter</h2>
    <p class="mb-6">Get the latest posts directly in your inbox.</p>
    <form class="flex justify-center">
      <input type="email" placeholder="Enter your email" class="w-64 px-4 py-2 rounded-l-md focus:outline-none text-gray-800" required>
      <button type="submit" class="bg-purple-700 px-4 py-2 rounded-r-md font-semibold hover:bg-purple-800 transition">Subscribe</button>
    </form>
  </section>
  @endsection