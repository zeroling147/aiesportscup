<?php

namespace App\Http\Controllers\UserDashboard;

use Validator;
use Stripe\Stripe;
use App\Models\User;
use Stripe\Customer;
use App\Models\Region;
use App\Models\Deposit;
use App\Models\Package;
use App\Models\Portfolio;
use App\Models\Tournament;
use App\Models\Transaction;
use App\Models\UserPackage;
use App\Models\Notification;
use Illuminate\Http\Request;
use Stripe\Checkout\Session;
use App\Models\WithdrawRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;

class UserController extends Controller
{
    public function wallet()
    {
        $data['page_title'] = 'Wallet';
        $user_id = Auth::id();
        
        // Get wallet balance
        $data['current_balance'] = getUserwallet($user_id);
        
        // Get total deposits
        $data['total_deposits'] = Deposit::where('user_id', $user_id)
            ->where('deposit_status', 1) // Only approved deposits
            ->sum('amount');
        
        // Get total withdrawals
        $data['total_withdrawals'] = Transaction::where('user_id', $user_id)
            ->where('flag', 'D') // Debit transactions for withdrawals
            ->where('description', 'like', '%withdraw%')
            ->sum('amount');
        
        // Get recent transactions
        $data['transactions'] = Transaction::where('user_id', $user_id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('user_dashboard.wallet.wallet', $data);
    }
    public function deposit()
    { $user_id = Auth::id();
        
        // Get wallet balance
        $data['current_amount'] = getUserwallet($user_id);
        $data['page_title'] = 'Deposit Funds';
        $data['current_balance'] = getUserwallet(Auth::id());
        return view('user_dashboard.wallet.deposit',$data);
    }
    public function addBalance(Request $request)
    {
        // try {
            Stripe::setApiKey(getvalue('stripe_secret_key'));

            $amount = (int) $request->input('amount');

            // Create Stripe Checkout Session
            $session = Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => 'Add Balance',
                        ],
                        'unit_amount' => $amount * 100, // amount in cents
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => route('dashboard.stripe.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('dashboard.stripe.cancel'),
                'metadata' => [
                    'user_id' => Auth::id(),
                    'amount' => $amount,
                ]
            ]);

