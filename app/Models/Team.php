<?php

namespace App\Models;

use App\Models\Tournament;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Team extends Model
{
    use HasFactory , SoftDeletes;
    protected $guarded = [];
    
    protected $fillable = [
        'name', 'about', 'logo', 'game_id', 'captain',
        'discord', 'twitter', 'twitch', 'youtube', 'instagram', 'facebook', 'website'
    ];
    public function getTeamDetails($team_id,$user_id)
    {
        $team = $this->where('id',$team_id)->first();
        $team['logo'] = getMedia($team->logo);
        $gameModel = New Game ;
        $teamMemberModel = New TeamMember();
        $team['game'] = $gameModel->gameDetails($team->game_id);
        $team['members'] = $teamMemberModel->teamMemberList($team_id,$user_id);
        return $team;
    }
    public function getTeamShortDetails($game_id,$user_id)
    {
        $team = $this->where(['game_id'=> $game_id,'captain'=>$user_id])->first();
        $team['logo'] = getMedia($team->logo);
        return $team;
    }
    public function getTeamDetailsSeperateUser($team_id,$user_id)
    {
        $team = $this->where('id',$team_id)->first();
        $team['logo'] = getMedia($team->logo);
        $gameModel = New Game ;
        $userModel= New User;
        $teamMemberModel = New TeamMember();
        $team['game'] = $gameModel->gameDetails($team->game_id);
        $team['captain_info'] = $userModel->getuserinfo($team->captain,$user_id);
        $team['members'] = $teamMemberModel->teamMemberListUser($team_id,$user_id);
        return $team;
    }

    public function game()
    {
        return $this->belongsTo(Game::class,'game_id');
    }
    public function checkPlayerExistnace($game_id,$user_id)
    {
        $getgameTeams =  $this->where('game_id',$game_id)->pluck('id')->toArray();

        $getusers = TeamMember::whereIn('team_id',$getgameTeams)->where(['user_id'=>$user_id,'status'=>1])->count();
        return $getusers;
    }
    public function captaindata()
    {
        return $this->belongsTo(User::class,'captain');
    }
    public function canperformAction($captain)
    {

        $tournamentids = TournamentUser::where('user_id',$captain)->pluck('tournament_id')->toArray();
        if(!empty($tournamentids))
        {
            $tournaments = Tournament::whereIn('id',$tournamentids)->where('tournament_status','incomplete')->count();
            if($tournaments>0)
            {
                return false;
            }

        }
        return true;
    }
    public function UserInTeam($user_id,$game_id)
    {
        $teams = TeamMember::where(['user_id'=>$user_id,'status'=>1])->pluck('team_id')->toArray();
        $alreadyExist = 0;
        if(count($teams)>0)
        {
            foreach($teams as $team)
            {
                $teamData = Team::select('game_id')->where('id',$team)->first();
                if(!empty($teamData) && $teamData->game_id==$game_id)
                {
                    $alreadyExist=1;
                }
            }
        }

        return $alreadyExist;
    }
    
    public function teamMember()
    {
        return $this->hasMany(TeamMember::class, 'team_id');
    }
    
    public function members()
    {
        return $this->belongsToMany(User::class, 'team_members', 'team_id', 'user_id')
                    ->wherePivot('status', 1)
                    ->withPivot('status', 'created_at');
    }

}
