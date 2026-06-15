<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $query = \App\Models\Post::where('is_published', true);

        if (request('search')) {
            $query->where('title', 'like', '%' . request('search') . '%')
                ->orWhere('content', 'like', '%' . request('search') . '%');
        }

        $posts = $query->latest()->paginate(9);
        return view('posts.index', compact('posts'));
    }

    public function show($slug)
    {
        $post = \App\Models\Post::where('slug', $slug)->where('is_published', true)->firstOrFail();
        $post->increment('view_count');

        $recentPosts = \App\Models\Post::where('id', '!=', $post->id)
            ->where('is_published', true)
            ->latest()
            ->take(5)
            ->get();

        return view('posts.show', compact('post', 'recentPosts'));
    }
}
