<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\WithdrawRequest;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;

class WithdrawRequestController extends Controller
{
    public function index()
    {
        $data['pageTitle'] = 'All withdraw Methods';
        return view('admin.withdraw-request.index',$data);
    }
    public function list(Request $request)
    {
        if ($request->ajax()) {
            $data = WithdrawRequest::latest()->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('user_id', function ($data) {
                    return User::select('username')->where('id',$data->user_id)->first()->username;
                })


                ->addColumn('action', function($row){
                    $actionBtn = "<a href=".route('admin.withdrawrequests.view',$row)." ><i class='fa fa-edit text-info m-1'></i></a> ";
                    return $actionBtn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }
    public function view($id)
    {
        $data['page_title'] ='Edit Withdraw Method';
        $data['withdraw'] =WithdrawRequest::find($id);

        return view('admin.withdraw-request.edit',$data);
    }
    public function action($id,Request $request)
    {
        $action  =  $request->action;
        $withdrawRequest  = WithdrawRequest::find($id);
        if(!empty($withdrawRequest))
        {
            if($action=='approve')
            {
                WithdrawRequest::where('id',$id)->update(['status'=>2]);
                session()->flash('message', 'Withdraw request approved successfully');

                return redirect()->route('admin.withdrawrequests.index');

            }
            else
            {
                $transaction = New Transaction;
                $transaction->user_id = $withdrawRequest->user_id;
                $transaction->amount = $withdrawRequest->amount;
                $transaction->flag = 'C';
                $transaction->description = 'Withdraw';
                $transaction->save();
                $transaction = New Transaction;
                $transaction->user_id = 1;
                $transaction->amount = $withdrawRequest->amount;
                $transaction->flag = 'D';
                $transaction->description = 'Withdraw';
                $transaction->save();
                WithdrawRequest::where('id',$id)->update(['status'=>3]);
                session()->flash('message', 'Withdraw request rejected successfully');

                return redirect()->route('admin.withdrawrequests.index');

            }
        }
    }
}
