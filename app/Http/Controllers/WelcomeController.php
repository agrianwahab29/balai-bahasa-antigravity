<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function index()
    {
        $latestPosts = \App\Models\Post::where('is_published', true)->latest()->take(3)->get();
        $latestGalleries = \App\Models\Gallery::latest()->take(6)->get();

        return view('welcome', compact('latestPosts', 'latestGalleries'));
    }
}
