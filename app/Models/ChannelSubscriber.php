<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChannelSubscriber extends Model
{
    protected $guarded = [];
    public static function checSubscribed($user_id,$channel_id)
    {
        $check =ChannelSubscriber::where(['user_id'=>$user_id,'channel_id'=>$channel_id])->first();
        return !(empty($check))?1:0;
    }
}
