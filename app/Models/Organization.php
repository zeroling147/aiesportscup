<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Organization extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'type',
        'logo',
        'header_image',
        'description',
        'discord_invite_link',
        'twitch_username',
        'email',
        'website',
        'facebook',
        'instagram',
        'followers_count',
        'is_verified',
        'created_by',
        'updated_by'
    ];

    public function orgShortInfo($id)
    {
        $org = $this->withTrashed()->select(['id','name','description','email','logo','followers_count'])->where('id',$id)->first();
        if(!empty($org))
        {
            $org['logo'] = !empty($org->logo)?asset($org->logo):'';
        }
        return $org;
    }
    public function searchOrganization($search,$limit,$offset,$user_id,$searchtype='api')
    {
        $organizations = [];
        $userModel = New User;

        $query = $this->where('name', 'like', '%' . $search . '%');
        if($searchtype=='api')
        {
            $organizations = $query->offset($offset)->limit($limit)->get();
        }
        else{
            $organizations = $query->paginate(20);
        }
        if(!empty($organizations))
        {
            foreach($organizations as $org)
            {
                $org['userdata'] =$userModel->getUserInfo($org->created_by,$user_id);
                $org['logo'] = getMedia($org->logo);
                $org['header_image'] = getMedia($org->header_image);
            }
        }
        return $organizations;
    }
    public function getOrganizationData($id,$userId)
    {
        $organization = $this->find($id);
        if(!empty($organization))
        {
            $organization['logo'] = getMedia($organization->logo);
            $organization['header_image'] = getMedia($organization->header_image);
            $userModel = New User;
            $organization['userdata'] =$userModel->getUserInfo($organization->created_by);
            $organizationFollower = New OrganizationFollower();
            $organization['is_following'] = $organizationFollower->checkUserFollowOrg($userId,$id);
            return $organization;
        }
        return null;
    }
    

}
