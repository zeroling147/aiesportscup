<?php

namespace App\Http\Controllers\Api;

use DateTime;
use DateTimeZone;
use Carbon\Carbon;
use App\Models\Team;
use App\Models\User;
use App\Models\Matches;
use App\Models\Tournament;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Models\MatchscoreLog;
use App\Models\TournamentUser;
use App\Models\Transaction;
use App\Models\OrganizationStaff;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;


class ApiMatchController extends Controller
{
    public function startTournament(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tournament_id'=>'required',
        ]);
        if($validator->fails()){
            return response()->json(['validation_error'=>$validator->errors()], 200);
        }

        $tournament_id = $request->tournament_id;
        $tournament = Tournament::find($tournament_id);
        $loggedInuser = $request->user();
        $oldmatches = Matches::where('tournament_id',$tournament_id)->get();
        if(empty($tournament))
        {
            return response()->json(['status'=>400,'message'=>'Tournament Not found'], 200);
        }
        if(!empty($oldmatches) && count($oldmatches)>0 && $tournament->is_start==1)
        {
            return response()->json(['status'=>400,'message'=>'Tournament is already started'], 200);
        }
        $tournament_type = $tournament->bracket_format;
        $matches = Matches::where(['tournament_id'=>$tournament_id,'round'=>1])->count();
        $tournament_users = TournamentUser::where('tournament_id', $tournament_id)
        ->orderBy('user_level', 'asc')
        ->pluck('user_id')
        ->toArray();
        if($tournament->seeding_type==1)
        {
            shuffle($tournament_users);
        }elseif($tournament->seeding_type==2)
        {
            $tournament_users = $this->sortArray($tournament_users);
        }
        if(count($tournament_users)<2)
        {
            return response()->json(['status'=>400,'message'=>'Minimum 2 player required to start the tournament '], 200);

        }
        if($tournament_type==1)
        {
            $total = count($tournament_users);
            $totalNumber = pow(2, ceil(log($total, 2)));
            $half= $totalNumber/2;
            $secondhalf= count($tournament_users)-$half;
            $index = $secondhalf*2+1;
            $needIndex = $totalNumber-count($tournament_users);
            $new_value = 0;
            for ($i=0; $i < $needIndex; $i++) {
                array_splice($tournament_users, $index, 0, $new_value);
                $index=$index+2;
            }
            $devices = [];
            $totalmatch = count($tournament_users)-1;
            $rounds = log(count($tournament_users),2);

            $userzone = new DateTimeZone(getUserTimezone());
            $userzonetime = new DateTime('now', $userzone);
            $userzonetime->modify('+'.$tournament->check_in_time.'minutes');
            $utcTime = $userzonetime->setTimezone(new DateTimeZone('UTC'));
            $endcheckinTime = $utcTime->format('Y-m-d H:i:s');
            $userprofile = '';
            for($r =1;$r<=$rounds;$r++)
            {

                $j = 0;
                if($r==1)
                {$totalmatch=count($tournament_users)/2;}
                for ($i=1; $i <= $totalmatch ; $i++) {
                    $match = New Matches;
                    $match->tournament_id = $tournament_id;
                    $match->tournament_owner_id = $tournament->user_id;
                    $match->round = $r;
                    $match->join_status = ($r==1)?1:0;
                    $match->competitor_1 = ($r==1)?$tournament_users[$j]:0;
                    $match->competitor_2 = ($r==1)?$tournament_users[++$j]:0;
                    $match->end_checkin_time = ($r==1)?$endcheckinTime :null;
                    if($match->competitor_1==null && $match->competitor_2==null && $r==1 )
                    {
                        $match->match_status=1;
                    }
                    $match->save();
                    $userprofile = getMedia($loggedInuser->profile_image)??'';
                    $username = $loggedInuser->first_name.' '.$loggedInuser->last_name;
                    if($match->competitor_1!=null &&  $match->competitor_1!=0 &&  !empty($match->competitor_1))
                    {
                        $this->createMatchNotification($match->id,$tournament_id,$tournament->user_id,$match->competitor_1);
                        $signal_device_id = User::select('device_id')->where('id',$match->competitor_1)->first();
                        if(!empty($signal_device_id))
                        {
                            $devices[] = $signal_device_id->device_id;
                        }
                    }
                    if($match->competitor_2!=null &&  $match->competitor_2!=0 &&  !empty($match->competitor_2))
                    {
                        $this->createMatchNotification($match->id,$tournament_id,$tournament->user_id,$match->competitor_2);
                        $signal_device_id = User::select('device_id')->where('id',$match->competitor_1)->first();
                        if(!empty($signal_device_id))
                        {
                            $devices[] = $signal_device_id->device_id;
                        }
                    }
                    $j++;
                }
                $totalmatch = $i/2;
            }
            if($total>0)
            {
                sendPushNotification($devices, 'Match Checkin','Tournament Matches are created Please check-in in your match');
            }

            Tournament::where('id',$tournament_id)->update(['is_start'=>1]);
            $matches = DB::table('matches')
                ->select('matches.*', 'u1.username as competitor_1_name', 'u2.username as competitor_2_name')
                ->where(['tournament_id'=>$tournament_id,'round'=>1])
                ->leftJoin('users as u1', 'matches.competitor_1', '=', 'u1.id')
                ->leftJoin('users as u2', 'matches.competitor_2', '=', 'u2.id')
                ->get();
            return response()->json(['status'=>200,'message'=>"Tournament Match are created",'data'=>$matches], 200);

        }
        if($tournament_type==2)
        {
            $total = count($tournament_users);
            $totalNumber = pow(2, ceil(log($total, 2)));
            $half= $totalNumber/2;
            $secondhalf= count($tournament_users)-$half;
            $index = $secondhalf*2+1;
            $needIndex = $totalNumber-count($tournament_users);
            if($needIndex>0)
            {
                $new_value = $this->creatByeUser($needIndex,$tournament);
                for ($i=0; $i < $needIndex; $i++) {
                    array_splice($tournament_users, $index, 0, $new_value[$i]);
                    $index=$index+2;
                }

            }


            // print_r($tournament_users);
            // die;
            $devices = [];




            $userzone = new DateTimeZone(getUserTimezone());

            // Get the current time in Asia/Karachi timezone
            $userzonetime = new DateTime('now', $userzone);

            // Add 10 minutes to the current time in Asia/Karachi timezone
            $userzonetime->modify('+'.$tournament->check_in_time.'minutes');

            // Convert the time to UTC timezone
            $utcTime = $userzonetime->setTimezone(new DateTimeZone('UTC'));
            $endcheckinTime = $utcTime->format('Y-m-d H:i:s');


            $matches = count($tournament_users)/2 ;

            // $loosermatch = count($tournament_users)/4 ;
            // $numRounds = log(count($tournament_users), 2) + 1;

            $j=0;
            $userprofile = getMedia($loggedInuser->profile_image);
            $username = $loggedInuser->first_name.' '.$loggedInuser->last_name;
            for($m=0;$m<$matches;$m++){
                $match = New Matches;
                $match->tournament_id = $tournament_id;
                $match->tournament_owner_id = $tournament->user_id;
                $match->round = 1;
                $match->match_type = 1;
                $match->end_checkin_time =$endcheckinTime;
                $match->competitor_1 = $tournament_users[$j];
                $match->competitor_2 = $tournament_users[++$j];
                $match->save();
                // Send notification to users
                
                if($match->competitor_1!=null &&  $match->competitor_1!=0 &&  !empty($match->competitor_1))
                {
                    $this->createMatchNotification($match->id,$tournament_id,$tournament->user_id,$match->competitor_1);
                    $signal_device_id = User::select('device_id')->where('id',$match->competitor_1)->first();
                    if(!empty($signal_device_id))
                    {
                        $devices[] = $signal_device_id->device_id;
                    }
                }
                if($match->competitor_2!=null &&  $match->competitor_2!=0 &&  !empty($match->competitor_2))
                {
                    $this->createMatchNotification($match->id,$tournament_id,$tournament->user_id,$match->competitor_2);
                    $signal_device_id = User::select('device_id')->where('id',$match->competitor_1)->first();
                    if(!empty($signal_device_id))
                    {
                        $devices[] = $signal_device_id->device_id;
                    }
                }
                $j++;
            }
            sendPushNotification($devices,'Tournament Match check in ','Tournament Matches are created Please check-in in your match');
            Tournament::where('id',$tournament_id)->update(['is_start'=>1]);
            return response()->json(['status'=>200,'message'=>"Tournament is started ",'data'=>[]], 200);


        }
        if($tournament_type==3)
        {
            $groupsize = $request->groupsize;
            if(empty($groupsize))
            {
               return response()->json(['message'=>"This is round robin match enter the value of the group "], 200);
            }
            $this->createRoundRobinMatch($tournament,$groupsize);
            return response()->json(['message'=>"Tournament Matches are created "], 200);

        }
        if($tournament_type==4)
        {
            if(count($tournament_users)%2==1)
            {
                $tournament_users[] = 0;
            }
            $tournament->update();
            $this->createSwissMatch($tournament,$tournament_users);
            Tournament::where('id',$tournament_id)->update(['is_start'=>1]);
            return response()->json(['status'=>200,'message'=>"Matchs of the swiss tournament are created "], 200);
        }
        if($tournament_type==5)
        {
            Tournament::where('id',$tournament_id)->update(['is_start'=>1]);
            return response()->json(['status'=>200,'message'=>"Tournament is started ",'data'=>[]], 200);
        }

    }
    public function createMatchNotification($match_id,$tournament_id,$from_user_id,$to_user_id)
    {
        $notification = New Notification();
        $notification->from_user_id = $from_user_id;
        $notification->to_user_id = $to_user_id;
        $notification->tournament_id = $tournament_id;
        $notification->match_id = $match_id;
        $notification->text = 'Tournament Matches are created Please check-in in your match  ';
        $notification->notification_type = 'checkin_match';
        $notification->save();

    }
    public function sortArray($arr)
    {
        $lastElement = 0;
        $length = count($arr);
        if ($length % 2 !== 0) {
            $lastElement = array_pop($arr);

        }

            // Split the array into two equal parts
        $mid = $length / 2;
        $firstPart = array_slice($arr, 0, $mid);
        $secondPart = array_slice($arr, $mid);

        // Helper function to interleave a part
        function interleavePart($part) {
            $interleaved = [];
            $partLength = count($part);

            for ($i = 0; $i < $partLength / 2; $i++) {
                $interleaved[] = $part[$i];                    // first
                $interleaved[] = $part[$partLength - 1 - $i];  // last
            }

            return $interleaved;
        }

            // Interleave each part separately
        $interleavedFirstPart = interleavePart($firstPart);
        $interleavedSecondPart = interleavePart($secondPart);

        // Merge the interleaved parts
        $newarray =  array_merge($interleavedFirstPart, $interleavedSecondPart);
        if ($lastElement !== null && $lastElement!=0) {
            $newarray[] = $lastElement;
        }
        return $newarray;

    }
    public function creatByeUser($needIndex,$tournament){
        $users = [];
        $users = User::where('is_dummy', 1)
             ->limit($needIndex)
             ->pluck('id')
             ->toArray();

        if(count($users)==$needIndex)
        {
            foreach($users as $user)
            {
                TournamentUser::create(['user_id'=>$user,'tournament_id'=>$tournament->id,'status'=>1]);
                if($tournament->format==2)
                {
                    Team::create(['name'=>'Bye','game_id'=>$tournament->game_id,'captain'=>$user]);
                }
            }

        }
        $remaining = $needIndex-count($users);
        for($i=0;$i<$remaining;$i++)
        {
            $domain = ['@gmail','@hotmail','@yahoo'];
            $user = User::create([
                'username'=>'Bye',
                'name'=>'Bye',
                'email'=>'Bye'.rand(0,10000).$domain[rand(0,2)].'.com',
                'password'=>Hash::make('12345678'),
                'user_type'=>0,
                'is_dummy'=>1
            ]);
            TournamentUser::create(['user_id'=>$user->id,'tournament_id'=>$tournament->id,'status'=>1]);
            if($tournament->format==2)
            {
                Team::create(['name'=>'Bye','game_id'=>$tournament->game_id,'captain'=>$user->id]);
            }
            $users[] = $user->id;
        }
        return $users;
    }
    public function xxgenerateTournamentBracket(Request $request)
    {
        $request->validate([
            'tournament_id' => 'required',
        ]);

        $tournamentId = $request->input('tournament_id');

        // Retrieve tournament participants
        $participants = DB::table('tournament_users')
            ->where('tournament_id', $tournamentId)
            ->pluck('user_id')
            ->shuffle() // Optionally shuffle for seeding
            ->toArray();

        $numParticipants = count($participants);

        // Calculate the number of rounds needed
        $numRounds = ceil(log($numParticipants, 2));

        // Initialize array to store matches
        $matches = [];

        // Generate matches for each round
        for ($round = 1; $round <= $numRounds; $round++) {
            $matches[$round] = [];

            // Generate matches for this round
            for ($i = 0; $i < $numParticipants; $i += 2) {
                $match = [
                    'tournament_id' => $tournamentId,
                    'round' => $round,
                    'competitor_1' => $participants[$i],
                    'competitor_2' => isset($participants[$i + 1]) ? $participants[$i + 1] : null,
                    // You can set other default values here
                ];

                // Save the match to the array
                $matches[$round][] = $match;
            }

            // Update participants for the next round
            $participants = array_map(function ($match) {
                return $match['winnerId'] ?? null;
            }, $matches[$round]);
        }
        echo '<pre>';print_r($matches  );echo '</pre>';
        die();

        // Insert matches into the database
        foreach ($matches as $roundMatches) {
            DB::table('matches')->insert($roundMatches);
        }

        return response()->json(['message' => 'Single elimination bracket generated successfully', 'data' => $matches]);
    }
    public function createSwissMatch($tournament,$tournament_users)
    {
        $totalmatch = count($tournament_users)/2;
        $j=0;
        for ($i=1; $i <= $totalmatch ; $i++) {
            $match = New Matches;
            $match->tournament_id = $tournament->id;
            $match->tournament_owner_id = $tournament->user_id;
            $match->round = 1;
            $match->competitor_1 = $tournament_users[$j];
            $match->competitor_2 = $tournament_users[++$j];
            $match->save();
            $j++;
        }

    }
    public function updateScore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'match_id'=>'required',
            'competitor1_score'=>'required',
            'competitor2_score'=>'required',
        ]);
        if($validator->fails()){
            return response()->json(['validation_error'=>$validator->errors()], 200);
        }
        $match_id  = $request->match_id;
        $match = Matches::find($match_id);
        $user = $request->user();

        if(empty($match))
        {
            return response()->json(['status'=>400,'message'=>"Match Not found"], 200);
        }

        if(($match->match_status==1 ))
        {
            return response()->json(['status'=>400,'message'=>"Match is Completed can not update again and again "], 200);
        }
        $org= Tournament::select(['org_id',])->where('id',$match->tournament_id)->first();
        if($match->competitor_1!=$user->id && $match->competitor_2!=$user->id && $match->tournament_owner_id!=$user->id)
        {

            return response()->json([
                'status'=>400,
                'message'=>'You are not player and not tournament owoner '],
            200);
        }
        if(($user->id==$match->competitor_1 && $match->c1_check_in==0) && (($match->tournament_owner_id!=$user->id ) ) )
        {
            return response()->json(['status'=>400,'message'=>"You can not update score due to not checked In in Match on time1 "], 200);
        }
        if($user->id==$match->competitor_2 && $match->c2_check_in==0 && ($match->tournament_owner_id!=$user->id ) )
        {
            return response()->json(['status'=>400,'message'=>"You can not update score due to not checked In in Match on time2"], 200);
        }
        $c1_score = $request->competitor1_score;
        $c2_score = $request->competitor2_score;
        if($c1_score==$c2_score)
        {
            return response()->json(['status'=>400,'message'=>"Please Enter diffent scores "], 200);

        }
        if($match->score_updated_by==0 && ( $user->id == $match->competitor_1 || $user->id == $match->competitor_2) )
        {
            $matchscore_log = New MatchscoreLog;
            $matchscore_log->match_id = $request->match_id;
            $matchscore_log->c1_score = $c1_score;
            $matchscore_log->c2_score = $c2_score;
            $matchscore_log->score_updated_by = $user->id;
            $matchscore_log->save();
            $match->score_updated_by = $user->id;
            $match->update();
        }
        elseif($match->score_updated_by!=0 && ( $user->id == $match->competitor_1 || $user->id == $match->competitor_2) )
        {
            if($match->score_updated_by==$user->id)
            {
                return response()->json([
                    'status'=>400,
                    'message'=>'Can not update score again .'],
                200);
            }

            $matchscore =MatchscoreLog::where('match_id',$match_id)->first();
            if(!empty($matchscore))
            {
                if($matchscore->c1_score!=$c1_score || $matchscore->c2_score!=$c2_score)
                {
                    return response()->json([
                        'status'=>400,
                        'message'=>'Your score are not match with your opponent updated score Please contact your tournament adminstrator for match result  '],
                    200);
                }
                else
                {
                    $match->score_updated_by=$user->id;
                    $match->match_status=($match->competitor_2!=$user->id &&  $match->competitor_1!=$user->id)?1:0;
                    $match->c1_score= $c1_score;
                    $match->c2_score= $c2_score;
                    $match->winnerId = ($c1_score>$c2_score)?$match->competitor_1:$match->competitor_2;
                    $match->looserId = ($c1_score>$c2_score)?$match->competitor_2:$match->competitor_1;
                    if($org->bracket_format==4){
                        $match->c1_points = ($c1_score>$c2_score)?1:0.5;
                        $match->c2_points = ($c1_score>$c2_score)?0.5:1;
                    }
                    $match->match_status= 1;
                    $match->update();
                }
            }
        }
        else{
            $match->score_updated_by=$user->id;
            $match->match_status=($match->competitor_2!=$user->id &&  $match->competitor_1!=$user->id)?1:0;
            $match->c1_score= $c1_score;
            $match->c2_score= $c2_score;
            $match->winnerId = ($c1_score>$c2_score)?$match->competitor_1:$match->competitor_2;
            $match->looserId = ($c1_score>$c2_score)?$match->competitor_2:$match->competitor_1;
            if($org->bracket_format==4){
                $match->c1_points = ($c1_score>$c2_score)?1:0.5;
                $match->c2_points = ($c1_score>$c2_score)?0.5:1;
            }
            $match->match_status= 1;
            $match->update();
        }
        if($match->match_status==1)
        {
            Matches::where(['competitor_1'=>0,'competitor_2'=>0,'tournament_id'=>$match->tournament_id,'round'=>$match->round])->update(['match_status'=>1]);
            $tournament = Tournament::select(['bracket_format','check_in_time','is_reward','first_prize','second_prize','round'])->where('id',$match->tournament_id)->first();

            if($tournament->bracket_format==1)
            {
                $nextRound = $match->round+1;
                $upcomingmatches = Matches::where(['tournament_id'=>$match->tournament_id,'join_status'=>0,'round'=>$nextRound])->get();

                if(count($upcomingmatches)==0)
                {
                    $tournament  = Tournament::find($match->tournament_id);
                    if(!empty($tournament) && $tournament->is_reward==1)
                    {
                        // Giving amount to user
                        $transaction = New Transaction;
                        $transaction->user_id = $match->winnerId;
                        $transaction->flag ='C';
                        $transaction->amount =$tournament->first_prize;
                        $transaction->description ="tournament_reward";
                        $transaction->save();
                        // Deduction from admin account
                        $transaction = New Transaction;
                        $transaction->user_id = 1;
                        $transaction->flag ='D';
                        $transaction->amount =$tournament->first_prize;
                        $transaction->description ="tournament_reward";
                        $transaction->save();
                        // Reward to final looser
                        $transaction = New Transaction;
                        $transaction->user_id = $match->looserId;
                        $transaction->flag ='C';
                        $transaction->amount =$tournament->second_prize;
                        $transaction->description ="tournament_reward";
                        $transaction->save();
                        // Deduction from admin account
                        $transaction = New Transaction;
                        $transaction->user_id = 1;
                        $transaction->flag ='D';
                        $transaction->amount =$tournament->second_prize;
                        $transaction->description ="tournament_reward";
                        $transaction->save();
                    }
                    Tournament::where('id',$tournament->id)->update(['winner_user'=>$match->winnerId,'tournament_status'=>'complete']);
                    return response()->json(['status'=>200,'message'=>"Tournament is completed  "], 200);

                }
                else
                {
                    // $upcomingfirstmath = $upcomingmatches[0];
                    // if($upcomingfirstmath->competitor_1==0)
                    // {
                    //     Matches::where('id',$upcomingfirstmath->id)->update(['competitor_1'=>$match->winnerId]);
                    // }
                    // else
                    // {
                    //     Matches::where('id',$upcomingfirstmath->id)->update(['competitor_2'=>$match->winnerId,'join_status'=>1]);
                    // }
                    $checkcompletedMatches = Matches::where(['tournament_id'=>$match->tournament_id,'round'=>$match->round,'match_status'=>'0'])->where('competitor_1','!=',0)->where('competitor_2','!=',0)->count();
                    if($checkcompletedMatches==0)
                    {
                        $byeMatchs = Matches::where(['tournament_id'=>$match->tournament_id,'round'=>$match->round,'match_status'=>'0','competitor_2'=>0])->where('competitor_1','!=',0)->get();
                        if(!empty($byeMatchs))
                        {
                            foreach ($byeMatchs as  $byeMatch) {
                                $byeMatch->match_status= 1;
                                $byeMatch->winnerId=$byeMatch->competitor_1;
                                $byeMatch->update();
                            }

                        }
                    }
                    $this->creatematch($match,$tournament->check_in_time);
                }
            }
            if($tournament->bracket_format==2)
            {
                $winneruser = TournamentUser::where(['tournament_id'=>$match->tournament_id,'user_id'=>$match->winnerId])->first();
                $winneruser->increment('played');
                $winneruser->increment('won');
                $losserdata = TournamentUser::where(['tournament_id'=>$match->tournament_id,'user_id'=>$match->looserId])->first();
                $losserdata->increment('played');
                $losserdata->increment('loose');
                if($losserdata->loose==2)
                {
                    $losserdata->eliminated=1;
                    $losserdata->update();
                }
                $this->completeDoubleEliminationPendingMatch($match);
                $matchdata  = $this->createDoubleEliminationMatches($match,$tournament->check_in_time);
                if($matchdata==1)
                {
                    $tournament  = Tournament::find($match->tournament_id);
                    if(!empty($tournament) && $tournament->is_reward==1)
                    {
                        // Giving amount to user
                        $transaction = New Transaction;
                        $transaction->user_id = $match->winnerId;
                        $transaction->flag ='C';
                        $transaction->amount =$tournament->first_prize;
                        $transaction->description ="tournament_reward";
                        $transaction->save();
                        // Deduction from admin account
                        $transaction = New Transaction;
                        $transaction->user_id = 1;
                        $transaction->flag ='D';
                        $transaction->amount =$tournament->first_prize;
                        $transaction->description ="tournament_reward";
                        $transaction->save();
                        // Reward to final looser
                        $transaction = New Transaction;
                        $transaction->user_id = $match->looserId;
                        $transaction->flag ='C';
                        $transaction->amount =$tournament->second_prize;
                        $transaction->description ="tournament_reward";
                        $transaction->save();
                        // Deduction from admin account
                        $transaction = New Transaction;
                        $transaction->user_id = 1;
                        $transaction->flag ='D';
                        $transaction->amount =$tournament->second_prize;
                        $transaction->description ="tournament_reward";
                        $transaction->save();
                    }
                    Tournament::where('id',$tournament->id)->update(['winner_user'=>$match->winnerId,'tournament_status'=>'complete']);
                    // $tournamentDummyUsers = TournamentUser::where(['tournament_id'=>$tournament->id,'status'=>1])->pluck('user_id')->toArray();
                    // User::whereIn('id',$tournamentDummyUsers)->forceDelete();
                    // TournamentUser::where('tournament_id',$tournament->id)->forceDelete();

                    return response()->json(['status'=>200,'message'=>"Tournament is completed  "], 200);

                }
            }
            if($tournament->bracket_format==4)
            {
                $byesMatch = Matches::where(function ($query) {
                    $query->where(['competitor_1' => 0])
                          ->orWhere(['competitor_2' => 0]);
                })
                ->where('round', $match->round)
                ->where('tournament_id', $match->tournament_id)
                ->where('match_status',0 )
                ->first();
                if(!empty($byesMatch))
                {
                    print_r($byesMatch);
                    die;
                    if($byesMatch->competitor_1>0)
                    {
                        $byesMatch->winnerId=$byesMatch->competitor_1;
                        $byesMatch->c1_points=1;
                        $byesMatch->looserId=$byesMatch->competitor_2;
                        $byesMatch->c2_points=0.5;
                    }
                    else{
                        $byesMatch->winnerId=$byesMatch->competitor_2;
                        $byesMatch->c2_points=1;
                        $byesMatch->looserId=$byesMatch->competitor_1;
                        $byesMatch->c1_points=0.5;
                    }
                    $byesMatch->update();
                }
                $checkSwisstournamentMatches = Matches::where(['match_status'=>0,'tournament_id'=>$match->tournament_id,'round'=>$match->round])->count();

                if(($checkSwisstournamentMatches==0) && $match->round<$tournament->round)
                {
                    $this->generateSwissNextRoundMatch($match,$tournament);
                }

                if(($checkSwisstournamentMatches==0) && $match->round==$tournament->round)
                {
                    $topTwoWinners = Matches::select('winnerId', Matches::raw('COUNT(winnerId) as win_count'))
                        ->where('tournament_id', $match->tournament_id)
                        ->groupBy('winnerId')
                        ->orderBy('win_count', 'desc')
                        ->limit(2)
                        ->get();

                        if(!empty($tournament) && $tournament->is_reward==1)
                        {
                            // Giving amount to user
                            $transaction = New Transaction;
                            $transaction->user_id = $topTwoWinners[0];
                            $transaction->flag ='C';
                            $transaction->amount =$tournament->first_prize;
                            $transaction->description ="tournament_reward";
                            $transaction->save();
                            // Deduction from admin account
                            $transaction = New Transaction;
                            $transaction->user_id = 1;
                            $transaction->flag ='D';
                            $transaction->amount =$tournament->first_prize;
                            $transaction->description ="tournament_reward";
                            $transaction->save();
                            // Reward to final looser
                            $transaction = New Transaction;
                            $transaction->user_id = $topTwoWinners[1];
                            $transaction->flag ='C';
                            $transaction->amount =$tournament->second_prize;
                            $transaction->description ="tournament_reward";
                            $transaction->save();
                            // Deduction from admin account
                            $transaction = New Transaction;
                            $transaction->user_id = 1;
                            $transaction->flag ='D';
                            $transaction->amount =$tournament->second_prize;
                            $transaction->description ="tournament_reward";
                            $transaction->save();
                        }
                        Tournament::where('id',$tournament->id)->update(['winner_user'=>$match->winnerId,'tournament_status'=>'complete']);

                        return response()->json(['status'=>200,'message'=>"Tournament is completed  "], 200);

                }
            }
        }
        return response()->json(['status'=>200,'message'=>"Match is updated Successfully"], 200);
    }
    public function generateSwissNextRoundMatch($match,$tournament)
    {

        $nextRound = $match->round+1;
        $tournamentId = $match->tournament_id;
        $tournament_users = TournamentUser::where('tournament_id',$match->tournament_id)->pluck('user_id')->toArray();

        if(count($tournament_users)>0)
        {

            if(count(value: $tournament_users)%2==1)
            {
                $tournament_users[] = 0;
            }
            $currentTime = New DateTime;
            $endcheckin_time = $currentTime->modify('+'.$tournament->check_in_time.' minutes');

            if ($nextRound < count($tournament_users)) {
                $usedCompetitors = [];
                do {
                    $matches = [];
                    $usedCompetitors = [];

                    foreach ($tournament_users as $competitor1) {
                        foreach ($tournament_users as $competitor2) {
                            if (
                                $competitor1 != $competitor2 &&
                                !in_array($competitor1, $usedCompetitors) &&
                                !in_array($competitor2, $usedCompetitors) &&
                                $this->checkAlreadyMatch($match->tournament_id, $competitor1, $competitor2) != 1 // Check they haven't played
                            ) {
                                $matches[] = [
                                    'tournament_id' => $tournamentId,
                                    'tournament_owner_id' => $match->tournament_owner_id,
                                    'round' => $nextRound,
                                    'competitor_1' => $competitor1,
                                    'competitor_2' => $competitor2,
                                    'end_checkin_time' => $endcheckin_time,
                                ];

                                // Mark competitors as used
                                $usedCompetitors[] = $competitor1;
                                $usedCompetitors[] = $competitor2;
                                break; // Proceed to the next competitor
                            }
                        }
                    }

                    // Shuffle the array and try again if not all competitors are used
                    if (count($usedCompetitors) < count($tournament_users)) {
                        shuffle($tournament_users);
                        $usedCompetitors = [];
                    }
                } while (count($usedCompetitors) < count($tournament_users));

                // Insert matches into the database
                Matches::insert($matches);

            } else {

                $totalMatch = count($tournament_users) / 2;
                $j = 0;

                for ($i = 0; $i < $totalMatch; $i++) {
                    $matches[] = [
                        'tournament_id' => $tournamentId,
                        'tournament_owner_id' => $match->tournament_owner_id,
                        'round' => $nextRound,
                        'competitor_1' => $tournament_users[$j],
                        'competitor_2' => $tournament_users[++$j],
                        'end_checkin_time' => $endcheckin_time,
                    ];
                    $j++;
                }
                Matches::insert($matches);
            }

        }

    }
    private function checkAlreadyMatch($tournament_id,$c1,$c2)
    {
        $checkAlreaadyMatch= Matches::where('tournament_id', $tournament_id)
        ->where(function ($query) use ($c1, $c2) {
            $query->where([
                ['competitor_1', '=', $c1],
                ['competitor_2', '=', $c2],
            ])->orWhere([
                ['competitor_1', '=', $c2],
                ['competitor_2', '=', $c1],
            ]);
        })
        ->first();
        return (!empty($checkAlreaadyMatch))?1:0;
    }

    public function completeDoubleEliminationPendingMatch($match)
    {

        $userIds = TournamentUser::where(['tournament_id'=>$match->tournament_id,'status'=>1])->pluck('user_id')->toArray();

        $currentRoundMatchs = Matches::where([
                'tournament_id' => $match->tournament_id,
                'round' => $match->round,
                'match_status' => 0
            ])
            ->where(function ($query) use ($userIds) {
                $query->whereIn('competitor_2', $userIds)
                    ->orWhereIn('competitor_1', $userIds);
            })
        ->get();
        // $array = $currentRoundMatchs->pluck('id')->toArray();
        // print_r($array);
        if(count($currentRoundMatchs)>0)
        {
            foreach($currentRoundMatchs as $byematch)
            {
                if(in_array($byematch->competitor_1,$userIds))
                {
                    $winner = $byematch->competitor_2;
                    $looser = $byematch->competitor_1;
                    $byematch->c2_score = 1;
                    $byematch->c1_score = 0;
                }
                else
                {
                    $winner = $byematch->competitor_1;
                    $looser = $byematch->competitor_2;
                    $byematch->c2_score = 0;
                    $byematch->c1_score = 1;
                }
                $byematch->match_status= 1;
                $byematch->winnerId= $winner;
                $byematch->looserId= $looser;
                $byematch->update();
                $winneruser = TournamentUser::where(['tournament_id'=>$byematch->tournament_id,'user_id'=>$byematch->winnerId])->first();
                $winneruser->increment('played');
                $winneruser->increment('won');
                $losserdata = TournamentUser::where(['tournament_id'=>$byematch->tournament_id,'user_id'=>$byematch->looserId])->first();
                $losserdata->increment('played');
                $losserdata->increment('loose');
                if($losserdata->loose==2)
                {
                    $losserdata->eliminated=1;
                    $losserdata->update();
                }

            }
        }
    }
    public function creatematch($match,$check_in_time)
    {
        $checkAllMatches = Matches::where(['tournament_id'=>$match->tournament_id,'match_status'=>0,'round'=>$match->round])->count();
        if($checkAllMatches==0)
        {
            $nextround = $match->round+1;
            $getwinnerusers     = Matches::where(['tournament_id'=>$match->tournament_id,'round'=>$match->round])->pluck('winnerId')->toArray();
            $nextroundmatches   = Matches::where(['tournament_id'=>$match->tournament_id,'match_status'=>0,'round'=>$nextround])->get();
            $totalNumber = count($nextroundmatches)*2;

            $need_to_add = $totalNumber-count($getwinnerusers);

            $fillValue = 0;
            $tournament_users = array_pad($getwinnerusers, count($getwinnerusers) + $need_to_add, $fillValue);
            $i=0;
            if(count($nextroundmatches)>0)
            {
                $currentTime = New DateTime;
                $endcheckin_time = $currentTime->modify('+'.$check_in_time.' minutes');
                foreach($nextroundmatches as $nexroundMatch)
                {
                    $nexroundMatch->competitor_1 = $tournament_users[$i];
                    $nexroundMatch->competitor_2 = $tournament_users[++$i];
                    $nexroundMatch->end_checkin_time = $endcheckin_time;
                    $nexroundMatch->update();
                    if($nexroundMatch->competitor_1!=0)
                    {
                        $notification = New Notification;
                        $notification->from_user_id = $match->tournament_owner_id;
                        $notification->to_user_id = $nexroundMatch->competitor_1;
                        $notification->match_id = $nexroundMatch->id;
                        $notification->notification_type = 'checkin_match';
                        $notification->text = "Next Round Match is started please check in ";
                        $notification->save();
                    }
                    if($nexroundMatch->competitor_2!=0)
                    {
                        $notification = New Notification;
                        $notification->from_user_id = $match->tournament_owner_id;
                        $notification->to_user_id = $nexroundMatch->competitor_2;
                        $notification->match_id = $nexroundMatch->id;
                        $notification->notification_type = 'checkin_match';
                        $notification->text = "Next Round Match is started please check in ";
                        $notification->save();
                    }
                    $i++;
                }
            }
        }
    }
    public function createDoubleEliminationMatches($match,$check_in_time)
    {
        $getcurrentRoundMatches = Matches::where(['tournament_id'=>$match->tournament_id,'round'=>$match->round,'match_status'=>0])->count();
        $nextRound = $match->round+1;
        $winneruser= [];
        $looseruser= [];
        $tournament_users = TournamentUser::where(['tournament_id'=>$match->tournament_id,'eliminated'=>0])->count();
        $winners    = TournamentUser::where(['tournament_id' => $match->tournament_id,'eliminated' => 0,'loose' =>0])->pluck('user_id')->toArray();
        $onelooser  = TournamentUser::where(['tournament_id' => $match->tournament_id,'eliminated' => 0,'loose' =>1])->pluck('user_id')->toArray();
        //   Check the current round all matches
        if($getcurrentRoundMatches==0 && $tournament_users>1)
        {
            $currentTime = New DateTime;
            $endcheckin_time = $currentTime->modify('+'.$check_in_time.' minutes');
            if($match->round==1)
            {
                $winneruser = Matches::where(['tournament_id'=>$match->tournament_id,'round'=>$match->round])->pluck('winnerId')->toArray();
                $looseruser = Matches::where(['tournament_id'=>$match->tournament_id,'round'=>$match->round])->pluck('looserId')->toArray();
            }
            elseif((count($winners) == 1) && (count($onelooser) == 1))
            {
                $winneruser = $winners;
                $looseruser = $onelooser;

            }
            elseif($match->match_type==3)
            {
                $winneruser[] = $match->competitor_1;
                $looseruser[] = $match->competitor_2;
            }
            else{
                $winneruser = Matches::where(['tournament_id'=>$match->tournament_id,'round'=>$match->round,'match_type'=>1])->pluck('winnerId')->toArray();
                $looserbracketwinnerArray = Matches::where(['tournament_id'=>$match->tournament_id,'round'=>$match->round,'match_type'=>2] )->pluck('winnerId')->toArray();
                if($nextRound%2== 1)
                {
                    $winnerbracketRoundNo  = (int)($nextRound / 2) + 1;
                    $winneruserbracketlooserArray = Matches::where(['tournament_id'=>$match->tournament_id,'round'=>$winnerbracketRoundNo,'match_type'=>1])->pluck('looserId')->toArray();
                    $looseruser = $this->combineArray($winneruserbracketlooserArray,$looserbracketwinnerArray,$nextRound);
                }
                else
                {
                    $looseruser =  $looserbracketwinnerArray;
                }
            }
            if(count($winneruser)%2==0 && (count($looseruser)%2==0))
            {
                $winnerbracketMatches = count($winneruser)/2;
                $j=0;
                for($i=0 ;$i<$winnerbracketMatches;$i++)
                {
                    $newmatch = New Matches;
                    $newmatch->tournament_id = $match->tournament_id;
                    $newmatch->tournament_owner_id = $match->tournament_owner_id;
                    $newmatch->round = $nextRound;
                    $newmatch->end_checkin_time = $endcheckin_time;
                    $newmatch->match_type = 1;
                    $newmatch->competitor_1 = $winneruser[$j];
                    $newmatch->competitor_2 = $winneruser[++$j];
                    $newmatch->save();
                    $j++;
                }
                $loosertotalMatches = count($looseruser)/2;
                $k=0;
                for($i=0 ;$i<$loosertotalMatches;$i++)
                {
                    $newmatch = New Matches;
                    $newmatch->tournament_id = $match->tournament_id;
                    $newmatch->tournament_owner_id = $match->tournament_owner_id;
                    $newmatch->round = $nextRound;
                    $newmatch->end_checkin_time = $endcheckin_time;
                    $newmatch->match_type = ($match->match_type==3)?3:2;
                    $newmatch->competitor_1 = $looseruser[$k];
                    $newmatch->competitor_2 = $looseruser[++$k];
                    $newmatch->save();
                    $k++;
                }
            }
            elseif(count($winneruser)==1 && count($looseruser)!=1)
            {
                $n=0;
                if(count($looseruser)%2==1)
                {
                    array_shift($looseruser);
                }
                $totalmatch = count($looseruser)/2;
                if($totalmatch>0)
                {
                    for($i=0;$i<$totalmatch;$i++)
                    {
                        $newmatch = New Matches;
                        $newmatch->tournament_id = $match->tournament_id;
                        $newmatch->tournament_owner_id = $match->tournament_owner_id;
                        $newmatch->round = $nextRound;
                        $newmatch->end_checkin_time = $endcheckin_time;
                        $newmatch->match_type = ($match->match_type==3)?3:2;
                        $newmatch->competitor_1 = $looseruser[$n];
                        $newmatch->competitor_2 = $looseruser[++$n];
                        $newmatch->save();
                        $n++;
                    }
                }

            }
            elseif(count($winneruser)==1 && count($looseruser)==1)
            {
                $newmatch = New Matches;
                $newmatch->tournament_id = $match->tournament_id;
                $newmatch->tournament_owner_id = $match->tournament_owner_id;
                $newmatch->round = $nextRound;
                $newmatch->match_type = 3;
                $newmatch->end_checkin_time = $endcheckin_time;
                $newmatch->competitor_1 = $winneruser[0];
                $newmatch->competitor_2 = $looseruser[0];
                $newmatch->save();

            }
            elseif(count($winneruser)==0 && count($looseruser)==2)
            {
                $newmatch = New Matches;
                $newmatch->tournament_id = $match->tournament_id;
                $newmatch->tournament_owner_id = $match->tournament_owner_id;
                $newmatch->round = $nextRound;
                $newmatch->match_type = 3;
                $newmatch->end_checkin_time = $endcheckin_time;
                $newmatch->competitor_1 = $winneruser[0];
                $newmatch->competitor_2 = $looseruser[0];
                $newmatch->save();

            }
            return 0;
        }
        if($tournament_users==1)
        {
            return 1;
        }
    }
    public function combineArray($winnerbracketlooser,$looserbracketwinneruser,$nextRound)
    {
      if($nextRound%4== 3)
        {
            $winnerbracketlooser = array_reverse($winnerbracketlooser);
        }
        $c = [];
        if(count($winnerbracketlooser)==count($looserbracketwinneruser))
        {
            for ($i = 0; $i < count($winnerbracketlooser); $i++) {
                $c[] = $looserbracketwinneruser[$i];
                $c[] = $winnerbracketlooser[$i];
            }
            return $c;
        }


    }
    protected function arranageArray($array1,$array2)
    {

        $array2Map = array_flip($array2);

        $positionMap = array_flip($array1);

        // Custom comparison function to use the position map for sorting
        usort($array2, function($a, $b) use ($positionMap) {
            // If $a or $b are not in $array1, they should come after the ones that are in $array1
            if (!isset($positionMap[$a])) return 1;
            if (!isset($positionMap[$b])) return -1;
            return $positionMap[$a] <=> $positionMap[$b];
        });

        // Output the sorted array2
        return $array2;


    }

    public function createNextRoundMatch(Request $request)
    {
        $user = $request->user();
        $validator = Validator::make($request->all(), [
            'tournament_id'=>'required',
        ]);
        if($validator->fails()){
            return response()->json(['validation_error'=>$validator->errors()], 200);
        }
        $tournament_id = $request->tournament_id;
        $tournament =  Tournament::find($tournament_id);
        $getlatestround = Matches::where('tournament_id',$tournament_id)->latest()->first();

        $pending_match = Matches::where(['tournament_id'=>$tournament_id,'round'=>$getlatestround->round,'match_status'=>0])->count();

        if($pending_match!=0)
        {
            return response()->json(['status'=>200,'message'=>"Can not create next round meanwhile previous round match not completed"], 200);
        }
        if($tournament->bracket_format==1)
        {
            $nextRound = $getlatestround->round+1;
            $winner_user = Matches::where(['tournament_id'=>$tournament_id,'round'=>$getlatestround->round])->pluck('winnerId')->toArray();
            $j = 0;
            $totalmatch = count($winner_user)/2;
            for ($i=1; $i <= $totalmatch ; $i++) {
                $match = New Matches;
                $match->tournament_id = $tournament_id;
                $match->round = $nextRound;
                $match->competitor_1 = $winner_user[$j];
                $match->competitor_2 = $winner_user[++$j];
                $match->save();
                $j++;
            }
            return response()->json(['status'=>200,'message'=>$totalmatch." match created successfully"], 200);

        }
        if($tournament->bracket_format==2)
        {
            $winner_user = TournamentUser::where('tournament_id',$tournament_id)->where('won','>',0)->where('loose',0)->where('eliminated', 0)->pluck('user_id')->toArray();

            if(count($winner_user)!=1)
            {
                $totalmatch = count($winner_user)/2;
                $j=0;
                for ($i=1; $i <= $totalmatch ; $i++) {
                    $match = New Matches;
                    $match->tournament_owner_id = $tournament->user_id;
                    $match->tournament_id = $tournament_id;
                    $match->competitor_1 = $winner_user[$j];
                    $match->competitor_2 = $winner_user[++$j];
                    $match->save();
                    $j++;
                }
            }
            $looser = TournamentUser::where('tournament_id',$tournament_id)->where('loose', 1)->where('eliminated', 0)->pluck('user_id')->toArray();
            if(count($looser)!=1)
            {
                $totalmatch = count($looser)/2;
                $k=0;
                for ($i=1; $i <= $totalmatch ; $i++) {
                    $match = New Matches;

                    $match->tournament_owner_id = $tournament->user_id;
                    $match->tournament_id = $tournament_id;
                    $match->competitor_1 = $looser[$k];
                    $match->competitor_2 = $looser[++$k];
                    $match->save();
                    $k++;
                }
            }
            if(count($winner_user)==1 && count($looser)==1)
            {
                $match = New Matches;
                $match->tournament_id = $tournament_id;
                $match->tournament_owner_id = $tournament->user_id;
                $match->competitor_1 = $winner_user[0];
                $match->competitor_2 = $looser[0];
                $match->save();
            }
        }
        if($tournament->bracket_format==3 && $tournament->in_final==1)
        {
            $nextRound = $getlatestround->round+1;
            $winner_user = Matches::where(['tournament_id'=>$tournament_id,'round'=>$getlatestround->round])->pluck('winnerId')->toArray();
            $j = 0;
            $totalmatch = count($winner_user)/2;
            for ($i=1; $i <= $totalmatch ; $i++) {
                $match = New Matches;
                $match->tournament_id = $tournament_id;
                $match->round = $nextRound;
                $match->competitor_1 = $winner_user[$j];
                $match->competitor_2 = $winner_user[++$j];
                $match->save();
                $j++;
            }
            return response()->json(['status'=>200,'message'=>$totalmatch." match created successfully"], 200);

        }
        if($tournament->bracket_format==4)
        {
            // $this->createSwissMatch($tournament,$rounds)
        }

    }
    public function createRoundRobinMatch($tournament,$groupsize)
    {
        $tournamentusers = TournamentUser::where('tournament_id',$tournament->id)->pluck('user_id')->toArray();
        shuffle($tournamentusers);
        // Assuming you have specified the group size as 2

        if($groupsize<$tournamentusers)
        {
            $groups = array_chunk($tournamentusers, $groupsize);
        }
        else
        {
            $groups = $tournamentusers;
        }

       // Output each group
       foreach ($groups as $index=> $group) {
        $index++;
        for ($i = 0; $i < count($group) - 1; $i++) {
            for ($j = $i + 1; $j < count($group); $j++) {
                $match  = New Matches;
                $match->groups_match = $index;
                $match->competitor_1 = $group[$i];
                $match->tournament_id = $tournament->id;
                $match->competitor_2 = $group[$j];
                $match->save();
                }
            }
        }
        return 1;

    }
    public function getFinalRoundUser(Request $request)
    {
        $no_users = $request->no_of_users;
        $tournament_id = $request->tournament_id;
        $groups = Tournament::select(['no_of_group','round','bracket_format'])->where('id', $tournament_id)->first();
        $usersWithWins = [];

        if($groups->bracket_format==3)
        {
            for ($i = 1; $i <= $groups->no_of_group; $i++) {
                $matches = Matches::select('winnerId')
                                ->where('tournament_id', $tournament_id)
                                ->where('groups_match', $i)
                                ->selectRaw('COUNT(*) as win_match')
                                ->groupBy('winnerId')
                                ->orderByDesc('win_match')
                                ->limit($no_users)
                                ->get();

                foreach ($matches as $match) {
                    $userId = $match->winnerId;
                    $winMatchCount = $match->win_match;

                    // Check if the user already exists in the array
                    if (array_key_exists($userId, $usersWithWins)) {
                        // If yes, add the win match count to the existing value
                        $usersWithWins[$userId] += $winMatchCount;
                    } else {
                        // If not, create a new entry with the win match count
                        $usersWithWins[$userId] = $winMatchCount;
                    }
                }
            }
        }
        else{
            for ($i = 1; $i <= $groups->round; $i++) {
                $matches = Matches::select('winnerId')
                                ->where('tournament_id', $tournament_id)
                                ->where('round', $i)
                                ->selectRaw('COUNT(*) as win_match')
                                ->groupBy('winnerId')
                                ->orderByDesc('win_match')
                                ->limit($no_users)
                                ->get();

                foreach ($matches as $match) {
                    $userId = $match->winnerId;
                    $winMatchCount = $match->win_match;

                    // Check if the user already exists in the array
                    if (array_key_exists($userId, $usersWithWins)) {
                        // If yes, add the win match count to the existing value
                        $usersWithWins[$userId] += $winMatchCount;
                    } else {
                        // If not, create a new entry with the win match count
                        $usersWithWins[$userId] = $winMatchCount;
                    }
                }
            }
        }

        // Now $usersWithWins contains user IDs as keys and their total win matches as values
        // You can convert it to a simple array of objects if needed
        $userWinMatches = [];
        $userModel = New User;
        foreach ($usersWithWins as $userId => $winMatchCount) {
            $userWinMatches[] = ['user' => $userModel->getUserInfo($userId), 'win_match' => $winMatchCount];
        }

        // Return the result
        return response()->json([
            'status' => 200,
            'message' => $userWinMatches
        ]);


    }
    public function createFinalRound(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'final_users'=>'required',
            'tournament_id'=>'required',
        ]);
        if($validator->fails()){
            return response()->json(['validation_error'=>$validator->errors()], 200);
        }
        $final_users = $request->final_users;
        $user_array = explode(",", $final_users);
        $totalmatch = count($user_array)/2;
        $tournament_id = $request->tournament_id;
        Tournament::where('id',$tournament_id)->update(['in_final'=>1]);
        $j=0;
        for ($i=1; $i <= $totalmatch ; $i++) {
            $match = New Matches;
            $match->tournament_id = $tournament_id;
            $match->round = 51;
            $match->competitor_1 = $user_array[$j];
            $match->competitor_2 = $user_array[++$j];
            $match->save();
            $j++;
        }
        return response()->json([
            'status' => 200,
            'message' => $totalmatch." Match created"
        ]);


    }
    public function matchdetails(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'match_id'=>'required',
        ]);
        if($validator->fails()){
            return response()->json(['validation_error'=>$validator->errors()], 200);
        }
        $match_id = $request->match_id;
        // $user = $request->user();

        $match = Matches::find($match_id);

        if(empty($match))
        {
            return response()->json(['status'=>400,'message'=>'Match Not found '], 200);
        }
        $current_round = $match->round;

        if($current_round>1)
        {
            $prev_round = $current_round-1;
            $prev_roundMatches = Matches::where(['tournament_id'=>$match->tournament_id ,'round'=>$prev_round,'match_status'=>0])->count();
            if($prev_roundMatches>0)
            {
                return response()->json(['status'=>400,'message'=>"Previous round matches are incomplete, so details can't be opened yet."], 200);

            }
        }



        $tournament = Tournament::select(['name','org_id','game_id','format'])->where('id',$match->tournament_id)->first();

        $userModel = New User;
        if($tournament->format==1)
        {
            $match['competetor_1'] =$userModel->getUserInfo($match->competitor_1);
            $match['competetor_2'] =$userModel->getUserInfo($match->competitor_2);
        }
        elseif($tournament->format==2)
        {
            $teamModel = New Team;
            $match['competetor_1'] =$teamModel->getTeamShortDetails($tournament->game_id,$match->competitor_1);
            $match['competetor_2'] =$teamModel->getTeamShortDetails($tournament->game_id,$match->competitor_2);
        }
        $match['tournament_name'] = $tournament->name;

        return response()->json(['status'=>200,'message'=>'Match found successfully','data'=>$match], 200);
    }
    public function checkInMatch(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'match_id'=>'required',
        ]);
        if($validator->fails()){
            return response()->json(['validation_error'=>$validator->errors()], 200);
        }
        $match_id = $request->match_id;
        $user_id = $request->user()->id;
        $match = Matches::find($match_id);
        if(empty($match))
        {
            return response()->json(['status'=>400,'message'=>'Match Not found '], 200);
        }
        if($match->competitor_1!=$user_id && $match->competitor_2!=$user_id)
        {
            return response()->json(['status'=>400,'message'=>'Invalid Match Id '], 200);
        }
        if(($match->competitor_1==$user_id && $match->c1_check_in==1) || $match->competitor_2==$user_id && $match->c2_check_in==1)
        {
            return response()->json(['status'=>400,'message'=>'You already checed In in this match '], 200);
        }
        if(($match->competitor_1==$user_id && $match->c1_check_in==0))
        {
            $match->c1_check_in=1;
            $match->update();
            return response()->json(['status'=>200,'message'=>'Match check in successfully '], 200);
        }
        if(($match->competitor_2==$user_id && $match->c2_check_in==0))
        {
            $match->c2_check_in=1;
            $match->update();
            return response()->json(['status'=>200,'message'=>'Match check in successfully '], 200);
        }
    }
    public function checkPreviousMatch(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'match_id'=>'required',
        ]);
        if($validator->fails()){
            return response()->json(['validation_error'=>$validator->errors()], 200);
        }
        $match_id = $request->match_id;
        $match = Matches::find($match_id);
        $match_round = $match->round;
        if($match_round==1)
        {
            return response()->json(['status'=>200,'data'=>true], 200);
        }
        $prev_round = $match_round-1;
        $prev_roundMatches = Matches::where(['tournament_id'=>$match->tournament_id,'match_status'=>0])->count();
        if($prev_roundMatches>0)
        {
            return response()->json(['status'=>200,'data'=>false], 200);

        }
    }
    public function completeTournament(Request $request)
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
        $loggedInUser = $request->user();
        // if(!in_array($loggedInUser->id, $org_staff) && $loggedInUser->id!=$tournament->user_id) {
        //     return response()->json(['status'=> 400,'message'=> 'Un Authenticated'],200);
        // }
        if($tournament->is_start==0) {
            return response()->json(['status'=> 400,'message'=> 'Tournament is not started yet'],200);
        }
        if($tournament->bracket_format!=5)
        {
            return response()->json(['status'=> 400,'message'=> 'Can not complete this tournament'],200);
        }
        if($tournament->tournament_status=='complete')
        {
            return response()->json(['status'=> 400,'message'=> 'TOurnament is already completed '],200);
        }

        $firstpositionuser = TournamentUser::where(['tournament_id'=>$tournament->id,'position'=>1])->first();
        if(empty($firstpositionuser))
        {
            return response()->json(['status'=> 400,'message'=> 'You have not select first user'],200);
        }
        $secondPositionUser = TournamentUser::where(['tournament_id'=>$tournament->id,'position'=>2])->first();
        if(empty($secondPositionUser))
        {
            return response()->json(['status'=> 400,'message'=> 'You have not select second user'],200);
        }
        if(!empty($tournament) && $tournament->is_reward==1)
        {
            $transaction = New Transaction;
            $transaction->user_id = $firstpositionuser->user_id;
            $transaction->flag ='C';
            $transaction->amount =$tournament->first_prize;
            $transaction->description ="tournament_reward";
            $transaction->save();
            // Deduction from admin account
            $transaction = New Transaction;
            $transaction->user_id = 1;
            $transaction->flag ='D';
            $transaction->amount =$tournament->first_prize;
            $transaction->description ="tournament_reward";
            $transaction->save();
            // Reward to final looser
            $transaction = New Transaction;
            $transaction->user_id = $secondPositionUser->user_id;
            $transaction->flag ='C';
            $transaction->amount =$tournament->second_prize;
            $transaction->description ="tournament_reward";
            $transaction->save();
            // Deduction from admin account
            $transaction = New Transaction;
            $transaction->user_id = 1;
            $transaction->flag ='D';
            $transaction->amount =$tournament->second_prize;
            $transaction->description ="tournament_reward";
            $transaction->save();
        }
        Tournament::where('id',$tournament->id)->update(['winner_user'=>$firstpositionuser->user_id,'tournament_status'=>'complete']);
        return response()->json(['status'=>200,'message'=>"Tournament is completed  "], 200);
    }
}
