<?php

namespace App\Http\Controllers\UserDashboard;

use App\Http\Controllers\Controller;
use App\Models\Channel;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ChannelController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get user's organizations
        $organizations = Organization::where('created_by', $user->id)->get();
        
        // Get user's channels (through organization association)
        $channels = Channel::whereIn('org_id', $organizations->pluck('id'))
                          ->with('organization')
                          ->get();
        
        return view('user_dashboard.channels.index', compact('channels', 'organizations'));
    }

    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'org_id' => 'required|exists:organizations,id',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'header' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'validation_error' => $validator->errors()
            ], 200);
        }

        $user = Auth::user();
        
        // Verify organization belongs to current user
        $organization = Organization::where('id', $request->org_id)
                                  ->where('created_by', $user->id)
                                  ->first();
        
        if (!$organization) {
            return response()->json([
                'status' => 400,
                'message' => 'Organization not found or not owned by user'
            ], 200);
        }

        $channelData = [
            'name' => $request->name,
            'org_id' => $request->org_id,
            'description' => $request->description,
            'user_id' => $user->id,
            'status' => 'active'
        ];

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $logo = $request->file('logo');
            $logoName = time() . '_logo.' . $logo->getClientOriginalExtension();
            $logo->move(public_path('uploads/channels'), $logoName);
            $channelData['logo'] = 'uploads/channels/' . $logoName;
        }

        // Handle header image upload
        if ($request->hasFile('header')) {
            $headerImage = $request->file('header');
            $headerName = time() . '_header.' . $headerImage->getClientOriginalExtension();
            $headerImage->move(public_path('uploads/channels'), $headerName);
            $channelData['header'] = 'uploads/channels/' . $headerName;
        }

        $channel = Channel::create($channelData);

        return response()->json([
            'status' => 200,
            'message' => 'Channel created successfully',
            'data' => $channel
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'org_id' => 'required|exists:organizations,id',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'header' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'validation_error' => $validator->errors()
            ], 200);
        }

        $user = Auth::user();
        
        // Get channel and verify ownership
        $channel = Channel::where('id', $id)
                         ->where('user_id', $user->id)
                         ->first();
        
        if (!$channel) {
            return response()->json([
                'status' => 400,
                'message' => 'Channel not found or not owned by user'
            ], 200);
        }

        // Verify organization belongs to current user
        $organization = Organization::where('id', $request->org_id)
                                  ->where('created_by', $user->id)
                                  ->first();
        
        if (!$organization) {
            return response()->json([
                'status' => 400,
                'message' => 'Organization not found or not owned by user'
            ], 200);
        }

        $updateData = [
            'name' => $request->name,
            'org_id' => $request->org_id,
            'description' => $request->description
        ];

        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Delete old logo
            if ($channel->logo && file_exists(public_path($channel->logo))) {
                unlink(public_path($channel->logo));
            }
            
            $logo = $request->file('logo');
            $logoName = time() . '_logo.' . $logo->getClientOriginalExtension();
            $logo->move(public_path('uploads/channels'), $logoName);
            $updateData['logo'] = 'uploads/channels/' . $logoName;
        }

        // Handle header image upload
        if ($request->hasFile('header')) {
            // Delete old header image
            if ($channel->header && file_exists(public_path($channel->header))) {
                unlink(public_path($channel->header));
            }
            
            $headerImage = $request->file('header');
            $headerName = time() . '_header.' . $headerImage->getClientOriginalExtension();
            $headerImage->move(public_path('uploads/channels'), $headerName);
            $updateData['header'] = 'uploads/channels/' . $headerName;
        }

        $channel->update($updateData);

        return response()->json([
            'status' => 200,
            'message' => 'Channel updated successfully',
            'data' => $channel
        ], 200);
    }

    public function delete($id)
    {
        $user = Auth::user();
        
        $channel = Channel::where('id', $id)
                         ->where('user_id', $user->id)
                         ->first();
        
        if (!$channel) {
            return response()->json([
                'status' => 400,
                'message' => 'Channel not found or not owned by user'
            ], 200);
        }

        // Delete related files
        if ($channel->logo && file_exists(public_path($channel->logo))) {
            unlink(public_path($channel->logo));
        }
        
        if ($channel->header_image && file_exists(public_path($channel->header_image))) {
            unlink(public_path($channel->header_image));
        }

        $channel->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Channel deleted successfully'
        ], 200);
    }
}