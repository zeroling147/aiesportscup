<?php

namespace App\Http\Controllers\API;

use App\Models\User;

use App\Models\Channel;
use App\Models\Livestream;

use App\Models\Tournament;
use App\Models\ChannelMedia;
use App\Models\Notification;
use App\Models\Organization;
use Illuminate\Http\Request;
use App\Models\TournamentUser;
use App\Http\Controllers\Controller;
use App\Models\OrganizationFollower;
use Illuminate\Support\Facades\Validator;

class OrganizationController extends Controller
{
    public function createOrganization(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'=>'required',
            'type'=>'required',

            //  'header_image'=>'required',
            'logo'=>'required',
            'description' => 'required',
        ]);

        if($validator->fails()){
           return response()->json(['status'=>'200','message'=>$validator->errors()], 200);

        }
        $user = $request->user();
        $organization = New Organization;

        $organization->name = $request->name;
        $organization->type = $request->type;
        $organization->description = $request->description;
        $organization->twitch_username = $request->twitch_username;
        $organization->email = $request->email;
        $organization->website = $request->website??"";
        $organization->facebook = !empty($request->facebook)?$request->facebook:'';
        $organization->instagram = $request->instagram??'';
        $organization->created_by = $request->user()->id;
        $logo = $request->file('logo');
        $header_image = $request->file('header_image');
        if ($logo) {
            $uploadlogoPath = storeMedia($logo, 'logo');
            $organization->logo= $uploadlogoPath;
        }
         if ($header_image) {
            $uploadHeaderImage = storeMedia($header_image, 'header_image');
            $organization->header_image= $uploadHeaderImage;
        }
        
        $organization->save();
        $organizationData = $organization->getOrganizationData($organization->id,$user->id);
        return response()->json(['status'=>200,'message'=>'The organization is created','data'=>$organizationData], 200);
    }   
    public function followOrganization(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'org_id'=>'required',
         ]);

        if($validator->fails()){
            return response()->json(['validation_error'=>$validator->errors()], 200);
        }
        $org_id = $request->org_id;
        $user = $request->user();
        $organization = Organization::find($org_id);
        if(empty($organization))
        {
            return response()->json(['status'=>400,'message'=>'Please enter valid orgazniation '], 200);
        }
        $checkOldData = OrganizationFollower::where(['user_id'=>$user->id,'org_id'=>$org_id])->first();
		if($organization->created_by==$user->id){
            return response()->json(['status'=>400,'message'=>'Can not follow your own organization'], 200);
        }
        if(empty($checkOldData))
        {
            OrganizationFollower::create(['user_id'=>$user->id,'org_id'=>$org_id]);
            $organization->increment('followers_count');
			$notification = New Notification();
            $notification->from_user_id = $user->id;
            $notification->to_user_id = $organization->created_by;
            $notification->organization_id = $org_id;
            $notification->text = 'start following the organization';
            $notification->notification_type = 'follow_organization';
            $notification->save();
            $userprofile = getMedia($user->profile_image);
            $username = $user->first_name.' '.$user->last_name;
            $ownerdata= User::select(['device_id'])->where('id',$organization->created_by)->first();
            if(!empty($ownerdata) && ($ownerdata->notify_follow_org==1))
            {
                sendPushNotification($ownerdata->device_id,'New Organization Follower',$username.'start following your organization');
            }
            return response()->json(['status'=>200,'message'=>'Follow Organization Successfully'], 200);
        }
        else{
            OrganizationFollower::where('id',$checkOldData->id)->delete();
            $organization->decrement('followers_count');
            return response()->json(['status'=>200,'message'=>'Un Follow Organization Successfully'], 200);
        }
    }
    public function getPopularOrganization(Request $request)
    {

        $organizations= Organization::orderBy('followers_count','desc')->limit(10)->get();
        $user = $request->user();
        $userModel = New User;
        $organizationfollower = New OrganizationFollower();
        foreach($organizations as $org)
        {
            $org['userdata'] =$userModel->getUserInfo($org->created_by,$user->id);
            $org['logo'] = getMedia($org->logo);
            $org['header_image'] = getMedia($org->header_image);
            $org['is_following'] = $organizationfollower->checkUserFollowOrg($user->id,$org->id);
        }
        return response()->json(['status'=>200,'message'=>'Popular Organizations fetch Successfully','data'=>$organizations], 200);
    }

    public function getMyOrganizaitons(Request $request)
    {

        $user = $request->user();
        $user_id = $user->id;
        $offset = (!empty($request->offset))?$request->offset:0;
        $limit = (!empty($request->limit))?$request->limit:6;
        $organizations= Organization::where('created_by',$user_id)->offset($offset)->limit($limit)->latest()->get();
        $userModel = New User;
        $organizationfollower = New OrganizationFollower();
        foreach($organizations as $org)
        {
            $org['userdata'] =$userModel->getUserInfo($org->created_by,$user->id);
            $org['logo'] = getMedia($org->logo);
            $org['header_image'] = getMedia($org->header_image);
            $org['is_following'] = $organizationfollower->checkUserFollowOrg($user_id,$org->id);

        }
        return response()->json(['status'=>200,'message'=>' fetch Organization  Successfully','data'=>$organizations], 200);
    }
    public function getOrganizationDetail(Request $request)
    {
          $validator = Validator::make($request->all(), [
          'org_id'=>'required',

        ]);

        if($validator->fails()){
            return response()->json(['status'=>400,'validation_error'=>$validator->errors()], 200);
        }
        $org = Organization::find($request->org_id);
        $user = $request->user();
        $org_id = $request->org_id;
        if(!empty($org))
        {
            $userModel = New User;
            $organizationfollower = New OrganizationFollower();
            $org['userdata'] =$userModel->getUserInfo($org->created_by,$user->id);
            $org['logo'] = getMedia($org->logo);
            $org['header_image'] = getMedia($org->header_image);

            $org['is_following'] = $organizationfollower->checkUserFollowOrg($user->id,$org->id);
                return response()->json(['status'=>200,'message'=>'User Organizations Fetch successfully','data'=>$org], 200);
        }
        return response()->json(['status'=>200,'message'=>'Organizations not found'], 200);
    }
    public function getFollowedOrganizations(Request $request)
    {
        $user  = $request->user();
        $offset = (!empty($request->offset))?$request->offset:0;
        $limit = (!empty($request->limit))?$request->limit:6;
        $orgs = OrganizationFollower::where('user_id',$user->id)->limit($limit)->offset($offset)->get();
        if(!empty($orgs))
        {
            $organizationModel = New Organization();
            $organizations = [];
            foreach($orgs as $org)
            {
                $org = $organizationModel->getOrganizationData($org->org_id,$user->id);
                if(!empty($org))
                {
                    $organizations[] = $org;
                }
            }
            return response()->json(['status'=>200,'message'=>'Followed Organizations fetch successfully','data'=>$organizations], 200);
        }
        return response()->json(['status'=>200,'message'=>'No Organization found'], 200);
    }
    public function deleteOrganization(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'org_id'=>'required',

        ]);
        if($validator->fails()){
            return response()->json(['status'=>400,'validation_error'=>$validator->errors()], 200);
        }
        $org_id  =$request->org_id;
        $user = $request->user();
        $org = Organization::find($org_id);

        if(empty($org))
        {
            return response()->json(['status'=>400,'message'=>'Organization not found'], 200);
        }
        if($org->created_by==$user->id)
        {
            OrganizationFollower::where('org_id',$org_id)->delete();
            $org->delete();
            $tournaments = Tournament::where('org_id',$org_id)->get();
            $channel_ids = Channel::where('org_id',$org_id)->pluck('id')->toArray();
            Livestream::whereIn('channel_id',$channel_ids)->delete();
            ChannelMedia::whereIn('channel_id',$channel_ids)->delete();
            
            foreach($tournaments as $tournament)
            {
                Tournament::where('id',$tournament->id)->get();
                TournamentUser::where('tournament_id',$tournament->id)->delete();
            }
            return response()->json(['status'=>200,'message'=>"Organization is deleted"], 200);
        }
        return response()->json(['status'=>401,'message'=>"Un Authenticated"], 200);
    }

    public function updateOrganization(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'org_id'=>'required',
        ]);
        if($validator->fails()){
            return response()->json(['status'=>400,'validation_error'=>$validator->errors()], 200);
        }
        $org_id = $request->org_id;
        $loggedInUserId = $request->user()->id;
        $org = Organization::find($org_id);
        if(empty($org))
        {
            return response()->json(['status'=>400,'message'=>"Organization not found"], 200);
        }
        if($org->created_by!=$loggedInUserId)
        {
            return response()->json(['status'=>400,'message'=>"Un Authenticated"], 200);
        }
        $inputData = $request->all();
        foreach ($inputData as $fieldName => $fieldValue) {
            if ($fieldName != '_token' && $fieldName != 'org_id' && $fieldName != 'logo' ) {
                $updateData[$fieldName] = $fieldValue;
            }
        }
        $logo = $request->file('logo');
        $header_image = $request->file('header_image');
        if ($logo) {
            $uploadlogoPath = storeMedia($logo, 'logo');
            $updateData['logo']= $uploadlogoPath;
        }
        if ($header_image) {
            $updateData['header_image']=storeMedia($header_image, 'header_image');
        }
        Organization::where('id',$org_id)->update($updateData);
        $organizationModel = New Organization();
        $organizationData = $organizationModel->getOrganizationData($org_id,$loggedInUserId);
        return response()->json(['status'=>200,'message'=>'The organization is updated','data'=>$organizationData], 200);
    }
    public function getUserOrganizations(Request $request)
    {
        $user = $request->user();
        $userId = $user->id;
        $organizations = Organization::where('created_by', $userId)->get();
        if(count($organizations))
        {
            $userModel = New User;
            $organizationfollower = New OrganizationFollower();
            foreach($organizations as $org)
            {
                $org['userdata'] =$userModel->getUserInfo($org->created_by);
                $org['logo'] = getMedia($org->logo);
                $org['header_image'] = getMedia($org->header_image);
                $org['is_following'] = $organizationfollower->checkUserFollowOrg($userId,$org->id);
            }
        return response()->json(['status'=>200,'message'=>'The Organization found successfully','data'=>$organizations], 200);

        }
        return response()->json(['status'=>200,'message'=>'The Organization not found successfully','data'=>$organizations], 200);


    }
    public function getAllOrganizations(Request $request)
    {
        $limit = $request->limit??10;
        $offset =$request->offset??0;
        $userId = $request->user()->id;
        $organizations = Organization::limit($limit)->offset($offset)->get();
        if(count($organizations))
        {
            $userModel = New User;
            $organizationfollower = New OrganizationFollower();
            foreach($organizations as $org)
            {
                $org['userdata'] =$userModel->getUserInfo($org->created_by);
                $org['logo'] = getMedia($org->logo);
                $org['header_image'] = getMedia($org->header_image);
                $org['is_following'] = $organizationfollower->checkUserFollowOrg($userId,$org->id);
            }
        return response()->json(['status'=>200,'message'=>'The Organization found successfully','data'=>$organizations], 200);

        }
        return response()->json(['status'=>200,'message'=>'The Organization not found successfully','data'=>$organizations], 200);


    }

}
