<?php

namespace App\Http\Controllers\Api;

use Stripe\Stripe;
use App\Models\User;
use Stripe\Customer;
use App\Models\Deposit;
use App\Models\Package;
use Stripe\Subscription;
use Stripe\PaymentIntent;
use App\Models\Tournament;
use App\Models\Transaction;
use App\Models\UserPackage;
use App\Models\Notification;
use App\Models\Organization;
use App\Models\UserFollower;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Stripe\Exception\InvalidRequestException;

class ApiUserController extends Controller
{
    public function getUserData(Request $request)
    {
        $user = $request->user();
        $userModel = New User();
        return response()->json([
            'status'=>200,
            'message' => 'Data fetched successfully.',
            'data' => $userModel->getUserCompleteDetail($user->id,0),
        ]);
    }
    public function updateProfile(Request $request)
    {

        $inputData = $request->all();
        $user = $request->user();

        $updateData = [];


        foreach ($inputData as $fieldName => $fieldValue) {
            if ($fieldName != '_token') {
                $updateData[$fieldName] = $fieldValue;
            }
        }
        $image = $request->file('image');
        if ($image) {
            $uploadprofileimagePath = storeMedia($image, 'profile_image');
            $updateData['image'] = $uploadprofileimagePath;
        }
        $cover = $request->file('cover');
        if ($cover) {
            $uploadlogoPath = storeMedia($cover, 'cover');
            $updateData['cover'] = $uploadlogoPath;
        }
        User::where('id', $user->id)->update($updateData);
        $userModel = New User();
        $user_info = $userModel->getUserCompleteDetail($user->id,0);

        return response()->json(['status' => 200, 'message' => 'Profile Updated Successfully', 'data' => $user_info], 200);
    }
    public function getNotifications(Request $request)
    {
        $user_id = $request->user()->id;
        $offset = (!empty($request->offset)) ? $request->offset : 0;
        $limit = (!empty($request->limit)) ? $request->limit : 10;
        $notificationModel = new Notification();
        $notifications = Notification::where(['to_user_id' => $user_id, ])->where('from_user_id', '!=', $user_id)->offset($offset)->limit($limit)->orderBy('id', 'desc')->get();
        $notificationscount = Notification::where(['to_user_id' => $user_id, 'is_read' => 0])->where('from_user_id', '!=', $user_id)->count();

        if (!empty($notifications)) {
            foreach ($notifications as $notification) {
                $notificationModel->compileNotification($notification);
            }
            return response()->json(['status' => 200, 'message' => 'Notfication fetch Successfully','notification_count'=>$notificationscount, 'data' => $notifications], 200);
        }
        return response()->json(['status' => 200,'notification_count'=>0, 'message' => 'No notification found'], 200);
    }
    public function getOldNotifications(Request $request)
    {
        $user_id = $request->user()->id;
        $notificationModel = new Notification();
        $offset = (!empty($request->offset)) ? $request->offset : 0;
        $limit = (!empty($request->limit)) ? $request->limit : 10;
        $notifications = Notification::where(['to_user_id' => $user_id, ])->where('from_user_id', '!=', $user_id)->offset($offset)->limit($limit)->orderBy('id', 'desc')->get();
        $notificationscount = Notification::where(['to_user_id' => $user_id, 'is_read' => 0])->where('from_user_id', '!=', $user_id)->count();

        if (!empty($notifications)) {
            foreach ($notifications as $notification) {
                $notificationModel->compileNotification($notification);
            }
            return response()->json(['status' => 200, 'message' => 'Notfication fetch Successfully', 'data' => $notifications], 200);
        }
        return response()->json(['status' => 200, 'message' => 'No notification found'], 200);
    }
    public function markAsRead(Request $request)
    {
        $user_id = $request->user()->id;
        Notification::where(['to_user_id' => $user_id, 'is_read' => 0])->update(['is_read' => 1]);
        return response()->json(['status' => 200, 'message' => 'Notfication mark as read Successfully'], 200);
    }
    public function deleteAllNotification(Request $request)
    {
        $user_id = $request->user()->id;
        Notification::where(['to_user_id' => $user_id,])->delete();
        return response()->json(['status' => 200, 'message' => 'Notfication delete Successfully'], 200);
    }

