<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Game extends Model
{
    use HasFactory, SoftDeletes;
    public function getGames($offset, $limit, $search_string = null)
    {
        $query = $this->query();

        if ($search_string) {
            $query->where('game_name', 'like', '%' . $search_string . '%');
        }

        $games = $query->limit($limit)
            ->offset($offset)
            ->get();

        $games->transform(function ($game) {
            $game->game_image = asset($game->game_image);
            return $game;
        });

        return $games;
    }
    public function gameDetails($game_id)
    {
        $game = $this->select(['id','game_name','game_image'])->where('id',$game_id)->first();
        if(!empty($game))
        {
            $game['game_image'] = getMedia($game->game_image);
            return $game;
        }
        return null;
    }
}
