<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Blog | My Laravel Project</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">

  <!-- 🌐 Navbar -->
  <header class="bg-white shadow-md">
    <nav class="container mx-auto flex justify-between items-center py-4 px-6">
      <a href="/" class="text-2xl font-bold text-indigo-600">MyBlog</a>
      <ul class="flex space-x-6 text-gray-700">
        <li><a href="/" class="hover:text-indigo-600">Home</a></li>

        {{-- <li><a href="{{ route('blogs.index') }}" class="hover:text-indigo-600">Blog</a></li> --}}
        {{-- <li><a href="{{ route('blogs.index') }}" class="hover:text-indigo-600">Blog</a></li> --}}
        <li><a href="{{ route('public.blogs.index') }}" class="hover:text-indigo-600">Blog</a></li>




        {{-- <li><a href="{{ route('blogs.index') }}" class="hover:text-indigo-600">Blog</a></li> --}}

        {{-- <li><a href="/blog" class="hover:text-indigo-600 font-semibold">Blog</a></li> --}}
        {{-- <li><a href="{{ route('public.blogs.index') }}">Blogs</a></li> --}}

        <li><a href="{{ route('services.index') }}" class="hover:text-indigo-600">Services</a></li>
        

        <li><a href="/about" class="hover:text-indigo-600">About</a></li>
        <li><a href="/contact" class="hover:text-indigo-600">Contact</a></li>
        <li><a href="/register" class="hover:text-indigo-600">register</a></li>
        <li><a href="/login" class="hover:text-indigo-600">login</a></li>
      </ul>
    </nav>
  </header>
  @yield('content')

  <!-- ⚙️ Footer -->
  <footer class="bg-gray-900 text-gray-400 py-8">
    <div class="container mx-auto text-center">
      <p>&copy; {{ date('Y') }} MyBlog. All rights reserved.</p>
      <div class="mt-3 flex justify-center space-x-4">
        <a href="#" class="hover:text-white">Facebook</a>
        <a href="#" class="hover:text-white">Twitter</a>
        <a href="#" class="hover:text-white">GitHub</a>
      </div>
    </div>
  </footer>

</body>
</html>
