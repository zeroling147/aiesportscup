<?php

namespace App\Http\Controllers\UserDashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tournament;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\User;
use App\Models\Organization;
use App\Models\Portfolio;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get counts for dashboard stats
        // Get team IDs where the user is a member
        $teamIds = TeamMember::where(['user_id' => $user->id, 'status' => 1])->pluck('team_id')->toArray();
        $data['my_teams_count'] = count($teamIds);
        
        $data['my_tournaments_count'] = Tournament::where('user_id', $user->id)->count();
        $data['my_organizations_count'] = Organization::where('created_by', $user->id)->count();
        
        // Get wallet balance using the helper function
        $data['wallet_balance'] = getUserWallet($user->id);
        
        // Get upcoming tournaments
        $data['upcoming_tournaments'] = Tournament::with('game')
            ->where(function($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->where('start_datetime', '>=', now())
            ->orderBy('start_datetime', 'asc')
            ->limit(5)
            ->get();
        
        // Get user's teams
        $data['my_teams'] = Team::whereIn('id', $teamIds)
            ->limit(4)
            ->get();
        
        // Get team members count for each team
        foreach ($data['my_teams'] as $team) {
            $team->members_count = TeamMember::where('team_id', $team->id)->where('status', 1)->count();
        }
        
        // Get portfolio items
        $data['portfolio_items'] = Portfolio::where(['user_id'=> $user->id,'media_type'=>1])
            ->limit(4)
            ->get();
        
        // Recent activities (this would typically come from an activities table)
        // For now, we'll create placeholder data
        $data['recent_activities'] = $this->getRecentActivities($user->id);
        
        return view('user_dashboard.dashboard', $data);
    }
    
    private function getRecentActivities($userId)
    {
       
        return collect([]);
    }
}
