<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrganizationFollower extends Model
{
    use HasFactory , SoftDeletes;
    protected $fillable = ['user_id','org_id'];
    public function checkUserFollowOrg($userId,$orgId)
    {
        $checkorgfollowing = $this->where(['user_id'=>$userId,'org_id'=>$orgId])->first();
        if(!empty($checkorgfollowing))
        {
            return 1;
        }
        return 0;
    }
}
