<?php

namespace App\Http\Controllers\Admin;

use App\Models\Game;
use App\Models\Plan;
use App\Models\User;
use App\Models\Banner;
use App\Models\Deposit;
use App\Models\Business;
use App\Models\Tournament;
use App\Models\Organization;
use App\Models\Subscription;
use Illuminate\Http\Request;
use App\Models\PlanSubscribe;
use App\Models\WithdrawRequest;
use App\Models\BusinessCategory;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class DashboardController extends Controller
{
    public function __construct()
    {
        // $this->middleware('permission:dashboard-read')->only('index');
    }

    public function index()
    {
        base_urls();
        $data['withdraw_requests']  = WithdrawRequest::latest()->limit(5)->get();
        $data['recent_users']  = User::latest()->limit(5)->get();
        checkAllUserPackageValidation();
        $data['tournament_count'] = Tournament::count();
        $data['org_count'] = Organization::count();
        $data['withdraw_request_count'] = WithdrawRequest::where('status',1)->count();
        $data['game_count'] = Game::count();
        $data['banner_count'] = Banner::count();
        $data['deposits'] = Deposit::latest()->limit(5)->get();

        return view('admin.dashboard.index', $data);
    }
    public function subscription()
    {
        $data['pageTitle'] = 'All Subscribers';
        return view('admin.subscription.index',$data);
    }
    public function subscriptionList(Request $request)
    {
        if ($request->ajax()) {
            $data = Subscription::orderBy('id','desc')->get();

            return DataTables::of($data)
                ->addIndexColumn()
              
            ->make(true);
        }
    }
}
