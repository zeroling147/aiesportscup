<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TeamMember extends Model
{
    use HasFactory,SoftDeletes;
    protected $guarded=[];
    public function teamMemberList($team_id,$user_id)
    {
        $team = Team::where('id',$team_id)->first();
        $teammembers = $this->where(['team_id'=>$team_id,'status'=>1])->get();
        if(!empty($teammembers))
        {
            $userModel  = New User;
            $members = [];
            foreach($teammembers as $teammember)
            {
                $userdata = $userModel->getUserInfo($teammember->user_id,$user_id);
                $userdata['captain'] = ($team->captain==$teammember->user_id)?1:0;
                $members[] = $userdata;
            }
            return $members;
        }
    }
    public function teamMemberListUser($team_id,$user_id)
    {
        $team = Team::where('id',$team_id)->first();
        $teammembers = $this->where('team_id',$team_id)->where('user_id','!=',$team->captain)->where('status',1)->get();
        if(!empty($teammembers))
        {
            $userModel  = New User;
            $members = [];
            foreach($teammembers as $teammember)
            {
                $userdata = $userModel->getUserInfo($teammember->user_id,$user_id);
                $userdata['captain'] = ($team->captain==$teammember->user_id)?1:0;
                $members[] = $userdata;
            }
            return $members;
        }
    }
}
