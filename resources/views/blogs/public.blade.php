@extends('frontend.app')

@section('content')
<section class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-center py-20 shadow-lg">
  <h1 class="text-5xl font-extrabold mb-4">Our Blogs</h1>
  <p class="text-lg text-indigo-100 max-w-2xl mx-auto">
    Explore inspiring stories, guides, and updates written by our bloggers.
  </p>
</section>

<section class="container mx-auto py-16 px-6">
  @if($blogs->count())
  <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-3">
    @foreach ($blogs as $blog)
    <div class="group bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden transform hover:-translate-y-2">
      <div class="bg-gradient-to-r from-indigo-500 to-purple-500 h-3"></div>

      <div class="p-8 text-center">
        <h3 class="text-2xl font-bold text-gray-800 mb-3 group-hover:text-indigo-600 transition">
          {{ $blog->title }}
        </h3>
        <p class="text-gray-600 mb-6 leading-relaxed">
          {{ Str::limit($blog->description, 120, '...') }}
        </p>
        <a href="{{ route('public.blogs.show', $blog->id) }}" class="inline-block bg-indigo-600 text-white py-2 px-5 rounded-full text-sm font-medium hover:bg-indigo-700 transition">
          Read More
        </a>
      </div>
    </div>
    @endforeach
  </div>

  <div class="mt-12 flex justify-center">
    {{ $blogs->links() }}
  </div>
  @else
  <div class="text-center py-16">
    <h2 class="text-2xl font-semibold text-gray-700 mb-3">No blogs available yet.</h2>
  </div>
  @endif
</section>
@endsection
