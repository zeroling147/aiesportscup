<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Display the specified page by slug.
     */
    public function show($slug)
    {
        $page = Page::where('slug', $slug)
                    ->where('status', 1)
                    ->firstOrFail();
        
        // Determine which template to use
        $template = 'pages.templates.' . $page->template;
        
        // Check if the template exists, default to the standard template if not
        if (!view()->exists($template)) {
            $template = 'pages.show';
        }
        
        return view($template, compact('page'));
    }
}
