@extends('frontend.app')
@section( 'content')
  <!-- 🖼️ Hero Section -->
  <section class="text-center py-16 bg-gradient-to-r from-indigo-500 to-purple-500 text-white">
    <h1 class="text-4xl font-bold mb-4">Welcome to Our Blog</h1>
    <p class="text-lg">Insights, stories, and updates from our creative world.</p>
  </section>

  <!-- 📰 Blog Posts Section -->
  <section class="container mx-auto py-12 px-6">
    <h2 class="text-3xl font-bold text-center mb-10 text-gray-800">Latest Posts</h2>

    <div class="grid md:grid-cols-3 gap-8">
      <!-- Blog Post Card -->
      <div class="bg-white rounded-2xl shadow hover:shadow-lg transition overflow-hidden">
        <img src="https://source.unsplash.com/800x400/?technology" alt="Post image" class="w-full h-48 object-cover">
        <div class="p-6">
          <span class="text-sm text-gray-500">October 13, 2025</span>
          <h3 class="text-xl font-semibold mt-2 mb-3">The Future of Web Development</h3>
          <p class="text-gray-600 mb-4">Explore the trends shaping modern web applications in 2025 and beyond...</p>
          <a href="#" class="text-indigo-600 font-semibold hover:underline">Read More →</a>
        </div>
      </div>

      <!-- Blog Post Card -->
      <div class="bg-white rounded-2xl shadow hover:shadow-lg transition overflow-hidden">
        <img src="https://source.unsplash.com/800x400/?coding" alt="Post image" class="w-full h-48 object-cover">
        <div class="p-6">
          <span class="text-sm text-gray-500">September 25, 2025</span>
          <h3 class="text-xl font-semibold mt-2 mb-3">Mastering Laravel for Beginners</h3>
          <p class="text-gray-600 mb-4">A simple and structured path to learning Laravel development effectively...</p>
          <a href="#" class="text-indigo-600 font-semibold hover:underline">Read More →</a>
        </div>
      </div>

      <!-- Blog Post Card -->
      <div class="bg-white rounded-2xl shadow hover:shadow-lg transition overflow-hidden">
        <img src="https://source.unsplash.com/800x400/?software" alt="Post image" class="w-full h-48 object-cover">
        <div class="p-6">
          <span class="text-sm text-gray-500">September 10, 2025</span>
          <h3 class="text-xl font-semibold mt-2 mb-3">Building APIs with Node.js</h3>
          <p class="text-gray-600 mb-4">Learn how to design and build efficient RESTful APIs using Node.js...</p>
          <a href="#" class="text-indigo-600 font-semibold hover:underline">Read More →</a>
        </div>
      </div>
    </div>
  </section>

  <!-- 📩 Newsletter -->
  <section class="bg-indigo-600 py-12 text-center text-white">
    <h2 class="text-2xl font-semibold mb-4">Join Our Newsletter</h2>
    <p class="mb-6">Get the latest articles directly in your inbox.</p>
    <form class="flex justify-center">
      <input type="email" placeholder="Enter your email" class="w-64 px-4 py-2 rounded-l-md focus:outline-none text-gray-800" required>
      <button type="submit" class="bg-purple-700 px-4 py-2 rounded-r-md font-semibold hover:bg-purple-800 transition">Subscribe</button>
    </form>
  </section>
  @endsection

  
