<nav class="flex flex-col mt-4 space-y-2">
    <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded hover:bg-gray-700 flex items-center">
        <i class="bi bi-speedometer2 mr-2"></i> Dashboard
    </a>
    <a href="{{ route('services.index') }}" class="px-4 py-2 rounded hover:bg-gray-700 flex items-center">
        <i class="bi bi-card-list mr-2"></i> Manage Services
    </a>
    <a href="{{ route('services.create') }}" class="px-4 py-2 rounded hover:bg-gray-700 flex items-center">
        <i class="bi bi-plus-circle mr-2"></i> Add Service
    </a>
    <a href="{{ url('/blog') }}" class="px-4 py-2 rounded hover:bg-gray-700 flex items-center">
        <i class="bi bi-newspaper mr-2"></i> Blogs
    </a>
    <a href="{{ url('/') }}" class="px-4 py-2 rounded hover:bg-gray-700 flex items-center">
        <i class="bi bi-globe2 mr-2"></i> View Website
    </a>
    <form method="POST" action="{{ route('logout') }}" class="mt-auto">
        @csrf
        <button type="submit" class="w-full px-4 py-2 bg-red-600 hover:bg-red-700 rounded flex items-center justify-center">
            <i class="bi bi-box-arrow-right mr-2"></i> Logout
        </button>
    </form>
</nav>
