@extends('frontend.app')
@section('content')
<section class="bg-gradient-to-r from-indigo-500 to-purple-500 text-white text-center py-16">
    <h1 class="text-4xl font-bold mb-3">Get in Touch</h1>
    <p class="text-lg">We’d love to hear from yphpou! Send us a message below.</p>
  </section>

  <!-- 📬 Contact Form -->
  <section class="container mx-auto py-16 px-6">
    <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-lg p-8">
      <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Contact Us</h2>

      <form>
        

        <div class="grid md:grid-cols-2 gap-6">
          <div>
            <label class="block text-gray-700 mb-2">Full Name</label>
            <input type="text" name="name" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Your Name" required>
          </div>
          <div>
            <label class="block text-gray-700 mb-2">Email Address</label>
            <input type="email" name="email" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="your@email.com" required>
          </div>
        </div>

        <div class="mt-6">
          <label class="block text-gray-700 mb-2">Subject</label>
          <input type="text" name="subject" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Message subject" required>
        </div>

        <div class="mt-6">
          <label class="block text-gray-700 mb-2">Message</label>
          <textarea name="message" rows="5" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Write your message here..." required></textarea>
        </div>

        <div class="text-center mt-8">
          <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">
            Send Message
          </button>
        </div>
      </form>
    </div>
  </section>

  <!-- 🗺️ Map / Location -->
  <section class="mt-12">
    <iframe 
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15955.16536230286!2d36.819!3d-1.286!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x182f10d8f55e9b2f%3A0x9d0f15f1f032ae6a!2sNairobi%2C%20Kenya!5e0!3m2!1sen!2ske!4v1660000000000"
      width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy">
    </iframe>
  </section>
  @endsection
