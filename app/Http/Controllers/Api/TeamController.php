<?php

namespace App\Http\Controllers\Api;


use App\Models\Game;
use App\Models\Team;
use App\Models\User;
use App\Models\TeamMember;
use App\Models\Tournament;
use App\Models\Notification;
use App\Models\TournamentUser;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
class TeamController extends Controller
{
    public function addTeam(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'=>'required',
            'game_id'=>'required'
        ]);
        if($validator->fails()){
            return response()->json(['validation_error'=>$validator->errors()], 200);
        }
        $user_id=  $request->user()->id;
        $game_id = $request->game_id;
        $checkExistTeam = Team::where(['captain'=>$user_id,'game_id'=>$game_id])->first();
        if(!empty($checkExistTeam))
        {
            return response()->json(['status'=>400,'message'=>'The team already exist'], 200);
        }
        $teamModel = New Team;
        $checkUserInTeam = $teamModel->UserInTeam($user_id,$game_id);
        if($checkUserInTeam==1)
        {
            return response()->json(['status'=>400,'message'=>'You are already in another team'], 200);

        }
        $team = New Team;
        $team->name  = $request->name;
        $logo =  $request->file('logo');
        if(!empty($logo))
        {
            $team->logo = storeMedia($logo,'teamlogo');
        }
        $team->captain =$user_id;
        $team->game_id =$game_id;
        $team->about =$request->about;
        $team->save();
        TeamMember::create(['user_id'=>$user_id,'team_id'=>$team->id,'status'=>1]);
        return response()->json(['status'=>200,'message'=>'Team created successfully'], 200);
    }
    public function addTeamMember(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'team_id'=>'required',
            'user_id'=>'required'
        ]);
        if($validator->fails()){
            return response()->json(['validation_error'=>$validator->errors()], 200);
        }
        $loggedInUser = $request->user();
        $loggedInUserId = $loggedInUser->id;
        $user_id = $request->user_id;
        $team_id = $request->team_id;
        $team = Team::find($team_id);
        $user = User::find($user_id);
        if(empty($team)){
            return response()->json(['status'=>400,'message'=>'Team not found'], 200);
        }
        if($team->captain!=$loggedInUserId)
        {
            return response()->json(['status'=>400,'message'=>'Un Authenticated'], 200);
        }

        $teamModel = New Team;
        $checkplayerExistence = $teamModel->checkPlayerExistnace($team->game_id,$user_id);
        if($checkplayerExistence>0)
        {
            return response()->json(['status'=>400,'message'=>'User is already in other team of selected game '], 200);

        }
        $checkteamMember  = TeamMember::where(['team_id'=>$team_id,'user_id'=>$user_id,'status'=>0])->first();
        if(!empty($checkteamMember))
        {
            return response()->json(['status'=>400,'message'=>'User is already invited Wait for acceptance of the proposal'], 200);
        }
        if(empty($user))
        {
            return response()->json(['status'=>400,'message'=>'User not found '], 200);
        }
        $teamModel  = New Team;
        $canadd = $teamModel->canperformAction($team->captain);
        if($canadd==false)
        {
            return response()->json(['status'=>400,'message'=>'Can not add player due to tournament incomplete'], 200);
        }
        TeamMember::create([
            'user_id'=>$user_id,
            'team_id'=>$team_id,
        ]);
        Notification::create([
            'from_user_id'=>$loggedInUserId,
            'to_user_id'=>$user_id,
            'team_id'=>$team_id,
            'text'=> 'An Invitation to join team',
            'notification_type'=>'invitation'
        ]);
        $toUserData = User::select('device_id')->where('id',$user_id)->first();
        $device_id = $toUserData->device_id ?? null;
        // $userprofile = getMedia($loggedInUser->profile_image);
        $username = $loggedInUser->username;
        $title = 'Team Invitation';
        $body = $username.'invited you to join team';
        if(!empty($toUserData) && !empty($device_id))
        {
            sendPushNotification($device_id,$title,$body);
        }
        return response()->json(['status'=>200,'message'=>'Invitation for joining team is sent to player '], 200);
    }
    public function deleteTeamMember(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'team_id'=>'required',
            'user_id'=>'required',
        ]);
        if($validator->fails()){
            return response()->json(['validation_error'=>$validator->errors()], 200);
        }
        $loggedInUserId = $request->user()->id;
        $user_id = $request->user_id;
        $team_id = $request->team_id;
        $team = Team::find($team_id);
        $user = User::find($user_id);

        if(empty($team)){
            return response()->json(['status'=>400,'message'=>'Team not found'], 200);
        }
        if($team->captain!=$loggedInUserId)
        {
            return response()->json(['status'=>400,'message'=>'Un Authenticated'], 200);
        }
        $checkteamMember  = TeamMember::where(['team_id'=>$team_id,'user_id'=>$user_id])->first();
        if(empty($checkteamMember))
        {
            return response()->json(['status'=>400,'message'=>'User is not in this team'], 200);
        }
        $teamModel = New Team;
        $canleave = $teamModel->canperformAction($team->captain);

        if($canleave==false)
        {
            return response()->json(['status'=>400,'message'=>'Can not remove due to tournament incomplete'], 200);
        }
        $checkteamMember->delete();

        return response()->json(['status'=>200,'message'=>'Member is removed from the team  '], 200);

    }
    public function getTeamMemberList(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'team_id'=>'required',
        ]);

        if($validator->fails()){
            return response()->json(['validation_error'=>$validator->errors()], 200);
        }
        $team_id = $request->team_id;
        $team = Team::find($team_id);
        if(empty($team)){
            return response()->json(['status'=>400,'message'=>'Team not found'], 200);
        }
        $teammembers = TeamMember::where(['team_id'=>$team_id,'status'=>1])->get();
        if(!empty($teammembers))
        {
            $userModel  = New User;
            $members = [];
            foreach($teammembers as $teammember)
            {
                $userdata = $userModel->getUserInfo($teammember->user_id);
                $userdata['captain'] = ($team->captain==$teammember->user_id)?1:0;
                $members[] = $userdata;
            }
            return response()->json(['status'=>200,'message'=>'Team found Successfully' ,'data'=>$members], 200);

        }
    }
    public function myTeams(Request $request)
    {
        $loggedInUserId = $request->user()->id;
        $limit = $request->limit??10;
        $offset = $request->offset??0;
        $getTeamIds = TeamMember::where(['user_id'=>$loggedInUserId,'status'=>1])->pluck('team_id')->toArray();

        $teams = Team::whereIn('id',$getTeamIds)->orwhere('captain',$loggedInUserId)->limit($limit)->offset($offset)->get();
        if(!empty($teams))
        {
            $gameModel  = New Game;
            foreach($teams as $team)
            {
                $team['logo'] = getMedia($team->logo);
                $team['game'] = $gameModel->gameDetails($team->game_id);
                $team['team_members'] = TeamMember::where(['team_id'=>$team->id,'status'=>1])->count();
                
            }
            return response()->json(['status'=>200,'message'=>'My Team fetch successfully  ' ,'data'=>$teams], 200);

        }
    }
    public function deleteTeam(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'team_id'=>'required',
        ]);

        if($validator->fails()){
            return response()->json(['validation_error'=>$validator->errors()], 200);
        }
        $loggedInUserId = $request->user()->id;
        $team_id = $request->team_id;
        $teamModel = New Team;
        $team = Team::where('id',$team_id)->first();
        if(empty($team))
        {
            return response()->json(['status'=>400,'message'=>'Team Not found' ,], 200);
        }
        if($team->captain != $loggedInUserId)
        {
            return response()->json(['status'=>400,'message'=>'Un Authenticated' ,], 200);
        }
        $canleave = $teamModel->canperformAction($team->captain);

        if($canleave==false)
        {
            return response()->json(['status'=>400,'message'=>'Can not remove due to tournament incomplete'], 200);
        }
        Team::where('id',$team_id)->delete();
        TeamMember::where('team_id',$team_id)->delete();
        return response()->json(['status'=>200,'message'=>'Team is deleted' ,], 200);
    }
    public function teamDetails(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'team_id'=>'required',
        ]);

        if($validator->fails()){
            return response()->json(['validation_error'=>$validator->errors()], 200);
        }
        $team_id = $request->team_id;
        $loggedInUserId = $request->user()->id;
        $team = Team::where('id',$team_id)->first();
        if(empty($team))
        {
            return response()->json(['status'=>'400','message'=>'Team not found' ,], 200);
        }

        $teamModel = New Team ;
        $teamdetail = $teamModel->getTeamDetailsSeperateUser($team_id,$loggedInUserId);
        if(!empty($teamdetail))
        {
            return response()->json(['status'=>200,'message'=>'Team details found successfully','data'=>$teamdetail ,], 200);
        }
    }
    public function teamInvitationAction(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'team_id'=>'required',
            'status'=>'required'
        ]);
        if($validator->fails()){
            return response()->json(['validation_error'=>$validator->errors()], 200);
        }

        $team_id = $request->team_id;
        $user_id = $request->user()->id;
        $status = $request->status;

        $team = Team::find($team_id);
        if(empty($team))
        {
            return response()->json(['status'=>'400','message'=>'Team not found' ,], 200);
        }
        $checkTeamInvitation = TeamMember::where(['user_id'=>$user_id,'team_id'=>$team_id])->first();
        if(empty($checkTeamInvitation))
        {
            return response()->json(['status'=>'400','message'=>'Invitation not found' ,], 200);
        }
        if(!empty($checkTeamInvitation) && $checkTeamInvitation->status==1)
        {
            return response()->json(['status'=>'400','message'=>'User is already in team' ,], 200);
        }
        if($status==1)
        {
            $countTeam = TeamMember::where('team_id',$team_id)->count();
            if($countTeam>7)
            {
                return response()->json(['status'=>'400','message'=>'Team Member completed' ,], 200);
            }
            TeamMember::where(['user_id'=>$user_id,'team_id'=>$team_id])->update(['status'=>1]);
            $message = "Invitation Accepted";
        }
        elseif($status==2)
        {
            TeamMember::where(['user_id'=>$user_id,'team_id'=>$team_id])->delete();
            $message = "Invitation rejected";
        }
        // Mark the notification as read instead of deleting it
        Notification::where(['team_id'=>$team_id,'to_user_id'=>$user_id,'notification_type'=>'invitation'])->update(['is_read'=>1]);
        return response()->json(['status'=>200,'message'=>$message,], 200);

    }
    public function getTeamByGameId(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'game_id'=>'required'
        ]);
        if($validator->fails()){
            return response()->json(['validation_error'=>$validator->errors()], 200);
        }
        $user = $request->user();
        $game_id = $request->game_id;
        $team = Team::where(['game_id'=>$game_id,'captain'=>$user->id])->first();
        if(!empty($team))
        {
                $team['logo']= getMedia($team->logo);
            return response()->json(['status'=>200,'message'=>'Team by game fetch successfully','data'=>$team], 200);
        }
        return response()->json(['status'=>'400','message'=>'Team by game not found',], 200);

    }
    public function getTournamentTeam(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tournament_id'=>'required'
        ]);
        if($validator->fails()){
            return response()->json(['validation_error'=>$validator->errors()], 200);
        }
        $user = $request->user();
        $tournament_id = $request->tournament_id;
        $tournament = Tournament::find($tournament_id);

        if(empty($tournament))
        {
            return response()->json(['status'=>'400','message'=>'Tournament not found' ,], 200);
        }
        $offset = $request->offset??0;
        $limit = $request->limit??0;
        $tournamentTeams=[];
        if($tournament->format==2)
        {
            $userTournament = TournamentUser::select(['user_id', 'position'])
            ->where('tournament_id', $tournament_id);

            if ($limit > 0) {
                $userTournament = $userTournament->limit($limit)->offset($offset);
            }

            $userTournament = $userTournament->get();

            if(count($userTournament)>0)
            {
                foreach($userTournament as $user)
                {
                    $team = Team::where(['captain'=>$user->user_id,'game_id'=>$tournament->game_id])->first();
                    if(!empty($team))
                    {
                        $team['logo'] = getMedia($team->logo);
                        $team['position'] = $user->position;
                        $tournamentTeams[] = $team;
                    }
                }
                return response()->json(['status'=> 200,'message'=>'Fetch Tournament teams  Successfully','data'=>$tournamentTeams], 200);
            }
            return response()->json(['status'=> 200,'message'=>'No tournament List Found','data'=>$tournamentTeams], 200);
        }
    }
    public function leaveTeam(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'team_id'=>'required'
        ]);
        if($validator->fails()){
            return response()->json(['validation_error'=>$validator->errors()], 200);
        }
        $loggedInUser = $request->user();
        $loggedInUserId = $loggedInUser->id;
        $team_id = $request->team_id;
        $team = Team::find($team_id);
        if(empty($team)){
            return response()->json(['status'=>'400','message'=>'Team not found'], 200);
        }
        $teamModel  = New Team;
        $canleave = $teamModel->canperformAction($team->captain);
        if($canleave==false)
        {
            return response()->json(['status'=>'400','message'=>'Can not leave  due to tournament incomplete'], 200);
        }
        $checkteamMember = TeamMember::where(['team_id'=>$team_id,'user_id'=>$loggedInUserId,'status'=>1])->first();
        if(empty($checkteamMember))
        {
            return response()->json(['status'=>'400','message'=>'Player in team not exist'], 200);
        }
        $checkteamMember->delete();
        return response()->json(['status'=>200,'message'=>'Team left successfully'], 200);
    }
    public function updateTeam(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'team_id'=>'required'
        ]);
        if($validator->fails()){
            return response()->json(['validation_error'=>$validator->errors()], 200);
        }
        $team_id = $request->team_id;
        $team = Team::find($team_id);
        $user = $request->user();
        if(empty($team))
        {
            return response()->json(['status'=>'400','message'=>'Team Not found'], 200);
        }
        if($user->id!=$team->captain)
        {
            return response()->json(['status'=>'400','message'=>'Un Authenticated'], 200);
        }
        $teamModel  = New Team;
        $canUpdate = $teamModel->canperformAction($team->captain);
        if($canUpdate==false)
        {
            return response()->json(['status'=>'400','message'=>'Can not update team while tournament is incomplete'], 200);
        }
        $inputData = $request->all();
        $updateData = [];
        foreach ($inputData as $fieldName => $fieldValue) {
            if ($fieldName != '_token' && $fieldName != 'game_id' && $fieldName != 'team_id') {
                $updateData[$fieldName] = $fieldValue;
            }
        }
        $logo = $request->file('logo');
        if ($logo) {
            $updateTeamLogo = storeMedia($logo, 'teamlogo');
            $updateData['logo'] = $updateTeamLogo;
        }
        Team::where('id',$team_id)->update($updateData);
        return response()->json(['status'=>200,'message'=>'Team updated successfully'], 200);

    }
    public function chooseCaption(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'team_id'=>'required',
            'user_id'=> 'required',
        ]);
        if($validator->fails()){
            return response()->json(['validation_error'=>$validator->errors()], 200);
        }
        $team_id = $request->team_id;
        $user_id = $request->user_id;

        $team = Team::find($team_id);
        $user = $request->user();
        if(empty($team))
        {
            return response()->json(['status'=>'400','message'=>'Team Not found'], 200);
        }
        if($team->created_by!=$user->id)
        {
            return response()->json(['status'=>'400','message'=>'UnAuthenticated'], 200);
        }
        if($team->created_by==$user_id)
        {
            return response()->json(['status'=>'400','message'=>'You can not mark yourself as captain
            '], 200);
        }
        $userInTeam = TeamMember::where(['user_id'=>$user_id,'team_id'=>$team_id])->first();
        if(empty($userInTeam))
        {
            return response()->json(['status'=>'400','message'=>'User not found in team'], 200);
        }
        if($userInTeam->status==0)
        {
            return response()->json(['status'=>'400','message'=>'User not joined team yet'], 200);
        }
        $team->captain = $user_id;
        $team->update();
        return response()->json(['status'=>200,'message'=>'User is selected as captin'], 200);

    }
}

