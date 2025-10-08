<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Page;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class PageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $data['pageTitle'] = 'All Pages';
        
        $pagesQuery = Page::query();
        
        // Filter by category if provided
        if ($request->has('category')) {
            $category = $request->category;
            $pagesQuery->where('category', $category);
            $data['pageTitle'] = ucfirst($category) . ' Pages';
            $data['currentCategory'] = $category;
        }
        
        $data['pages'] = $pagesQuery->orderBy('category', 'asc')
                                ->orderBy('order', 'asc')
                                ->orderBy('title', 'asc')
                                ->get();
                                
        return view('admin.pages.index', $data);
    }

    /**
     * Show the form for creating a new page.
     */
    public function create()
    {
        $data['pageTitle'] = 'Create Page';
        $data['categories'] = ['main', 'footer', 'policy', 'help', 'other'];
        $data['templates'] = ['default', 'full-width', 'sidebar'];
        $data['pages'] = Page::orderBy('title', 'asc')->get();
        return view('admin.pages.create', $data);
    }

    /**
     * Store a newly created page in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:pages,slug',
            'content' => 'required|string',
            'status' => 'required|boolean',
            'category' => 'required|string|in:main,footer,policy,help,other',
            'template' => 'required|string|in:default,full-width,sidebar',
            'order' => 'nullable|integer',
            'parent_id' => 'nullable|exists:pages,id',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $page = new Page();
        $page->title = $request->title;
        $page->slug = $request->slug ? Str::slug($request->slug) : Str::slug($request->title);
        $page->content = $request->content;
        $page->status = $request->status;
        $page->category = $request->category;
        $page->template = $request->template;
        $page->order = $request->order ?? 0;
        $page->parent_id = $request->parent_id;
        $page->meta_title = $request->meta_title ?? $request->title;
        $page->meta_description = $request->meta_description;
        $page->meta_keywords = $request->meta_keywords;
        $page->created_by = Auth::id();
        $page->updated_by = Auth::id();
        $page->save();

        session()->flash('message', 'Page created successfully');
        return redirect()->route('admin.pages.index');
    }

    /**
     * Display the specified page.
     */
    public function show(Page $page)
    {
        $data['pageTitle'] = $page->title;
        $data['page'] = $page;
        return view('admin.pages.show', $data);
    }

    public function edit($id)
    {
        $data['pageTitle'] = 'Edit Page';
        $data['page'] = Page::find($id);

        $data['categories'] = ['main', 'footer', 'policy', 'help', 'other'];
        $data['templates'] = ['default', 'full-width', 'sidebar'];
        $data['pages'] = Page::where('id', '!=', $id)
                           ->orderBy('title', 'asc')
                           ->get();
        return view('admin.pages.edit', $data);
    }
    
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:pages,slug,' . $id,
            'content' => 'required|string',
            'status' => 'required|boolean',
            'category' => 'required|string|in:main,footer,policy,help,other',
            'template' => 'required|string|in:default,full-width,sidebar',
            'order' => 'nullable|integer',
            'parent_id' => 'nullable|exists:pages,id',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Prevent selecting self as parent
        if ($request->parent_id == $id) {
            return redirect()->back()
                ->withErrors(['parent_id' => 'A page cannot be its own parent.'])
                ->withInput();
        }
        $page=Page::find($id);
        $page->title = $request->title;
        $page->slug = $request->slug ? Str::slug($request->slug) : Str::slug($request->title);
        $page->content = $request->content;
        $page->status = $request->status;
        $page->category = $request->category;
        $page->template = $request->template;
        $page->order = $request->order ?? 0;
        $page->parent_id = $request->parent_id;
        $page->meta_title = $request->meta_title ?? $request->title;
        $page->meta_description = $request->meta_description;
        $page->meta_keywords = $request->meta_keywords;
        $page->updated_by = Auth::id();
        $page->save();

        session()->flash('message', 'Page updated successfully');
        return redirect()->route('admin.pages.index');
    }
    
    public function updateOrder(Request $request)
    {
        $ids = $request->ids;
        $order = 1;

        foreach ($ids as $id) {
            Page::where('id', $id)->update(['order' => $order]);
            $order++;
        }

        return response()->json(['success' => true]);
    }

    /**
     * Remove the specified page from storage.
     */
    // public function destroy(Page $page)
    // {
    //     $page->delete();
        
    //     session()->flash('message', 'Page deleted successfully');
    //     return redirect()->route('admin.pages.index');
    // }

    /**
     * Upload an image from CKEditor.
     */
    public function uploadImage(Request $request)
    {
        if ($request->hasFile('upload')) {
            $originName = $request->file('upload')->getClientOriginalName();
            $fileName = pathinfo($originName, PATHINFO_FILENAME);
            $extension = $request->file('upload')->getClientOriginalExtension();
            $fileName = $fileName . '_' . time() . '.' . $extension;
        
            $request->file('upload')->move(public_path('uploads/pages'), $fileName);
   
            $CKEditorFuncNum = $request->input('CKEditorFuncNum');
            $url = asset('uploads/pages/' . $fileName);
            $msg = 'Image uploaded successfully';
            $response = "<script>window.parent.CKEDITOR.tools.callFunction($CKEditorFuncNum, '$url', '$msg')</script>";
               
            @header('Content-type: text/html; charset=utf-8');
            return $response;
        }
        
        return response()->json(['error' => 'No image file uploaded'], 400);
    }
}
