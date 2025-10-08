<?php

namespace App\Http\Controllers\Admin;

use App\Models\Organization;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class OrganizationController extends Controller
{
    public function index()
    {
        $data['page_title'] = "All Organizations";
        return view('admin.organizations.index',$data);
    }
    public function list(Request $request)
    {
        if ($request->ajax()) {
            $data = Organization::orderBy('id','desc')->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){

                    $actionBtn = '';

                    if (Auth::user()->can('edit-organization')) {
                        $actionBtn .= "<a href='" . route('admin.organizations.edit', $row) . "'><i class='fa fa-edit text-info m-1'></i></a>";
                    }
                    
                    if (Auth::user()->can('delete-organization')) {
                        $actionBtn .= "<a href='" . route('admin.organizations.delete', $row) . "' onclick=\"return confirm('Are you sure you want to delete this organization?');\">
                            <i class='fa fa-trash text-danger m-1'></i>
                        </a>";
                    }
                    
                    // ✅ Here you should check $actionBtn, not $buttons
                    if (empty($actionBtn)) {
                        $actionBtn = "<span class='text-danger'>Permission not granted</span>";
                    }
                    
                    return $actionBtn;
                               })

                ->rawColumns(['action'])
                ->make(true);
        }
    }
    public function edit($id)
    {
        $data['organization'] = Organization::findOrFail($id);
        return view('admin.organizations.edit',$data);
    }
    public function update(Request $request, $id)
    {
        // Find the organization by ID
        $organization = Organization::findOrFail($id);

        // Validate the incoming request
        $request->validate([
            'name' => 'required|string|max:200',
            'type' => 'required|integer|in:1,2',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string',
            'discord_invite_link' => 'nullable|url|max:500',
            'twitch_username' => 'nullable|string|max:200',
            'email' => 'nullable|email|max:200',
            'website' => 'nullable|url|max:200',
            'facebook' => 'nullable|url|max:200',
            'instagram' => 'nullable|url|max:200',
            'is_verified' => 'required|boolean',
        ]);

        // Update organization details
        $organization->name = $request->input('name');
        $organization->type = $request->input('type');
        $organization->description = $request->input('description');
        $organization->discord_invite_link = $request->input('discord_invite_link');
        $organization->twitch_username = $request->input('twitch_username');
        $organization->email = $request->input('email');
        $organization->website = $request->input('website');
        $organization->facebook = $request->input('facebook');
        $organization->instagram = $request->input('instagram');
        $organization->followers_count = $request->input('followers_count', 0);
        $organization->is_verified = $request->input('is_verified');

        // Handle file upload for logo if provided
        
        // Save the updated organization details
        $organization->save();

        // Redirect back with a success message
        return redirect()->route('admin.organizations.index')->with('message', 'Organization updated successfully.');
    }
    public function delete($id)
    {
        Organization::where('id',$id)->delete();

        return redirect()->route('admin.organizations.index')->with('message', 'Organization deleted successfully.');

    }

}
