<?php

namespace App\Http\Controllers\Admin;

use App\Models\Blog;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class BlogController extends Controller
{
    public function index()
    {
        $data['pageTitle'] = 'All Blogs';
        return view('admin.blogs.index', $data);
    }

    public function list(Request $request)
    {
        if ($request->ajax()) {
            try {
                // Build base query
                $query = Blog::with('user');
                
                // Apply filters if provided
                if ($request->filled('status_filter')) {
                    $query->where('status', $request->status_filter);
                }
                
                if ($request->filled('date_filter')) {
                    $dateFilter = $request->date_filter;
                    switch ($dateFilter) {
                        case 'today':
                            $query->whereDate('created_at', today());
                            break;
                        case 'week':
                            $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                            break;
                        case 'month':
                            $query->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'));
                            break;
                        case 'year':
                            $query->whereYear('created_at', date('Y'));
                            break;
                    }
                }
                
                if ($request->filled('tag_filter')) {
                    $query->where('tags', 'LIKE', '%' . $request->tag_filter . '%');
                }
                
                $data = $query->latest()->get();
                
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('image', function ($data) {
                        $path = getMedia($data->image);
                        return "<img src='".$path."' height='60px' width='90px' class='img-thumbnail'>";
                    })
                    ->addColumn('author', function ($data) {
                        return $data->user ? $data->user->name : 'N/A';
                    })
                    ->addColumn('status', function ($data) {
                        if ($data->status == 1) {
                            return '<span class="badge bg-success">Published</span>';
                        } else {
                            return '<span class="badge bg-danger">Draft</span>';
                        }
                    })
                    ->addColumn('created_at', function ($data) {
                        return $data->created_at ? $data->created_at->format('M d, Y') : '-';
                    })
                    ->addColumn('action', function($row){
                        return '<div class="d-flex">
                            <a href="'.route('admin.blogs.edit', $row->id).'" class="btn btn-info btn-sm mr-1" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="'.route('admin.blogs.delete', $row->id).'" class="btn btn-danger btn-sm" 
                               onclick="return confirm(\'Are you sure you want to delete this blog?\');" title="Delete">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>';
                    })
                    ->rawColumns(['image', 'action', 'status'])
                    ->make(true);
            } catch (\Exception $e) {
                Log::error('Blog DataTable Error: ' . $e->getMessage());
                return response()->json(['error' => 'An error occurred while loading data: ' . $e->getMessage()], 500);
            }
        }
        
        return response()->json(['error' => 'Invalid request'], 400);
    }

    public function create()
    {
        $data['page_title'] = 'Add Blog';
        return view('admin.blogs.create', $data);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:191',
            'descriptions' => 'nullable',
            'image' => 'required|file|mimes:jpg,png,jpeg,gif',
            'status' => 'required|in:0,1',
            'tags' => 'nullable|string'
        ]);

        $blog = new Blog();
        $blog->user_id = Auth::id();
        $blog->title = $request->title;
        $blog->slug = Str::slug($request->title);
        $blog->descriptions = $request->descriptions;
        $blog->status = $request->status;
        $blog->tags = $request->tags;
        
        // Handle meta data if provided
        if ($request->has('meta')) {
            $blog->meta = $request->meta;
        }

        // Handle image upload
        $image = $request->file('image');
        if (!empty($image)) {
            $uploadPath = storeMedia($image, 'blog_image');
            $blog->image = $uploadPath;
        }

        $res = $blog->save();
        if($res)
        {
            session()->flash('message', 'New Blog post has been created');
            return redirect()->route('admin.blogs.index');
        }
    }

    public function edit($id)
    {
        $data['page_title'] = 'Edit Blog';
        $data['blog'] = Blog::find($id);
        return view('admin.blogs.edit', $data);
    }

    public function update($id, Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:191',
            'descriptions' => 'nullable',
            'image' => 'nullable|file|mimes:jpg,png,jpeg,gif',
            'status' => 'required|in:0,1',
            'tags' => 'nullable|string'
        ]);

        $blog = Blog::find($id);
        $blog->title = $request->title;
        
        // Only update slug if title changed
        if ($blog->title != $request->title) {
            $blog->slug = Str::slug($request->title);
        }
        
        $blog->descriptions = $request->descriptions;
        $blog->status = $request->status;
        $blog->tags = $request->tags;
        
        // Handle meta data if provided
        if ($request->has('meta')) {
            $blog->meta = $request->meta;
        }

        // Handle image upload
        $image = $request->file('image');
        if (!empty($image)) {
            $uploadPath = storeMedia($image, 'blog_image');
            $blog->image = $uploadPath;
        }

        $res = $blog->update();
        if($res)
        {
            session()->flash('message', 'Blog post has been updated');
            return redirect()->route('admin.blogs.index');
        }
    }

    public function delete($id)
    {
        $res = Blog::where('id', $id)->delete();
        if($res)
        {
            session()->flash('message', 'Blog post has been deleted');
            return redirect()->route('admin.blogs.index');
        }
    }
} 