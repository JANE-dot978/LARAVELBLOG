<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Blog;

class BloggerController extends Controller
{
    /**
     * Display the blogger's dashboard with their blogs.
     */
    public function dashboard()
    {
        // Fetch all blogs belonging to the currently authenticated user
        $blogs = Blog::where('user_id', Auth::id())->get();

        // Return the dashboard view and pass the blogs to it
        return view('bloggers.dashboard', compact('blogs'));
    }
    /**
 * Display all blogs publicly (anyone can view).
 */
public function publicIndex()
{
    $blogs = Blog::with('user') // eager load user info
                ->latest()
                ->paginate(6); // optional pagination

    return view('public.blogs.index', compact('blogs'));
}

/**
 * Display a single blog publicly.
 */
public function publicShow($id)
{
    $blog = Blog::with('user')->findOrFail($id);

    return view('public.blogs.show', compact('blog'));
}

}
