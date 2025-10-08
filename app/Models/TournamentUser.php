<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TournamentUser extends Model
{
    use HasFactory,SoftDeletes;
    protected $guarded = [];
    public function checkUserjoined($userid,$tournamentId)
    {
        $checkJoinedTournament = $this->where(['user_id'=>$userid,'tournament_id'=>$tournamentId])->first();
        if(!empty($checkJoinedTournament))
        {
            return true;
        }
        return false;
    }
}
