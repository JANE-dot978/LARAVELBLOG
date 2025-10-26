@extends('adminn.app')

@section('content')
<div class="flex min-h-screen">


    <!-- Main Content -->
    <div class="flex-1 bg-gray-100 p-6">
        <div class="flex justify-between items-center mb-6">
            <button id="menu-toggle" class="text-gray-800 text-xl">☰</button>
            <h5 class="text-gray-800 font-semibold">Welcome, {{ Auth::user()->name }}</h5>
        </div>

        <h2 class="text-3xl font-bold text-indigo-600 mb-6">Dashboard Overview</h2>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-indigo-600 text-white rounded-xl p-6 shadow hover:shadow-lg transition">
                <h5 class="text-lg font-medium">Total Services</h5>
                <h3 class="text-3xl font-bold mt-2">{{ \App\Models\Service::count() }}</h3>
                <a href="{{ route('services.index') }}" class="inline-block mt-4 px-4 py-2 bg-white text-indigo-600 rounded hover:bg-gray-200 transition">View</a>
            </div>

            <div class="bg-purple-600 text-white rounded-xl p-6 shadow hover:shadow-lg transition">
                <h5 class="text-lg font-medium">Total Blogs</h5>
                <h3 class="text-3xl font-bold mt-2">{{ \App\Models\Blog::count() }}</h3>
                <a href="{{ url('/blog') }}" class="inline-block mt-4 px-4 py-2 bg-white text-purple-600 rounded hover:bg-gray-200 transition">View</a>
            </div>

            <div class="bg-green-600 text-white rounded-xl p-6 shadow hover:shadow-lg transition">
                <h5 class="text-lg font-medium">Profile Settings</h5>
                <h3 class="text-3xl font-bold mt-2">Edit Info</h3>
                <a href="{{ route('profile.edit') }}" class="inline-block mt-4 px-4 py-2 bg-white text-green-600 rounded hover:bg-gray-200 transition">Edit Profile</a>
            </div>
        </div>

        <!-- Manage Services Table -->
        <div class="bg-white rounded-xl shadow p-4">
            <div class="flex justify-between items-center mb-4">
                <h5 class="text-xl font-bold text-gray-700">Manage Services</h5>
                <a href="{{ route('services.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">+ Add New</a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full table-auto">
                    <thead class="bg-gray-800 text-white">
                        <tr>
                            <th class="px-4 py-2">#</th>
                            <th class="px-4 py-2">Title</th>
                            <th class="px-4 py-2">Description</th>
                            <th class="px-4 py-2">Created At</th>
                            <th class="px-4 py-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse(\App\Models\Service::latest()->get() as $service)
                            <tr class="hover:bg-gray-100">
                                <td class="px-4 py-2 text-center">{{ $loop->iteration }}</td>
                                <td class="px-4 py-2">{{ $service->title }}</td>
                                <td class="px-4 py-2">{{ Str::limit($service->description, 60) }}</td>
                                <td class="px-4 py-2">{{ $service->created_at->format('d M Y') }}</td>
                                <td class="px-4 py-2 flex gap-2">
                                    <a href="{{ route('services.edit', $service->id) }}" class="px-2 py-1 bg-yellow-400 text-white rounded hover:bg-yellow-500 transition">✏️ Edit</a>
                                    <form action="{{ route('services.destroy', $service->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition" onclick="return confirm('Are you sure you want to delete this service?')">🗑️ Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-gray-500">No services found yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById("menu-toggle").onclick = function() {
        document.getElementById("sidebar-wrapper").classList.toggle("hidden");
    };
</script>
@endsection
