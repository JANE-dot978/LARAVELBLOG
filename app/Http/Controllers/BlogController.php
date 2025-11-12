<?php

// namespace App\Http\Controllers;

// use App\Models\Blog;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Auth;

// class BlogController extends Controller
// {
    /**
     * PUBLIC: Display all blogs (visible to everyone).
     */
    // public function publicIndex()
    // {
    //     $blogs = Blog::latest()->paginate(10);
    //     return view('frontend.blogs.index', compact('blogs'));
    // }

    /**
     * PUBLIC: Show a single blog post (visible to everyone).
     */
    // public function publicShow($id)
    // {
    //     $blog = Blog::findOrFail($id);
    //     return view('blogs.show', compact('blog'));
    // }

    /**
     * DASHBOARD: Display blogs in the dashboard (admin/blogger only).
     */
    // public function index()
    // {
        // Only accessible to logged-in users (admin/blogger)
    //     if (!Auth::check()) {
    //         return redirect()->route('login');
    //     }

    //     if (Auth::user()->role === 'admin') {
    //         $blogs = Blog::latest()->paginate(10);
    //     } else {
    //         $blogs = Blog::where('user_id', Auth::id())->latest()->paginate(10);
    //     }

    //     return view('blogs.index', compact('blogs'));
    // }

    /**
     * Show the form for creating a new blog.
     */
    // public function create()
    // {
    //     return view('blogs.create');
    // }

    /**
     * Store a newly created blog.
     */
    // public function store(Request $request)
    // {
    //     $validated = $request->validate([
    //         'title' => 'required|string|max:255',
    //         'content' => 'required|string',
    //     ]);

    //     Blog::create([
    //         'title' => $validated['title'],
    //         'content' => $validated['content'],
    //         'user_id' => Auth::id(),
    //     ]);

    //     return redirect()->route('blogs.index')->with('success', 'Blog created successfully!');
    // }

    /**
     * Show one blog post (for dashboard view).
     */
    // public function show(Blog $blog)
    // {
    //     if (Auth::user()->role !== 'admin' && $blog->user_id !== Auth::id()) {
    //         abort(403, 'Unauthorized');
    //     }

    //     return view('blogs.show', compact('blog'));
    // }

    /**
     * Edit a blog.
     */
    // public function edit(Blog $blog)
    // {
    //     if (Auth::user()->role !== 'admin' && $blog->user_id !== Auth::id()) {
    //         abort(403, 'Unauthorized');
    //     }

    //     return view('blogs.edit', compact('blog'));
    // }

    /**
     * Update blog.
     */
    // public function update(Request $request, Blog $blog)
    // {
    //     if (Auth::user()->role !== 'admin' && $blog->user_id !== Auth::id()) {
    //         abort(403, 'Unauthorized');
    //     }

    //     $validated = $request->validate([
    //         'title' => 'required|string|max:255',
    //         'content' => 'required|string',
    //     ]);

    //     $blog->update($validated);

    //     return redirect()->route('blogs.index')->with('success', 'Blog updated successfully!');
    // }

    /**
     * Delete blog.
     */
//     public function destroy(Blog $blog)
//     {
//         if (Auth::user()->role !== 'admin' && $blog->user_id !== Auth::id()) {
//             abort(403, 'Unauthorized');
//         }

//         $blog->delete();

//         return redirect()->route('blogs.index')->with('success', 'Blog deleted successfully!');
//     }
// }


namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BlogController extends Controller
{
    /** PUBLIC: Show all blogs */
    public function publicIndex()
    {
        $blogs = Blog::with('user')->latest()->paginate(10);
        return view('blogs.index', compact('blogs'));
    }

    /** PUBLIC: Show single blog */
    public function publicShow($id)
    {
        $blog = Blog::with('user')->findOrFail($id);
        return view('frontend.blogs.show', compact('blog'));
    }

    /** DASHBOARD: Blogger-only view */
    public function index()
    {
        $blogs = Blog::where('user_id', Auth::id())->latest()->paginate(10);
        return view('blogs.index', compact('blogs'));
    }

    public function create()
    {
        return view('blogs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        Blog::create([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('blogs.index')->with('success', 'Blog created successfully!');
    }

    // other edit, update, destroy methods same as before...
}

