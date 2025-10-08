<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Deposit;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;

class DepositController extends Controller
{
    public function index(Request $request)
    {
        $data['pageTitle'] = 'All Deposits';
        return view('admin.deposits.index',$data);
    }
    public function list(Request $request)
    {
        if ($request->ajax()) {
            $data = Deposit::orderBy('id', 'desc')->get();
        
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('username', function ($data) {
                    return User::select('username')->where('id', $data->user_id)->first()->username ?? 'Unknown';
                })
                ->make(true);  // Removed the action column
        }
        
    }
}
