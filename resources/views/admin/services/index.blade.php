@extends('adminn.app')

@section('content')
<section class="py-12 px-8">
  <div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold">All Services</h1>
    <a href="{{ route('services.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">
      + Add Service
    </a>
  </div>

  <table class="min-w-full border border-gray-300 bg-white rounded-lg overflow-hidden">
    <thead class="bg-gray-100 text-gray-700">
      <tr>
        <th class="py-3 px-4 text-left">Name</th>
        <th class="py-3 px-4 text-left">Description</th>
        <th class="py-3 px-4 text-left">Price</th>
        <th class="py-3 px-4 text-center">Actions</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($services as $service)
      <tr class="border-t hover:bg-gray-50">
        <td class="py-3 px-4">{{ $service->name }}</td>
        <td class="py-3 px-4">{{ Str::limit($service->description, 40) }}</td>
        <td class="py-3 px-4">Ksh {{ number_format($service->price, 2) }}</td>
        <td class="py-3 px-4 text-center space-x-2">
          <a href="{{ route('services.show', $service->id) }}" class="text-blue-600 hover:underline">View</a>
          <a href="{{ route('services.edit', $service->id) }}" class="text-green-600 hover:underline">Edit</a>
          <form action="{{ route('services.destroy', $service->id) }}" method="POST" class="inline">
            @csrf
            @method('DELETE')
            <button class="text-red-600 hover:underline" onclick="return confirm('Delete this service?')">Delete</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>

  <div class="mt-6">
    {{ $services->links() }}
  </div>
</section>
@endsection
