<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function show($slug)
    {
        // Try to find page in DB, if not, maybe 404 or handle specially.
        // Assuming Admin creates pages with slugs 'sejarah', 'visi-misi', etc.
        $page = \App\Models\Page::where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('pages.show', compact('page'));
    }
}
