<x-app-layout>
    <h1 class="text-3xl font-bold mb-4">Manage Your Blogs</h1>

    <a href="{{ route('blogs.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">+ New Blog</a>

    @forelse($blogs as $blog)
        <div class="mt-4 flex justify-between p-3 bg-gray-50 rounded shadow">
            <div>
                <h2 class="text-lg font-semibold">{{ $blog->title }}</h2>
            </div>
            <div>
                <a href="{{ route('blogs.edit', $blog->id) }}" class="text-blue-500">Edit</a>
                <form action="{{ route('blogs.destroy', $blog->id) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button class="text-red-500 ml-2">Delete</button>
                </form>
            </div>
        </div>
    @empty
        <p class="mt-4">No blogs yet. <a href="{{ route('blogs.create') }}" class="text-blue-500">Create one now</a>.</p>
    @endforelse
</x-app-layout>
