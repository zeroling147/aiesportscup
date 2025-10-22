<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\HasUploader;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    use HasUploader;

    public function index()
    {
        $user = User::where('id',Auth::user()->id)->first();
        return view('admin.profile.index',compact('user'));
    }

    public function uploadPhoto(Request $request)
    {
        try {
            // Validate the uploaded file
            $request->validate([
                'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
                'type' => 'required|in:profile,cover'
            ]);

            $user = auth()->user();
            $photoType = $request->input('type');
            $uploadedFile = $request->file('photo');

            // Store the image
            $imagePath = storeMedia($uploadedFile, $photoType === 'profile' ? 'avatar' : 'cover');

            // Update user record
            if ($photoType === 'profile') {
                $user->update(['image' => $imagePath]);
            } else {
                $user->update(['cover' => $imagePath]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Photo uploaded successfully!',
                'image_url' => getMedia($imagePath),
                'user' => $user->fresh()
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'File validation failed: ' . implode(', ', $e->validator->errors()->all())
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Upload failed: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, string $id)
    {
        // Only validate required fields when they are present
        $rules = [];
        
        // Only validate text fields if they are present (for AJAX image upload)
        if ($request->has('first_name') || $request->has('last_name') || $request->has('email')) {
            $rules = array_merge($rules, [
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255', 
                'email' => 'required|email',
            ]);
        }
        
        // Always validate image fields if present
        if ($request->hasFile('image')) {
            $rules['image'] = 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048';
        }
        
        if ($request->hasFile('cover_photo')) {
            $rules['cover_photo'] = 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048';
        }
        
        $request->validate($rules);
        
        $user = User::findOrFail($id);
        
        // Handle password change
        if ($request->filled('password') || $request->filled('current_password')) {
            $request->validate([
                'current_password' => 'required|string',
                'password' => 'required|string|confirmed',
            ]);
        
            if (!Hash::check($request->current_password, $user->password)) {
                return response()->json(['message' => __('Current Password does not match with old password')], 422);
            }
        }
        
        $data = [];
        
        // Only update text fields if they are present
        if ($request->has('first_name')) $data['first_name'] = $request->first_name;
        if ($request->has('last_name')) $data['last_name'] = $request->last_name;
        if ($request->has('email')) $data['email'] = $request->email;
        
        // Handle profile image
        if ($request->hasFile('image')) {
            try {
                $data['image'] = storeMedia($request->file('image'), 'avatar');
            } catch (\Exception $e) {
                return response()->json(['message' => 'Profile image upload failed: ' . $e->getMessage()], 422);
            }
        }
        
        // Handle cover photo
        if ($request->hasFile('cover_photo')) {
            try {
                $data['cover'] = storeMedia($request->file('cover_photo'), 'cover');
            } catch (\Exception $e) {
                return response()->json(['message' => 'Cover photo upload failed: ' . $e->getMessage()], 422);
            }
        }
        
        // Handle password update if password is filled
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        
        // Only update if there's data to update
        if (!empty($data)) {
            $user->update($data);
        }
        
        return response()->json([
            'success' => true,
            'message' => __('Profile updated successfully'),
            'user' => $user->fresh()
        ]);
        
    }
}
