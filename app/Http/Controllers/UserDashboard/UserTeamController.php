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

    public function updateTeam(Request $request)
    {
        $request->validate([
            'team_id' => 'required|exists:teams,id',
            'name' => 'required|string|max:255',
            'about' => 'nullable|string',
            'game_id' => 'required|exists:games,id',
            'discord' => 'nullable|url',
            'twitter' => 'nullable|url',
            'twitch' => 'nullable|url',
            'youtube' => 'nullable|url',
            'instagram' => 'nullable|url',
            'facebook' => 'nullable|url',
            'website' => 'nullable|url',
        ]);

        $team = Team::find($request->team_id);
        $user = Auth::user();

        if(empty($team)) {
            return redirect()->back()->with('error', 'Team not found');
        }

        if($user->id != $team->captain) {
            return redirect()->back()->with('error', 'Unauthorized action');
        }

        $teamModel = new Team;
        $canUpdate = $teamModel->canperformAction($team->captain);
        if($canUpdate == false) {
            return redirect()->back()->with('error', 'Cannot update team while tournament is incomplete');
        }

        $updateData = $request->only([
            'name', 'about', 'game_id', 'discord', 'twitter', 
            'twitch', 'youtube', 'instagram', 'facebook', 'website'
        ]);

        // Handle logo upload
        if ($request->hasFile('teamlogo')) {
            $logo = $request->file('teamlogo');
            $updateTeamLogo = storeMedia($logo, 'teamlogo');
            $updateData['logo'] = $updateTeamLogo;
        }

        Team::where('id', $request->team_id)->update($updateData);

        return redirect()->route('dashboard.teamdetails', $request->team_id)
                        ->with('success', 'Team updated successfully');
    }
}
