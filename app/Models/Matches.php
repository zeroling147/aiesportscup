<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Matches extends Model
{
    use HasFactory,SoftDeletes;
    protected $guarded = [];
    public function getSwissTournamentMatchs($tournament)
    {
        $groupedMatches = [];
        $matches = $this->where(['tournament_id'=>$tournament->id])->orderBy('round')->get();
        if(count($matches)>0)
        {
            foreach($matches as $match)
            {

                $match['c1'] = ($match->competitor_1!=0)?$this->getName($tournament->game_id,$tournament->format,$match->competitor_1):'Bye';
                $match['c2'] = ($match->competitor_1!=0)?$this->getName($tournament->game_id,$tournament->format,$match->competitor_2):'Bye';
                $groupedMatches[$match['round']][] = $match;

            }
            return $groupedMatches;
        }
        return $matches;
    }
    public function getName($game_id,$format,$userId)
    {
        if($format==1)
        {
            return User::select('username')->where('id',$userId)->first()->username??"";
        }
        else
        {
            return Team::where(['created_by'=>$userId,'game_id'=>$game_id])->first()->name??"";
        }
    }
    public function leaderBoard($tournament)
    {
        $participants = TournamentUser::where('tournament_id',$tournament->id)->pluck('user_id')->toArray();
        if(count($participants))
        {
            $users = [];
            foreach($participants as $singleUser){
                $userdata['name']  = $this->getName($tournament->game_id,$tournament->format,$singleUser);
                $userdata['points'] =$this->getUserPoints($singleUser,$tournament->id);
                $users[]= $userdata;
            }
            return $users;
        }
    }
    public function getUserPoints($user_id,$tournament_id)
    {
        $matches = DB::table('matches')
        ->where('tournament_id', $tournament_id)
        ->where(function ($query) use ($user_id) {
            $query->where('winnerId', $user_id)
                ->orWhere('looserId', $user_id);
        })
        ->selectRaw('COUNT(CASE WHEN winnerId = ? THEN 1 END) as won_matches', [$user_id])
        ->selectRaw('COUNT(CASE WHEN looserId = ? THEN 1 END) as lost_matches', [$user_id])
        ->first();
        return $matches;
    }
}
