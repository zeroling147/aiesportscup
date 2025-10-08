<?php

namespace App\Http\Controllers\UserDashboard;

use App\Models\Organization;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class OrganizationController extends Controller
{
    public function myOrganizations()
    {
        $data['page_title'] = 'My Organizations';
        $data['organizations'] = Organization::where('created_by',Auth::id())->paginate(10);
        return view('user_dashboard.organization.my',$data);
    }
    public function createOrganization(Request $request)
    {
        $data['page_title'] = 'My Organizations';
        return view('user_dashboard.organization.create',$data);
    }
    public function edit($id)
    {
        $data['organization'] = Organization::find($id);
        $data['page_title'] = 'My Organizations';

        return view('user_dashboard.organization.edit',$data);
    }
}
