<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserFollower extends Model
{
    use HasFactory,SoftDeletes;
    protected $fillable = ['follower_id','following_id'];
    public function getfollowing($userId)
    {
        $users = $this
                    ->where('follower_id',$userId)
                    ->pluck('following_id')
                    ->toArray();
                    $usersdata = [];
        if(!empty($users))
        {
            $userModel = New User();
            foreach($users as $user)
            {
                $userdata = $userModel->getUserInfo($user);
                if(!empty($userdata))
                {
                    $usersdata[] =$userdata;
                }
            }
        }
        return $usersdata;
    }
    public function getfollowers($userId)
    {
        $users = $this->where('following_id',$userId)
                    ->pluck('follower_id')
                    ->toArray();
                    $usersdata=[];
        if(!empty($users))
        {
            $userModel = New User();
            foreach($users as $user)
            {
                $userdata = $userModel->getUserInfo($user);
                if(!empty($userdata))
                {
                    $usersdata[] =$userdata;
                }
            }
        }
        return $usersdata;
    }
    public static function checkFollowing($user_id,$loggedInUserId)
    {
        return !empty(UserFollower::where(['follower_id'=>$loggedInUserId,'following_id'=>$user_id])->first())?1:0;

    }
    public static function getfollowingCount($user_id)
    {
        return UserFollower::where(['follower_id'=>$user_id])->count();
    }
    public static function getfollowerCount($user_id)
    {
        return UserFollower::where(['follower_id'=>$user_id])->count();
    }

}
