<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Channel extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'org_id', 'user_id', 'name', 'logo', 'header', 'description', 'follower_count'
    ];
    
    public function organization()
    {
        return $this->belongsTo(Organization::class, 'org_id');
    }
    
    public function channelDetail($channel_id,$user_id=0)
    {
        $channel = $this->find($channel_id);
        if(!empty($channel))
        {
            $channel['header'] = getMedia($channel->header);
            $channel['logo'] = getMedia($channel->logo);
            $channel['subscribed'] = ChannelSubscriber::checSubscribed($user_id,$channel_id);
            return $channel;
        }
        return null;
    }
}
