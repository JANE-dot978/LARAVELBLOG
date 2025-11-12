@extends('frontend.app')

@section('content')
<div class="container mx-auto py-10 px-6">
    <div class="bg-white shadow-md rounded-lg p-6">
        <h1 class="text-3xl font-bold text-indigo-700 mb-4">{{ $blog->title }}</h1>
        <p class="text-gray-700 leading-relaxed">{{ $blog->content }}</p>
    </div>
    <a href="{{ route('public.blogs.index') }}" class="text-indigo-600 font-medium mt-4 inline-block hover:underline">← Back to Blogs</a>
</div>
@endsection
