<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Portfolio extends Model
{
    use HasFactory,SoftDeletes;
    public function portfolioDetails($id)
    {
        $portfolio = $this->find($id);
        if(!empty($portfolio))
        {
            $portfolio['media'] = !empty($portfolio->media)?asset($portfolio->media):'';
            $portfolio['thumbnail'] = !empty($portfolio->thumbnail)?asset($portfolio->thumbnail):'';

            return $portfolio;
        }
        return ;

    }
    
    // Add user relationship
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
