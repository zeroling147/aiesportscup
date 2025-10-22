<?php

namespace App\Http\Controllers\Admin;

use App\Models\Banner;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class BannerController extends Controller
{
    public function index()
    {
        $data['pageTitle'] = 'All Banners';
        $data['banners'] = Banner::orderBy('sort_order', 'asc')->get();
        return view('admin.banners.index',$data);
    }

    public function create()
    {
        $data['pageTitle'] = 'Create Banner';
        return view('admin.banners.create', $data);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'image' => 'required',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:50',
            'button_url' => 'nullable|string|max:255',
            'text_color' => 'nullable|string|max:20',
        ]);
        
        $banner = New Banner;
        $banner->status = $request->status ?? 1;
        $banner->title = $request->title;
        $banner->subtitle = $request->subtitle;
        $banner->button_text = $request->button_text;
        $banner->button_url = $request->button_url;
        $banner->text_color = $request->text_color ?? '#ffffff';
        $banner->sort_order = $request->sort_order ?? 0;
        
        $image = $request->file('image');
        if (!empty($image)) {
            $banner->image = storeMedia($image, 'banner');
        }
        
        $res = $banner->save();
        if($res)
        {
            session()->flash('message', 'Banner created successfully');
            return redirect()->route('admin.banners.index');
        }
    }
    
    public function edit($id)
    {
        $data['pageTitle'] = 'Edit Banner';
        $data['banner'] = Banner::findOrFail($id);
        return view('admin.banners.edit',$data);
    }
    
    public function update($id, Request $request)
    {
        $banner = Banner::findOrFail($id);

        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:50',
            'button_url' => 'nullable|string|max:255',
            'text_color' => 'nullable|string|max:20',
        ]);

        $banner->status = $request->status ?? 1;
        $banner->title = $request->title;
        $banner->subtitle = $request->subtitle;
        $banner->button_text = $request->button_text;
        $banner->button_url = $request->button_url;
        $banner->text_color = $request->text_color ?? '#ffffff';
        $banner->sort_order = $request->sort_order ?? 0;
        
        $image = $request->file('image');
        if (!empty($image)) {
            $banner->image = storeMedia($image, 'banner');
        }
        
        $res = $banner->update();
        if($res)
        {
            session()->flash('message', 'Banner updated successfully');
            return redirect()->route('admin.banners.index');
        }
    }
    
    public function delete($id)
    {
        $res = Banner::where('id',$id)->delete();
        if($res)
        {
            session()->flash('message', 'Banner deleted successfully');
            return redirect()->route('admin.banners.index');
        }
    }
    
    public function updateOrder(Request $request)
    {
        // Add detailed debug logging
        \Log::info('Banner updateOrder called', [
            'user_id' => auth()->id(),
            'user_authenticated' => auth()->check(),
            'request_data' => $request->all(),
            'headers' => $request->headers->all(),
            'session_id' => session()->getId(),
            'csrf_token' => $request->header('X-CSRF-TOKEN'),
            'timestamp' => now()->toISOString()
        ]);

        // Check user authentication
        if (!auth()->check()) {
            \Log::warning('Unauthenticated user trying to access updateOrder');
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated. Please login first.',
                'redirect' => route('login')
            ], 401);
        }

        try {
            $request->validate([
                'ids' => 'required|string'
            ]);
            
            $ids = explode(',', $request->input('ids'));
            $ids = array_filter($ids); // Remove empty values
            
            if (empty($ids)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No banner IDs provided'
                ], 400);
            }
            
            \DB::beginTransaction();
            
            foreach ($ids as $index => $id) {
                $sortOrder = $index + 1; // Start sorting from 1
                
                Banner::where('id', $id)->update(['sort_order' => $sortOrder]);
            }
            
            \DB::commit();
            
            \Log::info('Banner order updated successfully', [
                'updated_count' => count($ids),
                'ids' => $ids,
                'user_id' => auth()->id()
            ]);
            
            return response()->json([
                'success' => true, 
                'message' => 'Banner order updated successfully',
                'data' => [
                    'updated_count' => count($ids),
                    'ids' => $ids
                ]
            ]);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Banner updateOrder validation failed', [
                'errors' => $e->errors(),
                'user_id' => auth()->id()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
            
        } catch (\Exception $e) {
            \DB::rollback();
            
            \Log::error('Banner updateOrder failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all(),
                'user_id' => auth()->id()
            ]);
            
            return response()->json([
                'success' => false, 
                'message' => 'Failed to update banner order: ' . $e->getMessage()
            ], 500);
        }
    }
}
