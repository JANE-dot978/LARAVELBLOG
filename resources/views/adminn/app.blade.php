<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    @vite('resources/css/app.css')
</head>
<body class="flex bg-gray-100 min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-900 text-white p-5 flex flex-col">
        <h2 class="text-xl font-bold mb-6">Admin Dashboard</h2>
        <nav class="flex flex-col gap-3">
            <a href="{{ route('dashboard') }}" class="hover:bg-gray-700 p-2 rounded">🏠 Dashboard</a>
            <a href="{{ route('services.index') }}" class="hover:bg-gray-700 p-2 rounded">🧾 Services</a>
            <a href="{{ route('services.create') }}" class="hover:bg-gray-700 p-2 rounded">➕ Add Service</a>
            <a href="{{ url('/blog') }}" class="hover:bg-gray-700 p-2 rounded">📰 Blogs</a>
            <a href="{{ url('/') }}" class="hover:bg-gray-700 p-2 rounded">🌐 View Website</a>
        </nav>

        <form method="POST" action="{{ route('logout') }}" class="mt-auto">
            @csrf
            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white p-2 mt-4 rounded">
                🚪 Logout
            </button>
        </form>
    </aside>

    <!-- Page Content -->
    <main class="flex-1 p-6">
        @yield('content')
    </main>

</body>
</html>
