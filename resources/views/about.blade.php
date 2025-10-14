@extends('frontend.app')
@section('content')
<section class="bg-gradient-to-r from-indigo-500 to-purple-500 text-white py-20 text-center">
    <h1 class="text-4xl font-bold mb-4">About Us</h1>
    <p class="text-lg max-w-2xl mx-auto">Learn more about our journey, mission, and the team behind MyBlog.</p>
  </section>

  <!-- 🙌 Our Story Section -->
  <section class="container mx-auto py-16 px-6">
    <div class="grid md:grid-cols-2 gap-10 items-center">
      <img src="https://source.unsplash.com/800x500/?team,people" alt="Our Team" class="rounded-2xl shadow-lg">
      <div>
        <h2 class="text-3xl font-bold mb-4 text-gray-800">Our Story</h2>
        <p class="text-gray-600 leading-relaxed mb-4">
          MyBlog started as a small passion project by a group of creative developers and writers who wanted to share their ideas and experiences with the world. Over time, it grew into a platform that empowers people to learn, grow, and stay inspired.
        </p>
        <p class="text-gray-600 leading-relaxed">
          Our goal is to create content that sparks curiosity, promotes self-growth, and shares valuable knowledge — especially in technology and innovation.
        </p>
      </div>
    </div>
  </section>

  <!-- 🚀 Mission & Vision Section -->
  <section class="bg-white py-16">
    <div class="container mx-auto px-6 text-center">
      <h2 class="text-3xl font-bold mb-10 text-gray-800">Our Mission & Vision</h2>
      <div class="grid md:grid-cols-2 gap-10">
        <div class="p-8 bg-gray-50 rounded-2xl shadow-sm hover:shadow-md transition">
          <h3 class="text-xl font-semibold mb-3 text-indigo-600">Our Mission</h3>
          <p class="text-gray-600">
            To inspire, educate, and connect people through well-crafted content that helps them explore new ideas and achieve their potential.
          </p>
        </div>
        <div class="p-8 bg-gray-50 rounded-2xl shadow-sm hover:shadow-md transition">
          <h3 class="text-xl font-semibold mb-3 text-indigo-600">Our Vision</h3>
          <p class="text-gray-600">
            To become one of the most trusted and engaging online platforms for tech insights, lifestyle inspiration, and creative storytelling.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- 👥 Team Section -->
  <section class="container mx-auto py-16 px-6 text-center">
    <h2 class="text-3xl font-bold mb-10 text-gray-800">Meet Our Team</h2>
    <div class="grid md:grid-cols-3 gap-8">
      <!-- Team Member -->
      <div class="bg-white rounded-2xl shadow hover:shadow-lg transition p-6">
        <img src="https://source.unsplash.com/200x200/?woman,portrait" alt="Team member" class="w-32 h-32 rounded-full mx-auto object-cover mb-4">
        <h3 class="text-xl font-semibold text-gray-800">Jane Doe</h3>
        <p class="text-indigo-600 mb-2">Founder & Developer</p>
        <p class="text-gray-600 text-sm">Passionate about building meaningful tech solutions and mentoring upcoming developers.</p>
      </div>
      <!-- Team Member -->
      <div class="bg-white rounded-2xl shadow hover:shadow-lg transition p-6">
        <img src="https://source.unsplash.com/200x200/?man,portrait" alt="Team member" class="w-32 h-32 rounded-full mx-auto object-cover mb-4">
        <h3 class="text-xl font-semibold text-gray-800">John Smith</h3>
        <p class="text-indigo-600 mb-2">Content Strategist</p>
        <p class="text-gray-600 text-sm">Writes insightful blogs about tech, productivity, and innovation trends.</p>
      </div>
      <!-- Team Member -->
      <div class="bg-white rounded-2xl shadow hover:shadow-lg transition p-6">
        <img src="https://source.unsplash.com/200x200/?developer,person" alt="Team member" class="w-32 h-32 rounded-full mx-auto object-cover mb-4">
        <h3 class="text-xl font-semibold text-gray-800">Sarah Lee</h3>
        <p class="text-indigo-600 mb-2">Designer</p>
        <p class="text-gray-600 text-sm">Creates visually stunning interfaces and brings ideas to life through design.</p>
      </div>
    </div>
  </section>

  <!-- 💬 Call to Action -->
  <section class="bg-indigo-600 text-white py-16 text-center">
    <h2 class="text-3xl font-semibold mb-4">Want to Collaborate?</h2>
    <p class="mb-6">We’re always open to partnerships, guest writers, and creative ideas.</p>
    <a href="/contact" class="bg-white text-indigo-700 px-6 py-3 rounded-full font-semibold hover:bg-gray-100 transition">
      Contact Us
    </a>
  </section>
  @endsection