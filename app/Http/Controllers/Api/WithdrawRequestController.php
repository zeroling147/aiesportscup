<?php

namespace App\Http\Controllers\Api;

use App\Models\Package;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\TransactionLog;
use App\Models\WithdrawMethod;
use App\Models\WithdrawRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class WithdrawRequestController extends Controller
{
    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required',
            'amount' => 'required',
            'paypal_email' => 'required_if:type,Paypal',

        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'message' => $validator->errors()->first(),
            ]);
        }
        $user = $request->user();
        $amount =  $request->amount;
        $withdraw_deduction =0;

        $type = $request->type;
        $minimum_withdraw =  10;

        $userwallet = getUserWallet($user->id);
        if($amount>$userwallet)
        {
            return response()->json([
                'status' => 400,
                'message' => 'Insufficent Balance   '
            ]);
        }
        if($amount<$minimum_withdraw)
        {
            return response()->json([
                'status' => 400,
                'message' => 'Can not withdraw less than the '.$minimum_withdraw
            ]);
        }

        $withdraw = New WithdrawRequest();
        $withdraw->user_id = $user->id;
        $withdraw->amount = $amount;
        $withdraw->deduction = $withdraw_deduction;
        $withdraw->type = $type;

        if($type=="Paypal")
        {
            $withdraw->paypal_email = $request->paypal_email;
        }
        elseif($type=="Bank")
        {
            $withdraw->iban = $request->iban;
            $withdraw->swift_code = $request->swift_code;
            $withdraw->country = $request->country;
            $withdraw->full_name = $request->full_name;
            $withdraw->bank_name = $request->bank_name;
            $withdraw->bank_account_no = $request->bank_account_no;

        }
        $withdraw->save();
        $transaction = New Transaction;
        $transaction->user_id = $user->id;
        $transaction->amount = $amount;
        $transaction->flag = 'D';
        $transaction->description = 'Withdraw';
        $transaction->save();
        $transaction = New Transaction;
        $transaction->user_id = 1;
        $transaction->amount = $amount;
        $transaction->flag = 'C';
        $transaction->description = 'Withdraw';
        $transaction->save();
        return response()->json([
            'status' => 200,
            'message' => 'Withdraw request Created successfully'
        ]);

    }
    public function withdrawHistory(Request $request)
    {
        $user = $request->user();
        $offset = !empty($request->offset)?$request->offset:0;
        $limit = !empty($request->limit)?$request->limit:10;

        $withdraw_requests = WithdrawRequest::where('user_id',$user->id)->orderBy('id','desc')->limit($limit)->offset($offset)->get();
        if(!empty($withdraw_requests))
        {
            $statusArr = [
                1=>'Pending',
                2=>'Approved',
                3=>'Approved'

            ];
            foreach($withdraw_requests as $withdraw_request)
            {
                $withdraw_request['status'] = $statusArr[$withdraw_request->status];
            }
            return response()->json([
                'status' => 200,
                'message' => 'Withdraw history fetch successfully',
                'data'=>$withdraw_requests
            ]);
        }
        return response()->json([
            'status' => 200,
            'message' => 'Withdraw History Not found',
            'data'=>$withdraw_requests
        ]);
    }
    public function transactionHistory(Request $request)
    {
        {
            $user = $request->user();
            $offset = !empty($request->offset)?$request->offset:0;
            $limit = !empty($request->limit)?$request->limit:10;
            $transactionHistory = Transaction::where(['user_id'=>$user->id])->orderBy('id','desc')->limit($limit)->offset($offset)->get();
            if(!empty($transactionHistory))
            {

                return response()->json([
                    'status' => 200,
                    'message' => 'Transaction History fetch successfully',
                    'data'=>$transactionHistory
                ]);
            }
            return response()->json([
                'status' => 200,
                'message' => 'Transaction History Not found',
            ]);
        }
    }
    



}
