@extends('frontend.app')

@section('content')

<section class="bg-gradient-to-r from-indigo-500 to-purple-500 text-white text-center py-16">
    <h1 class="text-4xl font-bold mb-3">Our Latest Articles</h1>
    <p class="text-lg">Fresh insights, tips, and stories from our writers.</p>
</section>

<!-- 📰 Blog Posts -->
<section class="container mx-auto py-16 px-6">
    <div class="grid md:grid-cols-3 gap-8">
        @forelse($blogs as $post)
        <div class="bg-white rounded-2xl shadow hover:shadow-lg transition overflow-hidden">
            
            <div class="p-6">
                <span class="text-sm text-gray-500">{{ $post->created_at->format('F d, Y') }}</span>
                <h3 class="text-xl font-semibold mt-2 mb-3">{{ $post->title }}</h3>
                <p class="text-gray-600 mb-4">{{ Str::limit($post->description, 100) }}</p>
                
                <a href="{{ route('public.blogs.show', $post->id) }}" 
                   class="text-indigo-600 font-semibold hover:underline">
                   Read More →
                </a>
            </div>

            <div class="bg-gray-100 px-6 py-3 text-sm text-gray-600">
                By {{ $post->user->name ?? 'Unknown' }}
            </div>
        </div>
        @empty
        <p class="col-span-3 text-center text-gray-500">No blog posts found yet.</p>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $blogs->links() }}
    </div>
</section>


@endsection
