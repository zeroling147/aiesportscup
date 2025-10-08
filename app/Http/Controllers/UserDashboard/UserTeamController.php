<?php

namespace App\Http\Controllers\UserDashboard;

use App\Models\Game;
use App\Models\Team;
use App\Models\User;
use App\Models\TeamMember;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class UserTeamController extends Controller
{
    public function myTeams(Request $request)
    {
        $loggedInUserid  = Auth::id();
        $teamIds = TeamMember::where(['user_id'=>$loggedInUserid,'status'=>1])->pluck('team_id')->toArray();
        $data['teams']  = Team::whereIn('id',$teamIds)->get();

        $data['games'] = Game::all();
        return view('user_dashboard.teams.myteam',$data);
    }
    public function teamDetails($id)
    {
        $teamModel = New Team;
        $data['teamdetails'] = $teamModel->getTeamDetails($id,Auth::id());
        $alreadymember = TeamMember::distinct()->pluck('user_id')->toArray();
        $data['free_users'] = User::select(['id','username','email'])->whereNotIn('id', $alreadymember)->limit(20)->get();
        $data['team_id'] = $id;

        return view('user_dashboard.teams/teamDetails',$data);
    }
    public function getFreeUsers(Request $request)
    {
        $search = $request->input('q'); // Search query from Select2 input
        $alreadymember = TeamMember::distinct()->pluck('user_id')->toArray();
        $user = Auth::user();
        $freeUsers = User::select(['id', 'username', 'email'])
            ->where('id', '!=',$user->id)
            ->where(function ($query) use ($search) {
                $query->where('username', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%');
            })
            ->limit(20)
            ->get();

        return response()->json($freeUsers);
    }
    public function editTeam($id)
    {
        $team = Team::find($id);

        if(empty($team))
        {

            abort(404,'Team not found');
        }
        $teamModel = New Team;
        $data['teamdetails'] = $teamModel->getTeamDetails($id,Auth::id());
        $data['games'] = Game::all();
        $data['team'] = $team;
        $data['team_id'] = $id;
        return view('user_dashboard.teams.editTeam',$data);

    }
}
