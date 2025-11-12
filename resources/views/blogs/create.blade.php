<form method="POST" action="{{ route('blogs.store') }}">
    @csrf
    <div>
        <label>Title</label>
        <input type="text" name="title" class="border rounded p-2 w-full" required>
    </div>

    <div class="mt-4">
        <label>Content</label>
        <textarea name="content" class="border rounded p-2 w-full" rows="5" required></textarea>
    </div>

    <button type="submit" class="mt-4 bg-blue-500 text-white px-4 py-2 rounded">Create Blog</button>
</form>
