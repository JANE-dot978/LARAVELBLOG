@extends('frontend.app')

@section('content')
<section class="container mx-auto py-16 px-6">
    <article class="max-w-3xl mx-auto bg-white shadow rounded-2xl p-8">
        <h1 class="text-3xl font-bold text-indigo-700 mb-4">{{ $blog->title }}</h1>
        <p class="text-sm text-gray-500 mb-6">
            By {{ $blog->user->name ?? 'Unknown' }} • {{ $blog->created_at->format('F d, Y') }}
        </p>
        <div class="text-gray-700 leading-relaxed mb-8">
            {!! nl2br(e($blog->description)) !!}
        </div>
        <a href="{{ route('public.blogs.index') }}" 
           class="inline-block bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">
           ← Back to Blogs
        </a>
    </article>
</section>
@endsection
