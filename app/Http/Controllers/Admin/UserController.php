<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Helpers\HasUploader;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $data['pageTitle'] = 'All Users';
        return view('admin.users.index', $data);
    }
    public function list(Request $request)
    {
        if ($request->ajax()) {
            $data = User::orderBy('id','desc')->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('image', function ($data) {
                    return getMedia($data->image);
                })
                ->addColumn('action', function($row){
                    $actionBtn = "<a href='" . route('admin.users.assignroles', $row) . "'><i class='fa fa-lock text-warning m-1'></i></a>";
                    $actionBtn .= "<a href='" . route('admin.users.edit', $row) . "'><i class='fa fa-edit text-info m-1'></i></a>";
                    $actionBtn .= "<a href='" . route('admin.users.delete', $row) . "' onclick=\"return confirm('Are you sure you want to delete this record?');\"><i class='fa fa-trash text-danger m-1'></i></a>";

                return $actionBtn;
            })

                ->rawColumns(['action'])
                ->make(true);
        }
    }




    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|confirmed',
            'image' => 'nullable|image',
        ]);

        $user = User::create($request->except('image', 'password') + [
            'image' => $request->image ? $this->upload($request, 'image') : null,
            'password' => Hash::make($request->password),
        ]);

        $role = Role::where('name', $request->role)->first();
        $user->roles()->sync($role->id);

        sendNotification($user->id, route('admin.users.index', ['users' => $request->role]), __(ucfirst($request->role) . ' has been created.'), 'action', null, null, true);
        return response()->json([
            'message' => __(ucfirst($request->role) . ' created successfully'),
            'redirect' => route('admin.users.index', ['users' => $request->role])
        ]);
    }

    public function edit($id)
    {
        $data['user'] = User::find($id);

        return view('admin.users.edit', $data);
    }


    public function update(Request $request, $id)
    {
        // Find the user by ID
        $user = User::findOrFail($id);

        // Validate the incoming request
        $request->validate([
            'username' => 'nullable|string|max:150',
            'first_name' => 'nullable|string|max:191',
            'last_name' => 'nullable|string|max:191',
            'phone' => 'nullable|string|max:191',
            'gender' => 'required|in:male,female',
            'dob' => 'nullable|string|max:15',
            'user_type' => 'required|integer|in:1,2',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Update user details
        $user->username = $request->input('username');
        $user->first_name = $request->input('first_name');
        $user->last_name = $request->input('last_name');
        $user->phone = $request->input('phone');
        $user->gender = $request->input('gender');
        $user->dob = $request->input('dob');
        $user->user_type = $request->input('user_type');

        // Handle file upload for profile image if provided
        $image = $request->file('image');
        if (!empty($image)) {
            $user->image= storeMedia($image, 'avatar');
        }

        // Handle file upload for cover image if provided
        $cover = $request->file('cover');
        if (!empty($cover)) {
            $user->cover= storeMedia($cover, 'cover');
        }

        // Save the updated user details
        $user->save();

        // Redirect back with a success message
        return redirect()->route('admin.users.index')->with('message', 'User updated successfully.');
    }


    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('message', 'User updated successfully.');
    }

    public function deleteAll(Request $request)
    {
        User::whereIn('id', $request->ids)->delete();
        return response()->json([
            'message' => __('Selected Staff deleted successfully'),
            'redirect' => route('admin.users.index')
        ]);
    }
    public function assignroles($id)
    {
        $data['page_title'] = 'Assign Role';
        $data['user'] = User::findOrFail($id);
        $data['roles'] = Role::all();
        return view('admin.users.assignrole',$data);
    }
    public function allowroles(Request $request,$id)
    {
        $roles = $request->input('roles');
        $user = User::find($id);
        if($id!=1)
        {
            $user->syncRoles([$roles]);
            session()->flash('message', 'Role are synced  Successfully');
            return  redirect()->route('admin.users.index');
        }
        session()->flash('error', 'Can not update the admin role');
        return  redirect()->route('admin.users.index',1);


    }
}