            return redirect($session->url);
        // } catch (\Exception $e) {
        //     return redirect()->back()->with('error', 'Stripe error: ' . $e->getMessage());
        // }
    }
    public function stripeSuccess(Request $request)
    {
        $user = Auth::user(); // Get the logged-in user

        // Set Stripe API key directly (no test/live split)
        \Stripe\Stripe::setApiKey(getvalue('stripe_secret_key'));

        $sessionId = $request->get('session_id');

        try {
            // Retrieve the Stripe Checkout session
            $session = \Stripe\Checkout\Session::retrieve($sessionId);
            if (!$session) {
                throw new \Exception('Invalid session ID.');
            }

            // Get the amount and optional metadata
            $amount = $session->amount_total / 100;

            // Create deposit entry
            $deposit = new Deposit;
            $deposit->user_id = $user->id;
            $deposit->amount = $amount;
            $deposit->currency = "USD";
            $deposit->charge = 0;
            $deposit->final_amo = $amount;
            $deposit->transaction_id = $session->id;
            $deposit->withdraw_method_id = 2;
            $deposit->deposit_status = 1;
            $deposit->save();

            // Create transaction log
            $transaction = new Transaction();
            $transaction->user_id = $user->id;
            $transaction->amount = $amount;
            $transaction->flag = 'C';
            $transaction->description = 'Amount deposited';
            $transaction->save();

            // Return success response
            $data['success'] = true;
            $data['page_title'] = "User Wallet ";
            
            $data['current_balance'] = getUserWallet($user->id);
            $data['total_deposits'] = Deposit::where('user_id', $user->id)
            ->where('deposit_status', 1) // Only approved deposits
            ->sum('amount');
        
        // Get total withdrawals
        $data['total_withdrawals'] = Transaction::where('user_id', $user->id)
            ->where('flag', 'D') // Debit transactions for withdrawals
            ->where('description', 'like', '%withdraw%')
            ->sum('amount');
        
        // Get recent transactions
        $data['transactions'] = Transaction::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            return view('user_dashboard.wallet.wallet', $data);
        } catch (\Exception $e) {
            Log::error('Stripe Payment Error: ' . $e->getMessage());

            $success = false;
            return view('user_dashboard.wallet.wallet', compact('success'));
        }
    }
    public function stripeCancel()
    {
        return redirect()->route('dashboard.index')->with('error', 'Payment was cancelled.');
    }
    public function depositList(Request $request)
    {
        $data['deposit_requests'] = Deposit::where('user_id', Auth::id())->orderBy('id', 'desc')->get();

        // Your logic for deposit_list page
        return view('user_dashboard.wallet.deposit_list', $data);
    }
    public function withdraw()
    {
        $data['page_title'] = "Withdraw Funds";
        $data['current_balance'] = getUserWallet(Auth::id());
        // Your logic for withdraw page
        return view('user_dashboard.wallet.withdraw',$data);
    }
    public function transferAmount(Request $request)
    {
        $user = Auth::user();
       
            $data['page_title'] = 'Transfer Coins';
            $data['transfer_fee'] = getvalue('transfer_fee');
            
            $data['current_balance'] = getUserWallet($user->id);
            $data['users'] = User::where('id','!=',$user->id)->limit(10)->get();
            
            // Get recent transfers (both sent and received)
            $data['transfers'] = Transaction::where(function($query) use ($user) {
                    $query->where('user_id', $user->id)
                        ->where('description', 'like', '%transfer%');
                })
                ->leftJoin('users', function($join) {
                    $join->on('transactions.user_id', '=', 'users.id')
                        ->orOn('transactions.user_id', '=', 'users.id');
                })
                ->select('transactions.*', 'users.username')
                ->orderBy('transactions.created_at', 'desc')
                ->get()
                ->map(function($transaction) use ($user) {
                    // Determine if this transaction was sent or received
                    $transaction->type = ($transaction->user_id == $user->id) ? 'sent' : 'received';
                    return $transaction;
                });
                
            return view('user_dashboard.wallet.transferAmount', $data);
       
    }
    public function setting(Request $request)
    {
        $user = Auth::user();
        $data['regions'] = Region::all();
        $data['current_balance'] = getUserWallet($user->id);
        $data['total_deposits'] = Deposit::where('user_id', $user->id)
            ->where('deposit_status', 1)
            ->sum('amount');
        $data['total_withdrawals'] = Transaction::where('user_id', $user->id)
            ->where('flag', 'D')
            ->where('description', 'like', '%withdraw%')
            ->sum('amount');
        $data['recent_transactions'] = Transaction::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        return view('user_dashboard.settings.setting',$data);
    }

    public function updatePaymentSettings(Request $request)
    {
        $request->validate([
            'paypal_email' => 'nullable|email',
            'stripe_card_name' => 'nullable|string|max:255',
        ]);

        $user = Auth::user();
        $user->paypal_email = $request->paypal_email;
        $user->stripe_card_name = $request->stripe_card_name;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Payment settings updated successfully'
        ]);
    }

    public function depositFromProfile(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|in:stripe,paypal'
        ]);

        $amount = (int) $request->input('amount');
        $method = $request->input('payment_method');

        if ($method === 'stripe') {
            try {
                Stripe::setApiKey(getvalue('stripe_secret_key'));

                $session = Session::create([
                    'payment_method_types' => ['card'],
                    'line_items' => [[
                        'price_data' => [
                            'currency' => 'usd',
                            'product_data' => [
                                'name' => 'Wallet Deposit',
                            ],
                            'unit_amount' => $amount * 100,
                        ],
                        'quantity' => 1,
                    ]],
                    'mode' => 'payment',
                    'success_url' => route('dashboard.stripe.success') . '?session_id={CHECKOUT_SESSION_ID}',
                    'cancel_url' => route('dashboard.stripe.cancel'),
                    'metadata' => [
                        'user_id' => Auth::id(),
                        'amount' => $amount,
                    ]
                ]);

                return response()->json([
                    'success' => true,
                    'redirect_url' => $session->url
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stripe error: ' . $e->getMessage()
                ]);
            }
        } elseif ($method === 'paypal') {
            // PayPal integration would go here
            return response()->json([
                'success' => false,
                'message' => 'PayPal deposit feature is under development'
            ]);
        }
    }

    public function withdrawFromProfile(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:10',
            'withdraw_method' => 'required|in:paypal,bank_transfer',
            'paypal_email' => 'required_if:withdraw_method,paypal|email',
            'bank_name' => 'required_if:withdraw_method,bank_transfer',
            'account_number' => 'required_if:withdraw_method,bank_transfer',
            'routing_number' => 'required_if:withdraw_method,bank_transfer',
        ]);

        $user = Auth::user();
        $amount = $request->amount;
        $method = $request->withdraw_method;
        $minimum_withdraw = 10;

        $userWallet = getUserWallet($user->id);
        if ($amount > $userWallet) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient balance'
            ]);
        }

        if ($amount < $minimum_withdraw) {
            return response()->json([
                'success' => false,
                'message' => 'Minimum withdrawal amount is $' . $minimum_withdraw
            ]);
        }

        $withdraw = new WithdrawRequest();
        $withdraw->user_id = $user->id;
        $withdraw->amount = $amount;
        $withdraw->deduction = 0;
        $withdraw->type = ucfirst($method === 'bank_transfer' ? 'Bank' : 'Paypal');

        if ($method === 'paypal') {
            $withdraw->paypal_email = $request->paypal_email;
        } elseif ($method === 'bank_transfer') {
            $withdraw->bank_name = $request->bank_name;
            $withdraw->account_number = $request->account_number;
            $withdraw->routing_number = $request->routing_number;
        }

        $withdraw->save();

        return response()->json([
            'success' => true,
            'message' => 'Withdrawal request submitted, awaiting review'
        ]);
    }
    public function portfolios(Request $request)
    {
        $data['portfolios'] = Portfolio::where('user_id',Auth::id())->get();
        return view('user_dashboard.portfolios.portfolio',$data);
    }
    public function editPortfolio(Request $request,$id)
    {
        $data['portfolio'] = Portfolio::find($id);
        return view('user_dashboard.portfolios.editportfolio',$data);
    }
    public function createPortfolio(Request $request)
    {
        return view('user_dashboard.portfolios.createportfolio');
    }
    public function get_users(Request $request){
        $user = Auth::user();
        if($request->filled('q')){
            $search = $request->input('q');
            $freeUsers = User::select(['id', 'username', 'email'])
            ->where('id','!=',$user->id)
            ->where(function ($query) use ($search) {
                $query->where('username', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%');
            })
            ->limit(20)
            ->get();

        return response()->json($freeUsers);
        }
    }
    public function withdraw_list(Request $request)
    {
        $data['withdraw_requests'] = WithdrawRequest::where('user_id', Auth::id())->orderBy('id', 'desc')->get();

        return view('user_dashboard.wallet.withdraw_list',$data);
    }
    public function plans()
    {
        $user = Auth::user();
        $data['packages'] = Package::all();
        $data['current_package'] = $user->level;
        $data['user_wallet'] = getUserWallet($user->id);
       
        return view('user_dashboard.plans.index', $data);
    }


    public function getAllNotification()
    {
        $user_id  = Auth::id();
        $data = [];
        // Only mark non-invitation notifications as read automatically
        Notification::where(['to_user_id' => $user_id, 'is_read' => 0])
                   ->where('notification_type', '!=', 'invitation')
                   ->update(['is_read' => 1]);
        $notifications = Notification::where('to_user_id', $user_id)->where('from_user_id', '!=', $user_id)->orderBy('id', 'desc')->paginate(20);
        if (!empty($notifications)) {
            $userModel = new User;
            $tournamentModel = new Tournament;
            foreach ($notifications as $notification) {
                $notification['user'] = $userModel->getUserInfo($notification->from_user_id);
                // Add tournament information if tournament_id exists
                if ($notification->tournament_id) {
                    $notification['tournament'] = $tournamentModel->find($notification->tournament_id);
                }
            }
            $data['notifications'] = $notifications;
        }

        return view('user_dashboard.notifications', $data);
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();

        // Check if current password is correct
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Current password is incorrect'
            ]);
        }

        // Update password
        $user->password = Hash::make($request->new_password);
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Password updated successfully'
        ]);
    }
    
}
