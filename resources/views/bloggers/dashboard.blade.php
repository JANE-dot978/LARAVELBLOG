@extends('layouts.blogger')

@section('content')
<div class="container">
    <h2 class="mb-4">Welcome, {{ Auth::user()->name }} 👋</h2>

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h5>Total Blogs</h5>
                    <h3>{{ \App\Models\Blog::where('user_id', Auth::id())->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h5>Add New Blog</h5>
                    <a href="{{ route('blogs.create') }}" class="btn btn-primary">Create Blog</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
