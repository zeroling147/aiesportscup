<?php

namespace App\Http\Controllers\Api;


use DateTime;
use Carbon\Carbon;
use App\Models\Game;
use App\Models\Team;
use App\Models\User;
use App\Models\Region;
use App\Models\Matches;
use App\Models\Message;
use App\Models\TeamMember;
use App\Models\Tournament;
use App\Models\TournamentContact;
use App\Models\Transaction;
use App\Models\Notification;
use App\Models\Organization;

use Illuminate\Http\Request;
use App\Models\TournamentUser;
use App\Models\TransactionLog;
use App\Models\TournamentRegion;
use App\Models\CheckInTournament;
use App\Models\OrganizationStaff;
use App\Models\TournamentFollower;
use App\Http\Controllers\Controller;
use App\Models\AnnouncementResponse;
use Illuminate\Support\Facades\View;
use App\Models\TournamentAnnouncement;
use App\Models\TournamentUserRegister;
use Illuminate\Support\Facades\Validator;


class ApiTournamentController extends Controller
{
    public function create(Request $request)
    {

        // if(getvalue('check-tournament')==0)
        // {
        //     return response()->json(['status'=>400,'message'=>'Create tournament is not working'], 200);
        // }
        $user  = $request->user();

        $validator = Validator::make($request->all(), [
            'game_id'=>'required',
            'name'=>'required',
            'org_id'=>'required',
            'region_id'=>'required',
            'registration_participant_limit'=>'nullable|string|max:255',
         ]);


        if($validator->fails()){
             return response()->json(['validation_error'=>$validator->errors()], 200);
        }
        $userpackage  = $user->package;
        $currentMonth = now()->month;
        $currentYear = now()->year;
        $tournament_count = Tournament::whereYear('created_at', $currentYear)
                    ->whereMonth('created_at', $currentMonth)
                    ->where('user_id',$user->id)
                ->count();

        if($tournament_count>$userpackage->tournament_limit)
        {
            return response()->json(['status'=>400,'message'=>'Your tournament limit is exceeded upgrade plan to create more tournament.'], 200);
        }
        $total_reward = $request->first+$request->second;
        $user_balance = getUserWallet(1);
        if($total_reward>$user_balance && $request->is_reward==1)
        {
            return response()->json(['status'=>400,'message'=>'Your balance is not enough to cover the amount you are awarding.'], 200);
        }
        $tournament = new Tournament;
        $org = Organization::find($request->org_id);

        $tournament->dateIni =  date("Y-m-d", strtotime($request->dateIni));
        $tournament->dateFin =  date("Y-m-d", strtotime($request->dateFin));


        if($request->has('start_time') && !empty($request->start_time)) {
            $tournament->start_time =  date("H:i:s", strtotime($request->start_time));

        } else {
            // Handle cases where start time might not be provided or is empty
            $tournament->start_time = null; // or some default value you prefer
        }
        $userTimeZone =$request->timezone??getUserTimezone(); // Example time zone
        $userLocalDateTime = Carbon::createFromFormat('Y-m-d H:i:s', $tournament->dateIni.' '.$tournament->start_time, $userTimeZone);

        // Convert the user's local time to UTC
        $userUtcDateTime = $userLocalDateTime->setTimezone('UTC');

        // Format the UTC time string without offset
        $tournament->start_datetime = $userUtcDateTime->toIso8601ZuluString(); // This will give you the UTC time string in ISO 8601 format without offset
        $tournament->timezone = $userTimeZone;

        $tournament->user_id = $request->user()->id??1;
        $tournament->name = $request->name;
        $tournament->slug = str_replace(' ', '-', $request->name)."-".date("His");
        $tournament->game_id = $request->game_id;
        $tournament->org_id = $request->org_id;
        $tournament->description = $request->description;
        $tournament->rules = $request->rules;
        $tournament->region_id = $request->region_id;
        $tournament->schedule = $request->schedule;

        $tournament->check_in_time = !empty($request->check_in_time)?$request->check_in_time:10;
        $tournament->registration_participant_limit = $request->registration_participant_limit;
        $tournament->format = !empty($request->format)?$request->format : 1;
        $tournament->bracket_format = $request->bracket_format;


        $tournament->seeding_type = $request->seeding_type??1;
        $is_reward = !empty($request->is_reward) && $request->is_reward == 1 ? 1 : 0;


        $tournament->is_reward = $is_reward;
        if($is_reward==1)
        {
            // Handle prizes array from form
            $first_prize = 0;
            $second_prize = 0;
            
            if ($request->has('prizes') && is_array($request->prizes)) {
                // Get first prize (index 1)
                if (isset($request->prizes[1]['amount']) && !empty($request->prizes[1]['amount'])) {
                    $first_prize = is_numeric($request->prizes[1]['amount']) ? (int)$request->prizes[1]['amount'] : 0;
                }
                
                // Get second prize (index 2)
                if (isset($request->prizes[2]['amount']) && !empty($request->prizes[2]['amount'])) {
                    $second_prize = is_numeric($request->prizes[2]['amount']) ? (int)$request->prizes[2]['amount'] : 0;
                }
            } else {
                // Fallback to direct first_prize and second_prize fields
                $first_prize = !empty($request->first_prize) ? (int)$request->first_prize : 0;
                $second_prize = !empty($request->second_prize) ? (int)$request->second_prize : 0;
            }
            
            $tournament->first_prize = $first_prize;
            $tournament->second_prize = $second_prize;
            $tournament->total_reward = $first_prize + $second_prize;
        }
        else
        {
            $tournament->first_prize = 0;
            $tournament->second_prize = 0;
            $tournament->total_reward = 0;
        }

       $banner = $request->file('banner');
        if (!empty($banner)) {
            $tournament->banner= storeMedia($banner, 'banner');
        }
        $tournament->reg_fee = !empty($request->reg_fee) ?$request->reg_fee: 0;
        $tournament->report_winner_only = !empty($request->report_winner_only) ?$request->report_winner_only: 0;
        // $tournament->registration_regions = $request->registration_regions;
        
        // Handle multiple contact options
        if ($request->has('contact_options') && is_array($request->contact_options)) {
            // Use new multiple contact options - set default values for required fields
            $tournament->contact_option = 'discord'; // Default contact option
            $tournament->contact_value = 'default'; // Default contact value
        } else {
            // Fallback to single contact option for backward compatibility
            $tournament->contact_option = $request->contact_option ?? 'discord';
            $tournament->contact_value = $request->contact_value ?? 'default';
        }
        
        $tournament->check_in =1;




        $tournament->status = $request->status ?? 'public';
        // $tournament->publish = !empty($request->publish) ?$request->publish: 0;
        $tournament->registration_regions = $request->registration_regions??0;
        $tournament->save();
        
        // Save multiple contact options if provided
        if ($request->has('contact_options') && is_array($request->contact_options)) {
            foreach ($request->contact_options as $index => $contactOption) {
                if (!empty($contactOption['type']) && !empty($contactOption['value'])) {
                    TournamentContact::create([
                        'tournament_id' => $tournament->id,
                        'contact_option' => $contactOption['type'],
                        'contact_value' => $contactOption['value'],
                        'sort_order' => $index + 1
                    ]);
                }
            }
        }
        
        // Debit from user account
       if($is_reward==1)
       {
            $transaction = New Transaction();
            $transaction->user_id = $user->id;
            $transaction->amount = $tournament->total_reward;
            $transaction->flag ='D';
            $transaction->description ='Tournament Award amount';
            $transaction->save();
            $transaction = New Transaction();
            $transaction->user_id = 1;
            $transaction->amount = $tournament->total_reward;
            $transaction->flag ='C';
            $transaction->description ='Tournament Award amount';
            $transaction->save();
       }
        $tournamentId = $tournament->id;
        $regions = $request->regions;
        if(!empty($regions))
        {
            $selected_regions = explode(',', $regions);
            if($request->registration_regions==1 && count($selected_regions)>0)
            {
                foreach($selected_regions as $region_id)
                {
                TournamentRegion::create(['tournament_id'=>$tournamentId,'region_id'=>$region_id]);
                }
            }
        }
        return response()->json(['status'=>200,'message'=>'Tournament Created Successfully' ,'data'=>$tournament], 200);
    }

