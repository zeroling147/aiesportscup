<?php

namespace App\Http\Controllers\Api;

use App\Models\Channel;
use App\Models\Package;
use App\Models\Livestream;
use App\Models\ChannelMedia;
use App\Models\Organization;
use Illuminate\Http\Request;
use App\Models\LivestreamMember;
use App\Models\ChannelSubscriber;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
// use App\Classes\AgoraDynamicKey\RtcTokenBuilder;
// include ("./../app/Classes/AgoraDynamicKey/RtcTokenBuilder.php");
class ChannelController extends Controller
{
    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'org_id'=>'required',
            'name'=>'required',
        ]);
        if($validator->fails()){
            return response()->json(['status'=>400,'validation_error'=>$validator->errors()], 200);
        }
        $org_id = $request->org_id;
        $org  = Organization::find($org_id);
        $loggedinUser = $request->user();
        if(empty($org))
        {
            return response()->json(['status'=>400,'message'=>'Organization not found'], 200);
        }
        if($org->created_by!=$loggedinUser->id)
        {
            return response()->json(['status'=>400,'message'=>'Use your own organization for cahnnel'], 200);
        }
        $channel = New Channel();
        $channel->org_id = $request->org_id;
        $channel->user_id = $loggedinUser->id;
        $channel->description = $request->description;

        $channel->name = $request->name;
        $logo = $request->file('logo');
        if (!empty($logo)) {
            $channel->logo= storeMedia($logo, 'logo');
        }
        $header = $request->file('header');
        if (!empty($header)) {
            $channel->header= storeMedia($header, 'header');
        }
        $channel->save();
        return response()->json(['status'=>200,'message'=>'Channel cretaed successfully'], 200);


    }
    public function channelDetail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'channel_id'=>'required',
        ]);
        if($validator->fails()){
            return response()->json(['status'=>400,'validation_error'=>$validator->errors()], 200);
        }
        $channel_id =  $request->channel_id;
        $channelModel = New Channel();
        $user_id = $request->user()->id;
        $channeldetail = $channelModel->channelDetail($channel_id,$user_id);
        if($channeldetail!=null)
        {
            return response()->json(['status'=>200,'message'=>"channel detail found successfully",'data'=>$channeldetail], 200);
        }
        return response()->json(['status'=>200,'message'=>"channel detail not found",'data'=>$channeldetail], 200);

    }
    public function getChannel(Request $request)
    {
        $limit = $request->limit??10;
        $offset = $request->offset??0;
        $user = $request->user();
        $channels = Channel::limit($limit)->offset($offset)->get();

        if(count($channels)>0)
        {
            foreach($channels as $channel)
            {
                $channel['header'] = getMedia($channel->header);
                $channel['logo'] = getMedia($channel->logo);
                $channel['subscribed'] = ChannelSubscriber::checSubscribed($user->id,$channel->id);
            }
            return response()->json(['status'=>200,'message'=>"channel fetch successfully",'data'=>$channels], 200);
        }
        return response()->json(['status'=>200,'message'=>"channel  not found",'data'=>$channels], 200);
    }
    public function subscribeChannel(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'channel_id'=>'required',
        ]);
        if($validator->fails()){
            return response()->json(['status'=>400,'validation_error'=>$validator->errors()], 200);
        }
        $channel_id =  $request->channel_id;
        $channel = Channel::find($channel_id);
        $loggedInUser = $request->user();
        if(empty($channel))
        {
            return response()->json(['status'=>400,'message'=>"channel not found"], 200);
        }
        if($loggedInUser->id==$channel->user_id)
        {
            return response()->json(['status'=>400,'message'=>"can not subscribed your own channel"], 200);
        }
        $alreadySubscribed = ChannelSubscriber::where(['user_id'=>$loggedInUser->id,'channel_id'=>$channel_id])->first();
        if(!empty($alreadySubscribed))
        {
            $alreadySubscribed->delete();
            $channel->decrement('follower_count');
            return response()->json(['status'=>200,'message'=>"Channel unsubscribed successfully"], 200);
        }
        $alreadySubscribed = ChannelSubscriber::create(['user_id'=>$loggedInUser->id,'channel_id'=>$channel_id]);
        $channel->increment('follower_count');
        return response()->json(['status'=>200,'message'=>"Channel subscribed successfully"], 200);
    }
    public function getChannelByOrg(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'org_id'=>'required',
        ]);
        if($validator->fails()){
            return response()->json(['status'=>400,'validation_error'=>$validator->errors()], 200);
        }
        $org_id = $request->org_id;
        $limit = $request->limit??10;
        $offset = $request->offset??0;
        $user = $request->user();
        $channels = Channel::where('org_id',$org_id)->limit($limit)->offset($offset)->get();
        if(count($channels)>0)
        {
            foreach($channels as $channel)
            {
                $channel['header'] = getMedia($channel->header);
                $channel['logo'] = getMedia($channel->logo);
                $channel['subscribed'] = ChannelSubscriber::checSubscribed($user->id,$channel->id);
            }
            return response()->json(['status'=>200,'message'=>"Organization channels fetch successfully",'data'=>$channels], 200);
        }
        return response()->json(['status'=>200,'message'=>" Orgaaniation channels  not found",'data'=>$channels], 200);
    }
    public function getSubscribedChannels(Request $request)
    {
        $user = $request->user();
        $limit = $request->limit??10;
        $offset = $request->offset??0;
        $channelLIst = ChannelSubscriber::where('user_id',$user->id)->pluck('channel_id')->toArray();
        $channels = Channel::whereIn('id',$channelLIst)->limit($limit)->offset($offset)->get();
        if(count($channels)>0)
        {
            foreach($channels as $channel)
            {
                $channel['header'] = getMedia($channel->header);
                $channel['logo'] = getMedia($channel->logo);
                $channel['subscribed'] = 1;
            }
            return response()->json(['status'=>200,'message'=>"Subscribed channels fetch successfully",'data'=>$channels], 200);
        }
        return response()->json(['status'=>200,'message'=>" Subscribed channels not found",'data'=>$channels], 200);
    }
    public function getChannelMedia(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'channel_id'=>'required',
        ]);
        if($validator->fails()){
            return response()->json(['status'=>400,'validation_error'=>$validator->errors()], 200);
        }
        $channel_id = $request->channel_id;
        $channel = Channel::find($channel_id);
        if(empty($channel))
        {
            return response()->json(['status'=>400,'message'=>"channel not found"], 200);
        }
        $limit = $request->limit??10;
        $offset = $request->offset??0;
        $channelMedias = ChannelMedia::where('channel_id',$channel_id)->limit($limit)->offset($offset)->get();
        if(count($channelMedias)>0)
        {
            foreach($channelMedias as $singlemedia)
            {
                $singlemedia['media'] = getMedia($singlemedia->media);
            }
            return response()->json(['status'=>200,'message'=>"Channel Media fetch successfully",'data'=>$channelMedias], 200);
        }
        return response()->json(['status'=>200,'message'=>"Channel Media not found",'data'=>$channelMedias], 200);
    }
    public function uploadChannelMedia(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'channel_id' => 'required', // Ensure 'channel_id' is provided
            'media' => [
                'required',               // Ensure the video is provided
                'file',
                'mimetypes:video/mp4,video/avi,video/mpeg,video/quicktime', // Allow only specific video formats
                'max:10240',              // Limit file size to 10MB
            ],
        ]);

        if($validator->fails()){
            return response()->json(['status'=>400,'validation_error'=>$validator->errors()], 200);
        }
        $channel_id = $request->channel_id;
        $channel = Channel::find($channel_id);
        $user = $request->user();
        if(empty($channel))
        {
            return response()->json(['status'=>400,'message'=>"channel not found"], 200);
        }
        if($channel->user_id!=$user->id)
        {
            return response()->json(['status'=>400,'message'=>"UnAuthenticated"], 200);
        }
        $channelMedia = New ChannelMedia;
        $channelMedia->user_id = $user->id;
        $channelMedia->media = storeMedia($request->file('media'),'channel_media');
        $channelMedia->channel_id = $request->channel_id;
        $channelMedia->caption_text = $request->caption_text??null;
        $channelMedia->save();
        return response()->json(['status'=>200,'message'=>"Media is uploaded on channel"], 200);
    }
    public function deleteChannelMedia(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'media_id'=>'required'
        ]);
        if($validator->fails()){
            return response()->json(['status'=>400,'validation_error'=>$validator->errors()], 200);
        }
        $media_id = $request->media_id;
        $channe_media = ChannelMedia::find($media_id);
        $user = $request->user();
        if(empty($channe_media))
        {
            return response()->json(['status'=>400,'message'=>"Media not found"], 200);
        }
        if($channe_media->user_id!=$user->id)
        {
            return response()->json(['status'=>400,'message'=>"UnAuthenticated"], 200);
        }
        $channe_media->delete();
        return response()->json(['status'=>200,'message'=>"Channel media deleted successfully"], 200);
    }
    public function popularChannel(Request $request)
    {

        $user = $request->user();
        $limit = $request->limit??10;
        $offset = $request->offset??0;
        $channels = Channel::orderBy('followers_count')->limit(10)->get();
        if(count($channels)>0)
        {
            foreach($channels as $channel)
            {
                $channel['header'] = getMedia($channel->header);
                $channel['logo'] = getMedia($channel->logo);
                $channel['subscribed'] = ChannelSubscriber::checSubscribed($user->id,$channel->id);;
            }
            return response()->json(['status'=>200,'message'=>"Subscribed channels fetch successfully",'data'=>$channels], 200);
        }
        return response()->json(['status'=>200,'message'=>" Subscribed channels not found",'data'=>$channels], 200);

    }
    public function generateAgoraToken(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'channel_name'=>'required',
            'channel_id'=>'required',
            'title'=>'required'
        ]);
        if($validator->fails()){
            return response()->json(['status'=>400,'validation_error'=>$validator->errors()], 200);
        }
        $user = $request->user();
        $pacakge = Package::where('id',$user->level)->first();
        if(empty($pacakge))
        {
            return response()->json(['status'=>400,'message'=>'Package not found'], 200);
        }
        $userpackage  = $user->package;
        $currentMonth = now()->month;
        $currentYear = now()->year;
        $tournament_count = Livestream::whereYear('created_at', $currentYear)
                    ->whereMonth('created_at', $currentMonth)
                ->count();

        if($tournament_count>$userpackage->live_stream)
        {
            return response()->json(['status'=>400,'message'=>'Your livestream limit is exceeded upgrade plan to create more livestream.'], 200);
        }
        $appID = env('agora_app_id');
        $appCertificate = env('agora_app_cert');
        $channelName = $request->channel_name;
        LiveStream::where('channel_id',$request->channel_id)->update(['status'=>'completed']);
        $role = RtcTokenBuilder::RolePublisher;
        $expireTimeInSeconds = 7200;
        $currentTimestamp = now()->getTimestamp();
        $privilegeExpiredTs = $currentTimestamp + $expireTimeInSeconds;
        $token = RtcTokenBuilder::buildTokenWithUid($appID, $appCertificate, $channelName, 0, $role, $privilegeExpiredTs);
        $livestream  = New Livestream();
        $livestream->user_id = $request->user()->id;
        $livestream->channel_id = $request->channel_id;
        $livestream->agora_channel_name = $channelName;
        $livestream->agoratoken = $token;

        $livestream->title = $request->title;
        $thumbnail = $request->file('thumbnail');
        if(!empty($thumbnail))
        {
            $livestream->thumbnail = storeMedia($thumbnail,'livesream_thumbnail');
        }
        $livestream->save();
        $livestreamdata = Livestream::find($livestream->id);
        $livestreamdata['thumbnail'] = getMedia($livestreamdata->thumbnail);
        return response()->json(['status' => 200, 'message' => "token generated successfully", 'data'=>$livestreamdata]);
    }
    public function endLiveStream(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'livestream_id'=>'required',
        ]);
        if($validator->fails()){
            return response()->json(['status'=>400,'validation_error'=>$validator->errors()], 200);
        }
        $livestream_id= $request->livestream_id;
        $livestream = Livestream::find($livestream_id);
        $user_id = $request->user()->id;
        if($user_id!=$livestream->user_id)
        {
            return response()->json(['status'=>400,'message'=>'Unauthenticated'], 200);
        }
        if($livestream->status=='completed')
        {
            return response()->json(['status'=>400,'message'=>'Livestream already ended'], 200);
        }
        $livestream->status=='completed';
        return response()->json(['status'=>200,'message'=>'Livestream  ended successfully'], 200);
    }
    public function LivestreamList(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'channel_id'=>'required',
        ]);
        if($validator->fails()){
            return response()->json(['status'=>400,'validation_error'=>$validator->errors()], 200);
        }
        $channel_id= $request->channel_id;
        $limit = $request->limit??10;
        $offset = $request->offset??0;

        $livestreams = Livestream::where(['channel_id'=>$channel_id,'status'=>'active'])->limit($limit)->offset($offset)->get();
        if(count($livestreams))
        {
            foreach($livestreams as $livestream)
            {
                $livestream['thumbnail'] = getMedia($livestream->thumbnail);
            }
        }
        return response()->json(['status'=>200,'message'=>'Livestream fetch  successfully','data'=>$livestreams], 200);
    }
    public function joinLivestream(Request $request)
{
    // Validate request using Laravel's default validation messages
    $validator = Validator::make($request->all(), [
        'livestream_id' => 'required|exists:livestreams,id'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 400,
            'message' => 'Validation Error',
            'errors' => $validator->errors()
        ], 200);
    }

    $user_id = $request->user()->id;
    $livestream_id = $request->livestream_id;

    $livestream = Livestream::findOrFail($livestream_id);

    // Prevent user from joining their own livestream
    if ($livestream->user_id == $user_id) {
        return response()->json([
            'status' => 400,
            'message' => 'You cannot join your own livestream.',
        ], 200);
    }
    $checkOldLiveStream = LivestreamMember::where(['user_id' => $user_id, 'livestream_id' => $livestream_id])->first();
    if (!empty($checkOldLiveStream)) {
        if(($checkOldLiveStream->status==0))
        {
            return response()->json([
                'status' => 400,
                'message' => 'You are already a member of this livestream.',
            ], 200);
        }
        else{
            LivestreamMember::where('id',$checkOldLiveStream->id)->update([
                'status' => 0
            ]);
        }
    }
    LivestreamMember::create([
        'user_id' => $user_id,
        'livestream_id' => $livestream_id,
        'status' => 0
    ]);
    $memberCount = LivestreamMember::where(['livestream_id' => $livestream_id,'status' => 0])->count();
    return response()->json([
        'status' => 200,
        'message' => 'You have successfully joined the livestream.',
        'data'=>$memberCount
    ], 200);
    }
    public function leaveLivestream(Request $request)
    {
        // Validate request using Laravel's default validation messages
        $validator = Validator::make($request->all(), [
            'livestream_id' => 'required|exists:livestreams,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 200);
        }

        $user_id = $request->user()->id;
        $livestream_id = $request->livestream_id;
        $livestream = LiveStream::find($livestream_id);
        if($livestream->user_id==$user_id)
        {
            $livestream->status = 'completed';
            $livestream->update();
            return response()->json([
                'status' => 200,
                'message' => 'Livestream ended successfully',
                'data'=>0
            ], 200);
        }
        $member = LivestreamMember::where(['user_id' => $user_id, 'livestream_id' => $livestream_id, 'status' => 0])->first();

        if (empty($member)) {
            return response()->json([
                'status' => 400,
                'message' => 'You are not a member of this livestream.',
            ], 200);
        }


            // If normal member, just remove from livestream
        $member->status=1;
        $member->update();
        $memberCount = LivestreamMember::where([ 'livestream_id' => $livestream_id, 'status' => 0])->count();

        return response()->json([
            'status' => 200,
            'message' => 'You have successfully left the livestream.',
            'data'=>$memberCount
        ], 200);
    }
    public function updateChannel(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'channel_id'=>'required',
        ]);
        if($validator->fails()){
            return response()->json(['status'=>400,'validation_error'=>$validator->errors()], 200);
        }
        $channel_id= $request->channel_id;
        $loggedInUserId = $request->user()->id;
        $channel = Channel::find($channel_id);
        if(empty($channel))
        {
            return response()->json(['status'=>400,'message'=>"Channel not found"], 200);
        }
        if($channel->user_id!=$loggedInUserId)
        {
            return response()->json(['status'=>400,'message'=>"Un Authenticated"], 200);
        }
        $inputData = $request->all();
        foreach ($inputData as $fieldName => $fieldValue) {
            if ($fieldName != '_token' && $fieldName != 'channel_id' && $fieldName != 'logo' && $fieldName!='header' ) {
                $updateData[$fieldName] = $fieldValue;
            }
        }
        $logo = $request->file('logo');
        $header = $request->file('header');
        if ($logo) {
            $uploadlogoPath = storeMedia($logo, 'logo');
            $updateData['logo']= $uploadlogoPath;
        }
        if ($header) {
            $updateData['header']=storeMedia($header, 'header');
        }
        if(count($updateData)>0)
        {
            Channel::where('id',$channel_id)->update($updateData);
        }
        return response()->json(['status'=>200,'message'=>'The channel is updated'], 200);
    }
    public function deleteChannel(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'channel_id' => 'required',
        ]);
        
        if($validator->fails()){
            return response()->json(['status' => 400, 'validation_error' => $validator->errors()], 200);
        }

        $channel_id = $request->channel_id;
        $user = $request->user();
        $channel = Channel::find($channel_id);

        // Check if the channel exists
        if(empty($channel)) {
            return response()->json(['status' => 400, 'message' => 'Channel not found'], 200);
        }
        if($channel->user_id != $user->id) {
            return response()->json(['status' => 400, 'message' => 'Un Authenticated'], 200);
        }
        Livestream::where('channel_id', $channel_id)->delete();
        ChannelSubscriber::where('channel_id',$channel_id)->delete();
        ChannelMedia::where('channel_id',$channel_id)->delete();
        $channel->delete();
        return response()->json(['status' => 200, 'message' => 'Channel is deleted'], 200);
    }
    

}