    public function globalSearch(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'source' => 'required'
        ]);
        if ($validator->fails()) {
            return response()->json(['validation_error' => $validator->errors()], 200);
        }
        $data['organizations'] = [];
        $data['tournaments'] = [];
        $data['users'] = [];
        $search_string = $request->search_string;
        $source  =  $request->source;
        $user = $request->user();
        $offset = !empty($request->offset) ? $request->offset : 0;
        $limit = !empty($request->limit) ? $request->limit : 10;

        if ($source == 'user') {
            $user = new User();
            $data['users'] = $user->searchUser($search_string, $limit, $offset,$user->id);
        } elseif ($source == 'organization') {
            $organizationModel = new Organization();
            $data['organizations'] = $organizationModel->searchOrganization($search_string, $limit, $offset,$user->id);
        } elseif ($source == 'tournament') {
            $tournament = new Tournament();
            $data['tournaments'] = $tournament->searchTournaments($search_string, $limit, $offset,$user->id);
        }

        return response()->json(['status' => 200, 'success' => 'Search data retrived Successfully', 'data' => $data], 200);
    }
    public function getUserWallet(Request $request)
    {
        $user = $request->user();
        $allcredites = Transaction::where(['user_id' => $user->id, 'flag' => 'C'])->sum('amount');;
        $alldebits = Transaction::where(['user_id' => $user->id, 'flag' => 'D'])->sum('amount');
        $wallet_balance = $allcredites - $alldebits;
        return response()->json(['status' => 200, 'message' => 'User Wallet fetch Successfully', 'data' => $wallet_balance], 200);
    }
    public function transferAmount(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'to_userId' => 'required',
            'amount' => 'required',
            'password'=>'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['validation_error' => $validator->errors()], 200);
        }
        $to_userId = $request->to_userId;
        $user = $request->user();
        if (!Hash::check($request->password, $request->user()->password)) {
            return response()->json(['status'=>'400','message' => 'The password  is incorrect.'], 200);
        }
        $amount = $request->amount;

        $userwallet = getUserWallet($user->id);
        if ($amount > $userwallet) {
            return response()->json(['status'=>400,'message' => 'insufficient balance, Available balance is '.$userwallet, ], 200);
        }
        if($user->level==1)
        {
            return response()->json(['status'=>400,'message' => 'Please upgrade your package to transfer '], 200);
        }
        $nextuser  = User::find($to_userId);
        if(empty($nextuser))
        {
            return response()->json(['status'=>400,'message' => 'user not found ',  ], 200);
        }

        if($to_userId==$user->id)
        {
            return response()->json(['status'=>400,'message' => 'can not transfer amount yourself ',  ], 200);
        }
        $transaction = new Transaction();
        $transaction->user_id = $user->id;
        $transaction->flag = 'D';
        $transaction->amount = $amount;
        $transaction->description = 'amount Transfer';
        $transaction->save();
        $transaction = new Transaction();
        $transaction->user_id = $to_userId;
        $transaction->flag = 'C';
        $transaction->amount = $amount;
        $transaction->description = 'Amount Receieved';
        $transaction->save();
        return response()->json(['status' =>200,'message'=>'Balance transfer successfully'], 200);
    }
    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'old_password' => 'required',
            'password' => 'required|min:8',
            'c_password' => 'required|same:password',
        ]);
        if ($validator->fails()) {
            return response()->json(['validation_error' => $validator->errors()], 200);
        }
        if (!Hash::check($request->old_password, $request->user()->password)) {
            return response()->json(['status'=>'400','message' => 'The old password is incorrect.'], 200);
        }
        $user_id = $request->user()->id;
        $password = Hash::make($request->password);
        User::where('id', $user_id)->update(['password' => $password]);
        return response()->json(['status' => 200, 'message' => 'User password is changed Successfully'], 200);
    }
    public function depositAmount(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'transaction_id' => 'required',
            'withdraw_method_id' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => '400', 'message' => $validator->errors()->first()], 200);
        }
        $user = $request->user();
        $transactionId = $request->input('transaction_id');
        $withdraw_method_id = $request->withdraw_method_id;
        if($withdraw_method_id == 1)
        {

            $transaction = $this->getPaypalTransactionDetails($transactionId);
            if($transaction['payer']['status']=='VERIFIED'|| $transaction['payer']['status']=='verified')
            {
                $transactionFee = $transaction['transactions'][0]['related_resources'][0]['sale']['transaction_fee']['value'];
                $amount = $transaction['transactions'][0]['amount']['total'];
                $this->depositAmountInIngageWallet($user->id,$amount,$transactionFee,$withdraw_method_id,$transactionId,'USD');
                return response()->json(['status' => '200', 'message' => 'Coin Deposited Successfully'], 200);
            }
            else
            {
                return response()->json(['status' => '400', 'message' => $transaction], 200);

            }
        }
        elseif ($withdraw_method_id == 2) {
           
            Stripe::setApiKey(getvalue('stripe_secret_key'));

            try {
                $data = PaymentIntent::retrieve($transactionId);
                
                if ($data->status == 'succeeded') {
                    $amount = $data->amount / 100;
                    $this->depositAmountInIngageWallet($user->id,$amount,$withdraw_method_id,$transactionId,'USD');
                    return response()->json(['status' => '200', 'message' => 'Coin Deposited Successfully'], 200);
                }
            } catch (InvalidRequestException $e) {
                // Handle any errors
                return response()->json(['error' => $e->getMessage()], 500);
            }
        }
    }
    public function depositAmountInIngageWallet($user_id,$amount,$withdraw_method_id,$transactionId,$currency='USD')
    {
        $deposit  = new Deposit();
        $deposit->user_id = $user_id;
        $deposit->withdraw_method_id = $withdraw_method_id;
        $deposit->amount = $amount;
        $deposit->currency = strtoupper($currency);
        $deposit->charge = 0;
        $deposit->final_amo = $amount;
        $deposit->deposit_status = 1;
        $deposit->transaction_id = $transactionId;
        $deposit->save();

        $transaction = new Transaction;
        $transaction->user_id = $user_id;
        $transaction->flag = 'C';
        $transaction->amount = $amount;
        $transaction->description = 'amount deposited';
        $transaction->save();
        // $notification = new Notification();
        // $notification->to_user_id = $user_id; // User ID of the requester
        // $notification->text = "approved your deposite request Successfully ";
        // $notification->notification_type = "deposite";
        // $notification->save();
    }
    public function getDepositHistory(Request $request)
    {
        $user = $request->user();
        // print_r($user);
        $limit = $request->limit??10;
        $offset = $request->offset??0;
        $deposits = Deposit::where('user_id',$user->id)->limit($limit)->offset($offset)->get();
        $withdrawMethod = [
            1=>'Paypal',
            2=>'Stripe',
        ];
        $statusArray = [
            0=>'pending',
            1=>'success',
            2=>'cancel'
        ];

        if(count($deposits)>0)
        {

            foreach($deposits as $deposit)
            {
                $deposit['withdraw_method'] = $withdrawMethod[$deposit->withdraw_method_id];
                $deposit['deposit_status'] = $statusArray[$deposit->deposit_status]??'';
            }
        }
        return response()->json(['status' => '200','message'=>'Deposit history fetch successfully', 'data' => $deposits], 200);

    }
    public function upgradeToPro(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'package_id' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => '400', 'message' => $validator->errors()->first()], 200);
        }



        $user = $request->user();
        $package_id = $request->package_id;
        $package = Package::find($package_id);
        if(!$package)
        {
            return response()->json(['status' => 400, 'message' => 'package not found '], 200);
        }
        if($user->level>$package_id){
            return response()->json(['status' => 400, 'message' => 'Already upgraded package subscribed'], 200);
        }
        $balance = getUserWallet($user->id);
        if($balance<$package->package_price)
        {
            return response()->json(['status' => 400, 'message' => 'Insufficent Balance'], 200);
        }
        $transaction = new Transaction();
        $transaction->user_id = $user->id;
        $transaction->flag = 'D';
        $transaction->amount = $package->package_price;
        $transaction->description = 'Package subscribed';
        $transaction->save();
        $transaction = new Transaction();
        $transaction->user_id = 1;
        $transaction->flag = 'C';
        $transaction->amount = $package->package_price;
        $transaction->description = 'Package subscribed credited';
        $transaction->save();
        $userPackage = new UserPackage();
        $userPackage->user_id = $user->id;
        $userPackage->package_id = $package_id;
        $userPackage->subscription_date = now()->toDateString();
        $userPackage->expires_at = now()->addMonth()->toDateString();
        $userPackage->save();
        $user->level=$package->id;
        $user->update();
        return response()->json(['status' => 200, 'message' => 'Package subscribed successfully'], 200);

    }




    public function getAllPackages(Request $request)
    {
        $packages = Package::all();
        $user = $request->user();
        if (!empty($packages)) {
            foreach ($packages as $package) {
                $package['is_subscribed'] = ($user->level == $package->id) ? 1 : 0;
            }
            return response()->json(['status' => 200, 'message' => 'Package fetch Successfully', 'data' => $packages], 200);
        }
        return response()->json(['status' => 200, 'message' => 'Package not found','data' => $packages], 200);
    }
    public function getUserById(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 400, 'message' => $validator->errors()->first()], 200);
        }
        $user = $request->user();
        $user_id = $request->user_id;
        $userModel = new User();
        $userData = $userModel->getUserCompleteInfo($user->id, $user_id);
        if (!empty($userData)) {
            return response()->json(['status' => 200, 'message' => 'User fetch Successfully', 'data' => $userData], 200);
        }
        return response()->json(['status' => 200, 'message' => 'User not found'], 200);

    }
    public function followUser(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'following_id' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => '400', 'message' => $validator->errors()->first()], 200);
        }
        $following_id = $request->following_id;
        $user = $request->user();
        $followUser = User::find($following_id);
        if (empty($followUser)) {
            return response()->json(['status' => '400', 'message' => 'User not found  '], 200);
        }
        if ($user->id == $following_id) {
            return response()->json(['status' => '400', 'message' => 'Can not follow yourself '], 200);
        }
        $checkOldData = UserFollower::where(['follower_id' => $user->id, 'following_id' => $following_id])->first();
        if (empty($checkOldData)) {
            UserFollower::create(['follower_id' => $user->id, 'following_id' => $following_id]);
            $notification = new Notification();
            $notification->from_user_id = $user->id;
            $notification->to_user_id = $following_id;
            $notification->text = 'start following the you';
            $notification->notification_type = 'follow_user';
            $notification->save();
            $userprofile = getMedia($user->image);
            $username = $user->first_name . ' ' . $user->last_name;
            $ownerdata = User::select(['device_id', 'notify_follow_user'])->where('id', $following_id)->first();

            if (!empty($ownerdata) && ($ownerdata->notify_follow_user == 1)) {
                sendPushNotification($ownerdata->device_id,'New Follower', $username. 'started following the you');
            }
            return response()->json(['status' => 200, 'message' => 'Follow User  Successfully'], 200);
        } else {
            UserFollower::where('id', $checkOldData->id)->delete();
            return response()->json(['status' => 200, 'message' => 'Un Follow User  Successfully'], 200);
        }
    }
    public function getfollowing(Request $request)
    {
        $user = $request->user();
        $user_follower = new UserFollower();
        $followings = $user_follower->getfollowing($user->id);
        if (count($followings) > 0) {
            return response()->json(['status' => 200, 'message' => 'Following User Fetch Successfully', 'data' => $followings], 200);
        }
        return response()->json(['status' => 200, 'message' => 'Following User Not found '], 200);
    }
    public function getfollowers(Request $request)
    {
        $user = $request->user();
        $user_follower = new UserFollower();
        $followings = $user_follower->getfollowers($user->id);

        if (count($followings) > 0) {
            return response()->json(['status' => 200, 'message' => 'Following User Fetch Successfully', 'data' => $followings], 200);
        }
        return response()->json(['status' => 200, 'message' => 'Following User Not found '], 200);
    }
}