    public function joinTournament(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tournament_id'=>'required',
        ]);
        if($validator->fails()){
            return response()->json(['status'=>400,'message'=>$validator->errors()->first()], 200);
        }
        $user = $request->user();
        $tournament_id = $request->tournament_id;
        $tournament = Tournament::find($tournament_id);
        if(empty($tournament))
        {
            return response()->json(['status'=>400,'message'=>'Tournament not exist'], 200);
        }
        if($tournament->user_id==$user->id)
        {
            return response()->json(['status'=>400,'message'=>'Can not join your own tournament '], 200);
        }
        if($tournament->registration_regions==1)
        {
            $tournamentRegionModel = New TournamentRegion();
            $isAbleToJoin = $tournamentRegionModel->isAbleToJoinTournament($tournament_id,$user->region_id);
            if($isAbleToJoin==0)
            {
                return response()->json(['status'=>400,'message'=>'Tournament is not in your region Can Not join'], 200);
            }
        }

        // Check if participant limit is reached (only if limit is numeric)
        if(is_numeric($tournament->registration_participant_limit) && $tournament->registration_participant_limit==$tournament->joined_participent)
        {
            return response()->json(['status'=>400,'message'=>'Tournament User Limit Reached'], 200);
        }
        if($tournament->is_start==1)
        {
            return response()->json(['status'=>400,'message'=>'Tournament is started can not join right now'], 200);
        }
        $tournamentFormat = $tournament->format;
        if($tournamentFormat==2)
        {
            $checkTeam = Team::where(['captain'=>$user->id,'game_id'=>$tournament->game_id])->first();

            if(empty($checkTeam))
            {
                return response()->json(['status'=>400,'message'=>'You need to create a team for the game before you can join the tournament.'], 200);
            }
            $countTeamMember = TeamMember::where(['team_id'=>$checkTeam->id,'status'=>1])->count();
            if($countTeamMember<5)
            {
                return response()->json(['status'=>400,'message'=>'Team would consist minimum 5 players  '], 200);
            }
            if($countTeamMember>7)
            {
                return response()->json(['status'=>400,'message'=>'Team would consist maximum 7 players  '], 200);
            }
        }
        $checktournament = TournamentUser::where(['tournament_id'=>$tournament_id,'user_id'=>$user->id])->first();
        if(!empty($checktournament))
        {
            return response()->json(['status'=>400,'message'=>'You have already joined tournament'], 200);
        }
        $tournamentuser = New TournamentUser();
        $tournamentuser->tournament_id = $tournament_id;
        $tournamentuser->user_id = $user->id;
        $tournamentuser->save();
        $notification = New Notification();
        $notification->from_user_id = $user->id;
        $notification->to_user_id = $tournament->user_id;
        $notification->tournament_id = $tournament_id;
        $notification->text = 'joined your tournament';
        $notification->notification_type = 'join_tournament';
        $notification->save();
        $userprofile = asset($user->profile_image);
        $username = $user->first_name.' '.$user->last_name;
        $ownerdata= User::select(['device_id','notify_join_tournament'])->where('id',$tournament->user_id)->first();
        $tournament->increment('joined_participent');
        if(!empty($ownerdata) && ($ownerdata->notify_join_tournament==1))
        {
            sendPushNotification($ownerdata->device_id,'Tournament Joiner',$username.'joined your tournament');
        }
        return response()->json(['status'=>200,'message'=>'Tournament joined Successfully'], 200);
    }
    public function joinedTournaments(Request $request)
    {
        $user_id = $request->user()->id;
        $userTournament = TournamentUser::where('user_id',$user_id)->pluck('tournament_id')->toArray();
        $tournaments= Tournament::whereIn('id',$userTournament)->get();
        if(!empty($tournaments))
        {
            $regionModel = New Region();
            $orgModel = New Organization();
            $tournament_user= New TournamentUser;
            foreach($tournaments as $tournament)
            {
                $tournament['banner'] = asset($tournament->banner);
                $tournament['is_joined'] = $tournament_user->checkUserjoined($user_id,$tournament->id);
                $tournament['region'] = $regionModel->regionShortInfo($tournament->region_id);
                $tournament['organization'] = $orgModel->orgShortInfo($tournament->org_id);
                $tournament['banner'] = !empty($tournament->banner)?asset($tournament->banner):'';
            }
            return response()->json(['status'=> 200,'message'=>'Fetch Tournaments Successfully','data'=>$tournaments], 200);
        }
    }
    public function getJoinedTournamentByUserId(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id'=>'required'
        ]);
        if($validator->fails()){
            return response()->json(['status'=>400,'message'=>$validator->errors()->first()], 200);
        }
        $user_id = $request->user_id;
        $userTournament = TournamentUser::where('user_id',$user_id)->pluck('tournament_id')->toArray();
        $tournaments= Tournament::whereIn('id',$userTournament)->get();
        if(!empty($tournaments))
        {
            $regionModel = New Region();
            $orgModel = New Organization();
            $tournament_user= New TournamentUser;
            foreach($tournaments as $tournament)
            {
                $tournament['banner'] = asset($tournament->banner);
                $tournament['is_joined'] = $tournament_user->checkUserjoined($user_id,$tournament->id);
                $tournament['region'] = $regionModel->regionShortInfo($tournament->region_id);
                $tournament['organization'] = $orgModel->orgShortInfo($tournament->org_id);
                $tournament['banner'] = !empty($tournament->banner)?asset($tournament->banner):'';
            }
            return response()->json(['status'=> 200,'message'=>'Fetch Tournaments Successfully','data'=>$tournaments], 200);
        }
    }


    public function tournamentParticipants(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tournament_id'=>'required',
        ]);
        if($validator->fails()){
            return response()->json(['validation_error'=>$validator->errors()], 200);
        }
        $tournament_id = $request->tournament_id;
        $offset = (!empty($request->offset))?$request->offset:0;
        $limit = (!empty($request->limit))?$request->limit:6;
        $tournamentUsers=[];
        $userTournament = TournamentUser::select(['user_id','position'])->where('tournament_id',$tournament_id)->get();
        if(count($userTournament)>0)
        {
            $userModel  = New User;
            $loggedInUser = $request->user()->id;
            foreach($userTournament as $singleuser)
            {
                $userdata = $userModel->getUserInfo($singleuser->user_id,$loggedInUser);
                $userdata['position'] = $singleuser->position;
                $tournamentUsers[] = $userdata;

            }
            return response()->json(['status'=> 200,'message'=>'Fetch Tournament participants List Successfully','data'=>$tournamentUsers], 200);
        }
        return response()->json(['status'=> 200,'message'=>'No tournament participants Found','data'=>$tournamentUsers], 200);

    }


    public function deleteTournament(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tournament_id'=>'required',
        ]);
        if($validator->fails()){
            return response()->json(['validation_error'=>$validator->errors()], 200);
        }
        $tournament = Tournament::where('id',$request->tournament_id)->first();
        if(empty($tournament)){
            return  response()->json(['status'=>400,'message'=>'Tournament no found',], 200);
        }
        $loggedInUserId = $request->user()->id;
        if($tournament->user_id!=$loggedInUserId){
            return  response()->json(['status'=>400,'message'=>'Un Authenticated',], 200);
        }
        if($tournament->is_start==1){
            return  response()->json(['status'=>400,'message'=>'Can not delete continue tournament',], 200);
        }
        if($tournament->isreward==1)
        {
            Transaction::create([
                'user_id'=>$tournament->user_id,
                'amount'=>$tournament->total_reward,
                'flag'=>'C',
                'description'=>'reward_back'
            ]);
            Transaction::create([
                'user_id'=>1,
                'amount'=>$tournament->total_reward,
                'flag'=>'D',
                'description'=>'reward_back'

            ]);
        }
        TournamentUser::where('tournament_id',$request->tournament_id)->delete();
        $tournament->delete();
        return  response()->json(['status'=>200,'message'=>'Tournament Deleted Successfully',], 200);
    }
    public function myTournaments(Request $request)
    {
        $user_id = $request->user()->id;
        $offset = (!empty($request->offset))?$request->offset:0;
        $limit = (!empty($request->limit))?$request->limit:6;

        $tournaments = Tournament::where('user_id',$user_id)->orderBy('id','desc')->offset($offset)->limit($limit)->get();

        if(!empty($tournaments))
        {
            $format_name = [
                1=>'Single Elimination',
                2=>'Double Elimination',
                3=>'Round Robin',
                4=>'Swiss',

            ];
            foreach($tournaments as $tournament)
            {
                $regionModel = New Region();
                $orgModel = New Organization();

                $game = Game::find($tournament->game_id);
                $tournament['game_name'] = !empty($game)?$game->game_name:'';
                $tournament['bracket_format'] = $format_name[$tournament->bracket_format];
                $tournament['region'] = $regionModel->regionShortInfo($tournament->region_id);
                $tournament['organization'] = $orgModel->orgShortInfo($tournament->org_id);
                $tournament['banner'] = getMedia($tournament->banner);
                // $tournament['regions'] = $tournamentRegion->getTournamentRegions($tournament->id,$tournament->registration_regions);
            }
            return  response()->json(['status'=>200,'message'=>'My Tournaments fetch Successfully','data'=>$tournaments], 200);
        }
         return  response()->json(['status'=>200,'message'=>'No tournaments found'], 200);

    }
    public function tournamentDetails(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tournament_id'=>'required',
        ]);
        if($validator->fails()){
            return response()->json(['validation_error'=>$validator->errors()], 200);
        }
        $tournament_id = $request->tournament_id;
        $user = $request->user();
        $tournament=Tournament::find($tournament_id);
        if(!empty($tournament)){

            $regionModel = New Region();
            $orgModel = New Organization();
            $tournament_user= New TournamentUser;
            $format_name = [
                1=>'Single Elimination',
                2=>'Double Elimination',
                3=>'Round Robin',
                4=>'Swiss',
                5=>'No Bracket'

            ];
            $game = Game::find($tournament->game_id);
            $tournament['game_name'] = !empty($game)?$game->game_name:'';
            $tournament['bracket_format'] = $format_name[$tournament->bracket_format];
            $tournament['is_joined'] = $tournament_user->checkUserjoined($user->id,$tournament->id);
            $tournament['region'] = $regionModel->regionShortInfo($tournament->region_id);
            $tournament['organization'] = $orgModel->orgShortInfo($tournament->org_id);
            $tournament['banner'] = getMedia($tournament->banner);
            return  response()->json(['status'=>200,'message'=>'Tournament Details fetch Successfully','data'=>$tournament], 200);
        }
        return  response()->json(['status'=>200,'message'=>'Tournament not found'], 200);

    }
    public function updateTournament(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tournament_id'=>'required',
        ]);
        if($validator->fails()){
            return response()->json(['validation_error'=>$validator->errors()], 200);
        }
        $tournament_id = $request->tournament_id;
        $tournament = Tournament::find($tournament_id);
        if(empty($tournament))
        {
            return response()->json(['status'=>'400','message'=>'Tournament not found',], 200 );
        }
        $user = $request->user();

        // Validate participant limit only if it's numeric
        if(is_numeric($request->registration_participant_limit) && $request->registration_participant_limit<$tournament->joined_participent)
        {
            return response()->json([
                'status'=>400,
                'message'=>'Minimum Players should be greater than current joined participants'],
            200);
        }
        $inputData = $request->all();
        $user = $request->user();
        $updateData = [];
        foreach ($inputData as $fieldName => $fieldValue) {
            if($fieldName!='tournament_id' && $fieldName!='banner' && $fieldName!='_token' && $fieldName!='dateIni'  && $fieldName!='start_time'  )
            {
                $updateData[$fieldName] = $fieldValue;
            }
        }
        $banner = $request->file('banner');
       if ($banner) {
            $tournament_banner= storeMedia($banner, 'banner');
            $updateData['banner']= $tournament_banner ;
        }
        if(!empty($request->dateIni))
        {
            $userTimeZone = !empty($tournament->timezone)?$tournament->timezone:getUserTimezone();

            if(!empty($request->start_time))
            {
                $updateData['start_time'] =$request->start_time;
                $start_time = $request->start_time;
            }
            else
            {
                $start_time = $tournament->start_time;
            }
            $tournamentdateIni =  date("Y-m-d", strtotime($request->dateIni));

            $userLocalDateTime = Carbon::createFromFormat('Y-m-d H:i:s', $tournamentdateIni.' '.$tournament->start_time, $userTimeZone);

        // Convert the user's local time to UTC
            $userUtcDateTime = $userLocalDateTime->setTimezone('UTC');

        // Format the UTC time string without offset
            $updateData['dateIni'] =  $tournamentdateIni;// This will give you the UTC time string in ISO 8601 format without offset

            $updateData['start_datetime'] = $userUtcDateTime->toIso8601ZuluString(); // This will give you the UTC time string in ISO 8601 format without offset

        }
        Tournament::where('id',$tournament_id)->update($updateData);
        return response()->json(['status'=>200,'message'=>'Profile Updated Successfully','data'=>$updateData], 200);
    }
	public function addParticipant(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tournament_id'=>'required',
            'user_id'=>'required',
        ]);
        if($validator->fails()){
            return response()->json(['validation_error'=>$validator->errors()], 200);
        }
        $tournament_id = $request->tournament_id;
        $admin_id = $request->user()->id;
        $user_id = $request->user_id;
        $tournament = Tournament::find($tournament_id);
        if($tournament->user_id==$admin_id)
        $checkOldData = TournamentUser::where(['user_id'=>$user_id,'tournament_id'=>$tournament_id])->first();

        if(!empty($checkOldData))
        {

            return response()->json(['status'=>200,'message'=>'You already joined the tournament '], 200 );
        }
        TournamentUser::create(['user_id'=>$user_id,'tournament_id'=>$tournament_id]);
        return response()->json(['status'=>200,'message'=>'Tournament Joined  Successfully'], 200 );
    }
    public function getTournaments(Request $request)
    {
        $offset = $request->offset??0;
        $user = $request->user();
        $limit = $request->limit??6;
        $tournaments = Tournament::where(['tournament_status'=>'incomplete'])->where('user_id','!=',$user->id)->offset($offset)->limit($limit)->latest()->get();

        if(count($tournaments)==0)
        {
            return response()->json(['status'=>'200','message'=>'TOurnament not found  '], 200 );
        }
        $regionModel = New Region();
        $orgModel = New Organization();
        $tournament_user= New TournamentUser;
        $format_name = [
            1=>'Single Elimination',
            2=>'Double Elimination',
            3=>'Round Robin',
            4=>'Swiss',
            5=>'No Bracket'
        ];
        foreach($tournaments as $tournament)
        {
            $game = Game::find($tournament->game_id);
            $tournament['game_name'] = !empty($game)?$game->game_name:'';
            $tournament['bracket_format'] = $format_name[$tournament->bracket_format]??'None';
            $tournament['is_joined'] = $tournament_user->checkUserjoined($user->id,$tournament->id);
            $tournament['region'] = $regionModel->regionShortInfo($tournament->region_id);
            $tournament['organization'] = $orgModel->orgShortInfo($tournament->org_id);
            $tournament['banner'] = getMedia($tournament->banner);

        }
        return response()->json(['status'=>'200','message'=>'Tournament Fetch Successfully','data'=>$tournaments], 200 );
	}
    public function getGamesTournamentList(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'game_id'=>'required',

        ]);
        if($validator->fails()){
            return response()->json(['validation_error'=>$validator->errors()], 200);
        }
        $offset = (!empty($request->offset))?$request->offset:0;
        $user = $request->user();
        $game_id = $request->game_id;
        $limit = (!empty($request->limit))?$request->limit:6;
        $touranments = Tournament::where('game_id',$game_id)->offset($offset)->limit($limit)->latest()->get();
        if(empty($tournaments) && count($touranments)==0)
        {
            return response()->json(['status'=>200,'message'=>'Tournament not found','data'=>$touranments], 200 );
        }
        $regionModel = New Region();
        $orgModel = New Organization();
        $tournament_user= New TournamentUser;
        $format_name = [
            1=>'Single Elimination',
            2=>'Double Elimination',
            3=>'Round Robin',
            4=>'Swiss',
            5=>'No Bracket'

        ];
        foreach($touranments as $tournament)
        {
            $game = Game::find($tournament->game_id);
            $tournament['game_name'] = !empty($game)?$game->game_name:'';
            $tournament['bracket_format'] = $format_name[$tournament->bracket_format];
            $tournament['is_joined'] = $tournament_user->checkUserjoined($user->id,$tournament->id);
            $tournament['region'] = $regionModel->regionShortInfo($tournament->region_id);
            $tournament['organization'] = $orgModel->orgShortInfo($tournament->org_id);
            $tournament['banner'] = getMedia($tournament->banner);

        }
        return response()->json(['status'=>200,'message'=>'Tournament Fetch Successfully','data'=>$touranments], 200 );
	}



    public function changePlayerLevel(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tournament_id'=>'required',
            'user_id'=>'required',
            'level'=>'required'
        ]);
        if($validator->fails()){
            return response()->json(['validation_error'=>$validator->errors()], 200);
        }
        $user = $request->user();
        $user_id = $request->user_id;
        $tournament_id = $request->tournament_id;
        $tournament = Tournament::find($tournament_id);

        if(empty($tournament))
        {
        return response()->json(['status'=>400,'message'=>'Tournament not found '], 200);

        }
        if($user->id!=$tournament->user_id)
        {
            return response()->json(['status'=>400,'message'=>'Un Authenticated'], 200);
        }
        $tournament_user = TournamentUser::where(['user_id'=>$user_id,'tournament_id'=>$tournament_id])->first();
        if(empty($tournament_user))
        {
            return response()->json(['status'=>400,'message'=>'User is not in this tournament '], 200);
        }
        $level = $request->level;
        $tournament_user->user_level = $level;
        $tournament_user->update();
        return response()->json(['status'=>200,'message'=>'Level updated successfully '], 200);
    }
    public function tournamentHistory(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id'=>'required',
        ]);
        if($validator->fails()){
            return response()->json(['validation_error'=>$validator->errors()], 200);
        }
        $tournamentModel = New Tournament;
        $user_id = $request->user_id;
        $tournamentHistory = $tournamentModel->getTournamentHistory($user_id);
        return response()->json(['status'=>200,'message'=>'Tournament History fetch successfully','data'=>$tournamentHistory], 200);
    }
    public function deleteParticipant(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tournament_id'=>'required',
        ]);
        if($validator->fails()){
            return response()->json(['validation_error'=>$validator->errors()], 200);
        }
        $tournament_id = $request->tournament_id;

        $tournament = Tournament::find($tournament_id);
        if(empty( $tournament)) {
            return response()->json(['status'=> 400,'message'=> 'Tournament not found'],200);
        }
        // $org_staff = OrganizationStaff::where('org_id',$tournament->org_id)->pluck('user_id')->toArray();
        $loggedInUser = $request->user();

        // if(!in_array($loggedInUser->id, $org_staff) && $loggedInUser->id!=$tournament->user_id) {
        //     return response()->json(['status'=> 400,'message'=> 'Un Authenticated'],200);
        // }
        if($tournament->is_start==1) {
            return response()->json(['status'=> 400,'message'=> 'Tournament is started can not delete participent'],200);
        }
        if($tournament->format==1) {
            $user_id = $request->user_id;
            if(empty($user_id)) {
                return response()->json(['status'=> 400,'message'=> 'Please select user to delete'],200);
            }
            $tournamentuser = TournamentUser::where(['user_id'=>$user_id,'tournament_id'=>$tournament_id])->first();
            if(empty($tournamentuser)) {
                return response()->json(['status'=> 400,'message'=> 'Participent not found in tournament '],200);
            }
            $tournamentuser->delete();
            $tournament->decrement('joined_participent');
            return response()->json(['status'=> 200,'message'=> 'Participent deleted successfully'],200);
        }
        else{
            $team_id = $request->team_id;
            if(empty($team_id)) {
                return response()->json(['status'=> 400,'message'=> 'Please select team to delete'],200);
            }
            $team = Team::find($team_id);
            if(empty($team)) {
                return response()->json(['status'=> 400,'message'=> 'Team not found'],200);
            }
            $tournamentuser = TournamentUser::where(['user_id'=>$team->captain,'tournament_id'=>$tournament_id])->first();
            if(empty($tournamentuser)) {
                return response()->json(['status'=> 400,'message'=> 'Participent not found in tournament '],200);
            }
            $tournamentuser->delete();
            $tournament->decrement('joined_participent');
            return response()->json(['status'=> 200,'message'=> 'Participent deleted successfully'],200);
        }
    }
    public function changePosition(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tournament_id'=>'required',
            'position' => 'required|integer|between:0,3',
        ]);
        if($validator->fails()){
            return response()->json(['validation_error'=>$validator->errors()], 200);
        }
        $tournament_id = $request->tournament_id;

        $tournament = Tournament::find($tournament_id);
        if(empty( $tournament)) {
            return response()->json(['status'=> 400,'message'=> 'Tournament not found'],200);
        }
        if( $tournament->tournament_status=='complete') {
            return response()->json(['status'=> 400,'message'=> 'Tournament is completed can not change the position '],200);
        }
        // $org_staff = OrganizationStaff::where('org_id',$tournament->org_id)->pluck('user_id')->toArray();
        $loggedInUser = $request->user();

        // if(!in_array($loggedInUser->id, $org_staff) && $loggedInUser->id!=$tournament->user_id) {
        //     return response()->json(['status'=> 400,'message'=> 'Un Authenticated'],200);
        // }
        if($tournament->is_start==0) {
            return response()->json(['status'=> 400,'message'=> 'Tournament is not started yet'],200);
        }
        if($tournament->bracket_format!=5) {
            return response()->json(['status'=> 400,'message'=> 'Can not change the position of user in other tournament'],200);
        }
        $position = $request->position;
        $positionArray = [
            1=>'First',
            2=>'Second',

        ];
        $checkalreadyposition = TournamentUser::where(['tournament_id'=>$tournament_id,'position'=>$position])->first();
        if(!empty($checkalreadyposition) && $position!=0)
        {
            return response()->json(['status'=> 400,'message'=> $positionArray[$position]. ' is already selected Please select other position'],200);

        }
        $user_id = $request->user_id;
        if(empty($user_id)) {
            return response()->json(['status'=> 400,'message'=> 'user_id is required'],200);
        }
        $tournamentuser = TournamentUser::where(['user_id'=>$user_id,'tournament_id'=>$tournament_id])->first();
        if(empty($tournamentuser)) {
            return response()->json(['status'=> 400,'message'=> 'Participent not found in tournament '],200);
        }
        $tournamentuser->position= $position;
        $tournamentuser->update();
        return response()->json(['status'=> 200,'message'=> 'Position changed successfully'],200);

    }
    public function getTournamentByOrg(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'org_id'=>'required',
        ]);
        if($validator->fails()){
            return response()->json(['status'=>400,'validation_error'=>$validator->errors()], 200);
        }
        $org_id = $request->org_id;
        $org = Organization::find($org_id);
        if(empty($org)){
            return response()->json(['status'=>400,'message'=>'Organization not found  '], 200 );

        }
        $offset = $request->offset??0;
        $user = $request->user();
        $limit = $request->limit??6;
        $tournaments = Tournament::where(['tournament_status'=>'incomplete','org_id'=>$org_id])->offset($offset)->limit($limit)->latest()->get();

        if(count($tournaments)==0)
        {
            return response()->json(['status'=>200,'message'=>'Tournament not found'], 200 );

        }
        $regionModel = New Region();
        $orgModel = New Organization();
        $tournament_user= New TournamentUser;
        $format_name = [
            1=>'Single Elimination',
            2=>'Double Elimination',
            3=>'Round Robin',
            4=>'Swiss',
            5=>'No Bracket'
        ];
        foreach($tournaments as $tournament)
        {
            $game = Game::find($tournament->game_id);
            $tournament['game_name'] = !empty($game)?$game->game_name:'';
            $tournament['bracket_format'] = $format_name[$tournament->bracket_format]??'None';
            $tournament['is_joined'] = $tournament_user->checkUserjoined($user->id,$tournament->id);
            $tournament['region'] = $regionModel->regionShortInfo($tournament->region_id);
            $tournament['organization'] = $orgModel->orgShortInfo($tournament->org_id);
            $tournament['banner'] = getMedia($tournament->banner);

        }
        return response()->json(['status'=>'200','message'=>'Tournament Fetch Successfully','data'=>$tournaments], 200 );
    }
    public function sendMessage(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tournament_id'=>'required',
            'match_id'=>'required',
            'to_id'=>'required_if:type,1',
        ]);
        if($validator->fails()){
            return response()->json(['validation_error'=>$validator->errors()], 200);
        }
        $media = $request->file('media');
        $message = $request->message;
        if(empty($media) && empty($message))
        {
            return response()->json([
                'status'=>200,
                'message'=>'Message Or Media is requert can not be empty'], 200);

        }
        $tournament_id = $request->tournament_id;
        $match_id = $request->match_id;
        $tournament = Tournament::find($tournament_id);
        if(empty($tournament))
        {
            return response()->json([
                'status'=>400,
                'message'=>'Tournament Not found'],
            200);
        }
        $user = $request->user();
        $match = Matches::find($match_id);
        if(empty($match))
        {
            return response()->json([
                'status'=>400,
                'message'=>'Match not found'],
            200);
        }
        if($tournament_id!=$match->tournament_id)
        {
            return response()->json([
                'status'=>400,
                'message'=>'Match not found in this tournament '],
            200);
        }

        if($match->competitor_1!=$user->id && $match->competitor_2!=$user->id && $match->tournament_owner_id!=$user->id)
        {
            $org= Tournament::select('org_id')->where('id',$tournament_id)->first();

        }

        $messageModel =  New Message;

        $messageModel->from_id = $user->id;
        $messageModel->tournament_id = $request->tournament_id;
        $media_type = $request->media_type;
        $media = $request->file('media');
        if (!empty($media)) {
            if(empty($media_type))
            {
                return response()->json([
                    'status'=>200,
                    'message'=>'Media type is required'],
                200);
            }
            $messageModel->media= storeMedia($media, 'chat');
            $messageModel->media_type = $request->media_type;
        }
        $messageModel->type = $request->type;
        if($request->type==1)
        {
            $messageModel->to_id = $request->to_id;
        }
        $messageModel->message = $request->message;
        $messageModel->match_id = $request->match_id;
        $messageModel->save();
        $message = Message::find($messageModel->id);
        $message['created_time'] = timeToHumanReadable($message->created_at);
        $message['media']= !empty($message->media)? asset($message->media):'';
        $message['my_message'] = ($user->id==$message->from_id)?'1':'0';
        $userModel = New User;
        $message['user'] = $userModel->getUserInfo($message->from_id,$user->id);
        return response()->json([
            'status'=>200,
            'message'=>'Message sent successfully',
            'data'=>$message],
        200);
    }
    public function fetchMessage(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tournament_id'=>'required',
            'match_id'=>'required'
        ]);
        if($validator->fails()){
            return response()->json(['validation_error'=>$validator->errors()], 200);
        }
        $tournament_id = $request->tournament_id;
        $match_id = $request->match_id;

        $offset = $request->offset??0;
        $limit = $request->limit??6;
        $user = $request->user();
        $messages = Message::where(['tournament_id'=>$tournament_id,'match_id'=>$match_id])->limit($limit)->offset($offset)->orderBy('id','desc')->get();
        $userModel = New User;

        if(!empty($messages) && count($messages)>0)
        {
            foreach($messages as $message)
            {
                $message['media_type'] = timeToHumanReadable($message->created_at);
                $message['media']= !empty($message->media)? asset($message->media):'';
                $message['my_message'] = ($user->id==$message->from_id)?'1':'0';
                $message['user'] = $userModel->getUserInfo($message->from_id,$user->id);
                $message['created_at'] = formatUserSpecificTime($message->created_at);
            }
            return response()->json([
                'status'=>200,
                'message'=>'Tournament Messages fetch successfully',
                'data'=>$messages
            ],
            200);

        }
        return response()->json([
            'status'=>400,
            'message'=>'Tournament Messages not found',
            'data'=>$messages
            ],
        200);
    }
    public function tournamentsByGameId(Request $request)
    {

    }


}
