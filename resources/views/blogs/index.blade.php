{{-- @extends('layouts.blogger')

@section('content')
<div class="container">
    <h3 class="mb-4">My Blogs</h3>
    <a href="{{ route('blogs.create') }}" class="btn btn-success mb-3">+ New Blog</a>

    @if($blogs->count())
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($blogs as $blog)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $blog->title }}</td>
                        <td>{{ $blog->created_at->format('d M, Y') }}</td>
                        <td>
                            <a href="{{ route('blogs.edit', $blog->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('blogs.destroy', $blog->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $blogs->links() }}
    @else
        <p>No blogs found. <a href="{{ route('blogs.create') }}">Create one now!</a></p>
    @endif
</div>
@endsection --}}
@extends('frontend.app')

@section('content')
<div class="container mx-auto py-10 px-6">
    <h1 class="text-3xl font-bold text-indigo-600 mb-6">Latest Blogs</h1>

    @if($blogs->count() > 0)
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($blogs as $blog)
                <div class="bg-white shadow-md rounded-lg p-5 hover:shadow-lg transition">
                    <h2 class="text-xl font-semibold mb-2">{{ $blog->title }}</h2>
                    <p class="text-gray-600 mb-4">{{ Str::limit($blog->content, 100) }}</p>
                    <a href="{{ route('public.blogs.show', $blog->id) }}" class="text-indigo-600 font-medium hover:underline">Read More →</a>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $blogs->links() }}
        </div>
    @else
        <p class="text-gray-600">No blogs available yet.</p>
    @endif
</div>
@endsection
