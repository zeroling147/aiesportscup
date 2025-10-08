<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TournamentRegion extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = [];
    public function getTournamentRegions($tournamentId,$regions)
    {
        if($regions==1)
        {
            $regions = Region::select(['id','name','description'])->get();
        }
        else
        {
            $regions = $this->join('regions', 'tournament_regions.region_id', '=', 'regions.id')
            ->select('regions.*')
            ->get();
        }
        return $regions;
    }
    public function isAbleToJoinTournament($tournament_id,$user_region_id)
    {
        $region_ids = $this->where('tournament_id',$tournament_id)->pluck('region_id')->toArray();
        if(in_array($user_region_id, $region_ids))
        {
            return 1;
        }
        return 0;
    }
}
