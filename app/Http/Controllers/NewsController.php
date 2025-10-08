<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $perPage = 9;
        $page = $request->get('page', 1);
        $offset = ($page - 1) * $perPage;
        
        $search = $request->get('search');
        
        $blog = new Blog();
        $blogs = $blog->getBlogs($offset, $perPage, $search);
        $totalBlogs = Blog::where('status', 1)->count();
        
        $data = [
            'blogs' => $blogs,
            'total' => $totalBlogs,
            'perPage' => $perPage,
            'currentPage' => $page,
            'lastPage' => ceil($totalBlogs / $perPage),
            'search' => $search
        ];
        
        return view('front_end.news.index', $data);
    }
    
    public function show($slug)
    {
        $blog = Blog::where('slug', $slug)->where('status', 1)->first();
        
        if (!$blog) {
            abort(404);
        }
        
        $blog->image = getMedia($blog->image);
        
        // Get related posts based on tags
        $relatedBlogs = [];
        if ($blog->tags) {
            $tagArray = explode(',', $blog->tags);
            $relatedBlogs = Blog::where('id', '!=', $blog->id)
                ->where('status', 1)
                ->where(function ($query) use ($tagArray) {
                    foreach ($tagArray as $tag) {
                        $query->orWhere('tags', 'like', '%' . trim($tag) . '%');
                    }
                })
                ->limit(3)
                ->get();
                
            foreach ($relatedBlogs as $related) {
                $related->image = getMedia($related->image);
            }
        }
        
        $data = [
            'blog' => $blog,
            'recentBlogs' => $relatedBlogs
        ];
        
        return view('front_end.news.show', $data);
    }
} 