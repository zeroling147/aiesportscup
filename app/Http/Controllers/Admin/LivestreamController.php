<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Channel;
use App\Models\Livestream;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;

class LivestreamController extends Controller
{
    public function index(Request $request)
    {
        $data['pageTitle'] = 'All live streams';
        return view('admin.livestreams.index',$data);
    }
    public function list(Request $request)
{
    if ($request->ajax()) {
        $data = Livestream::orderBy('id', 'desc')->get();

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('thumbnail', function ($data) {
                return '<img src="' . getMedia($data->thumbnail) . '" height="50px" width="50px">';
            })
            ->addColumn('channel_name', function ($data) {
                return Channel::select('name')->where('id',$data->channel_id)->first()->name ?? 'Unknown';
            })
            ->addColumn('username', function ($data) {
                return User::select('username')->where('id',$data->user_id)->first()->username ?? 'Unknown';
            })

            ->addColumn('status', function ($data) {
                return $data->status == 1
                    ? "<span class='badge bg-success'>Active</span>"
                    : "<span class='badge bg-danger'>Inactive</span>";
            })
            // ->addColumn('action', function ($row) {
            //     $editUrl = route('admin.livestreams.view', $row->id);

            //     return "<a href='$editUrl'><i class='fa fa-edit text-info m-1'></i></a>";
            // })
            ->rawColumns(['thumbnail', 'status', ])
            ->make(true);
    }
}
}
