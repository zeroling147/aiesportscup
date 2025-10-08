<?php

namespace App\Models;

use Carbon\Carbon;
use App\Models\Game;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tournament extends Model
{
    use HasFactory ,SoftDeletes;

    protected $guarded = [];
    public function organization()
    {
        return $this->belongsTo(Organization::class, 'org_id');
    }
    public function searchTournaments($search,$limit,$offset,$user_id,$searchtype='api')
    {
        $tournaments = [];
        $query = $this->where('name', 'like', '%' . $search . '%')->where('tournament_status','incomplete');
        if($searchtype=='api')
        {
            $tournaments = $query->offset($offset)->limit($limit)->get();
        }
        else{
            $tournaments = $query->paginate(2);

        }
        if(!empty($tournaments))
        {
            foreach($tournaments as $tournament)
            {
                $regionModel = New Region();
                $orgModel = New Organization();
                $tournament['region'] = $regionModel->regionShortInfo($tournament->region_id);
                $tournament['organization'] = $orgModel->orgShortInfo($tournament->org_id);
                $tournament['banner'] = !empty($tournament->banner)?asset($tournament->banner):'';
            }
        }
        return $tournaments;
    }
    public  function getTournamentDetails($tournamentId)
    {
        $tournament = $this->find($tournamentId);

        if(!empty($tournament))
        {
            $tournament = $this->compileTournament($tournament);

            return $tournament;
        }

        return;
    }
    public function compileTournament($tournament)
    {

        $regionModel = New Region();
        $orgModel = New Organization();

        $tournament['game_name'] = Game::select('game_name')->where('id',$tournament->game_id)->first()->game_name??'';
        $tournament['region'] = $regionModel->regionShortInfo($tournament->region_id);
        $tournament['organization'] = $orgModel->orgShortInfo($tournament->org_id);
        $tournament['banner'] = !empty($tournament->banner)?asset($tournament->banner):'';
        return $tournament;
    }

    public function getTournamentShortInfo($id ,$request_type='')
    {

        $tournament = Tournament::select(['id', 'name', 'dateIni', 'start_time', 'banner', 'org_id', 'region_id','game_id','description'])
        ->where('id', $id);

    // Check if $search_type is 'History' and apply the date condition
        if ($request_type === 'History') {
            $tournament->where('created_at', '>=', Carbon::now()->subDays(14));
        }

    // Get the first record
        $tournament = $tournament->first(); if(!empty($tournament))
        {
            return $this->compileTournament($tournament);
        }
    }

    public function relation_org()
    {
        return $this->belongsTo(Organization::class, 'org_id');
    }
    public function region()
    {
        return $this->belongsTo(Region::class, 'region_id',);
    }
    public function game()
    {
        return $this->belongsTo(Game::class, 'game_id');
    }
    
    public function contacts()
    {
        return $this->hasMany(TournamentContact::class)->orderBy('sort_order');
    }
    public function deleteTournament($tournament_id)
    {
        $tournament = $this->find($tournament_id);
        if(!empty($tournament))
        {
            TournamentUser::where('tournament_id',$tournament_id)->delete();
            TournamentRegion::where('tournament_id',$tournament_id)->delete();
            Matches::where('tournament_id',$tournament_id)->delete();
            // TournamentFollower::where('tournament_id',$tournament_id);
            // TournamentAnnouncement::where('tournament_id',$tournament_id)->delete();
            if($tournament->is_reward==1)
            {
                $transaction = New Transaction();
                $transaction->user_id = $tournament->user_id;
                $transaction->amount = $tournament->total_reward;
                $transaction->flag ='C';
                $transaction->description ='Tournament reward back';
                $transaction->save();
                $transaction = New Transaction();
                $transaction->user_id = 1;
                $transaction->amount = $tournament->total_reward;
                $transaction->flag ='D';
                $transaction->description ='Tournament reward back';
                $transaction->save();
            }
            $tournament->delete();
        }
        return false;

    }
    public function getTournamentHistory($user_id)
    {
        $captinArray = [];
        // $captinArray   = $this->getTeams($user_id);
        $captinArray[] = $user_id;
        $tournamentIds = TournamentUser::whereIn('user_id',$captinArray)->pluck('tournament_id')->toArray();
        $tournaments = [];
        if(count($tournamentIds)> 0)
        {
            foreach($tournamentIds as $tournament_id)
            {
                $tournamentdata = $this->getTournamentShortInfo($tournament_id,'History');
                if(!empty($tournamentdata)){
                    $tournaments[] = $tournamentdata;
                }
            }
            return $tournaments;
        }
        return $tournaments;
    }
    public function getTeams($user_id)
    {
        $captains = TeamMember::with('team')
                ->whereIn('user_id', $user_id)
                ->get()
                ->pluck('team.captin');  // Extract the captains from the team relationship

    return $captains->toArray();
    }

}
