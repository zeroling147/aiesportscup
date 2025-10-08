<?php

namespace App\Http\Controllers\Admin;

use App\Models\Channel;
use App\Models\Organization;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;

class ChannelController extends Controller
{
    public function index(Request $request)
    {
        $data['pageTitle'] = 'All banners';
        return view('admin.channels.index',$data);
    }
    public function list(Request $request)
    {
        if ($request->ajax()) {
            $data = Channel::orderBy('id','desc')->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('logo', function ($data) {
                    return getMedia($data->logo);
                })
                ->addColumn('org_name', function ($data) {
                    return Organization::select('name')->where('id',$data->org_id)->first()->name??'Unknown';
                })
                // ->addColumn('action', function($row){
                //     $actionBtn = "<a href='#'><i class='fa fa-edit text-info m-1'></i></a>";
                //     $actionBtn = "<a href='#'><i class='fa fa-edit text-info m-1'></i></a>";
                //     return $actionBtn;
                // })
            // ->rawColumns(['action'])
            ->make(true);
        }
    }
}
