<?php

namespace App\Http\Controllers\UserDashboard;

use Carbon\Carbon;
use App\Models\Game;
use App\Models\Team;
use App\Models\User;
use App\Models\Region;
use App\Models\Matches;
use App\Models\Package;
use App\Models\Tournament;
use App\Models\Organization;
use Illuminate\Http\Request;
use App\Models\TournamentUser;
use App\Models\TournamentRegion;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class TournamentController extends Controller
{
    public function createTournament(){
        $user = Auth::user();
        $user_id = $user->id;
        $package = Package::find($user->level);
        $currentMonth = now()->month; // Get the current month
        $currentYear = now()->year; // Get the current year
        $tournament_count = Tournament::where('user_id',$user->id)->whereYear('created_at', $currentYear)
                    ->whereMonth('created_at', $currentMonth)
                ->count();

        if($tournament_count < $package->tournament_limit  )
        {
            // return response()->json(['status'=>400,'message'=>'Your tournament limit is exceeded upgrade plan to create more tournament.'], 200);


            $data['organizations'] =  Organization::where('created_by', $user_id)->get();
            $gameModel  = new Game();
            $data['games'] = $gameModel->getGames(0, 50);
            $data['regions'] = Region::all();
            $data['user_balance'] = getUserWallet($user->id);
            // Pass data to the view
            return view('user_dashboard.tournaments.create_tournament',$data);
        }
        else
        {
            $message = "You are not allowed to create a tournament. Please upgrade your package to access this feature.";
            return view('user_dashboard.upgrade_package')->with('message', $message);
        }
        
    }
    public function myTournament(){
        $data['pageTitle'] = "My Tournaments";
        $user_id = Auth::id();
        $currentMonth = now()->month; // Get the current month
        $currentYear = now()->year; //
        $tournament_count = Tournament::where('user_id',$user_id)->whereYear('created_at', $currentYear)
            ->whereMonth('created_at', $currentMonth)->count();
        $data['tournament_count'] = $tournament_count;
        $data['user_balance'] = getUserWallet(Auth::id());
        $data['tournaments'] = Tournament::with(['region', 'organization', 'game'])->where('user_id',Auth::id())->orderBy('id','desc')->paginate(6);
        return view('user_dashboard.tournaments.my_tournament',$data);
    }
    public function upcomingTournament()
    {
        $data['pageTitle'] = "All Upcoming Tournaments";
        $data['tournaments'] = Tournament::with(['region', 'organization', 'game'])->where('user_id','!=',Auth::id())->where(['is_start'=>0,'tournament_status'=>'incomplete'])->orderBy('id','desc')->paginate(5);
        return view('user_dashboard.tournaments.all_tournament',$data);
    }
    public function joinedTournament(Request $request)
    {
        $data['pageTitle'] = "Joined  Tournaments";
        $data['user_balance'] = getUserWallet(Auth::id());
        $tournamentArray = TournamentUser::where('user_id',Auth::id())->pluck('tournament_id')->toArray();
        $data['tournaments'] = Tournament::with(['region', 'organization', 'game'])->whereIn('id',$tournamentArray)->orderBy('id','desc')->where('is_complete',0)->paginate(2);
        return view('user_dashboard.tournaments.my_tournament',$data);
    }
    public function tournamentDetail($id)
    {
        
        $user = Auth::user();
        // if($user->region_id==0 || $user->region)
        // {
        //     session()->flash('swal_message', 'Please complete your profile.');
        //     return redirect()->route('dashboard.settings');
        // }
        $tournament = Tournament::find($id);
        if(empty($tournament))
        {
            abort(404);
        }
        if (!empty($tournament)) {
            $tournamentusers = TournamentUser::where('tournament_id', $id)->pluck('user_id')->toArray();
            $tournament_users = [];
            if (!empty($tournamentusers)) {
                $userModel = new User;
                foreach ($tournamentusers as $user) {
                    $tournament_users[] = $userModel->getUserInfo($user);
                }
                $data['tournament_users'] = $tournament_users;
            }

        }

        $data['is_joined'] = !empty(TournamentUser::where('tournament_id', $id)->where('user_id',Auth::id())->first())?1:0;
        // $data['is_checked_in'] = !empty(CheckInTournament::where('tournament_id', $id)->where('user_id',Auth::id())->first())?1:0;
        $tournamentregionModel = New TournamentRegion();
        $is_able_to_join = 1;
        if($tournament->registration_regions==1)
        {
            $is_able_to_join = $tournamentregionModel->isAbleToJoinTournament($tournament->id,Auth::user()->region_id);
        }
        $data['is_able_to_join'] = $is_able_to_join;

        $data['tournament'] = $tournament;
        $tournament->formattedDateIni = Carbon::parse($tournament->dateIni)->format('l, F jS Y');

        return view('user_dashboard.tournaments.tournament-details', $data);
    }
    public function tournamentDetailParticipants($id)
    {
        $tournament = Tournament::find($id);
        $can_removeparticipants = false;
        
        if($tournament->user_id==Auth::id())
        {
            $can_removeparticipants = true;
        }

        if (!empty($tournament)) {
            $tournamentusers = TournamentUser::where('tournament_id', $id)->get();
            $tournament_users = [];
            $tournament_teams = [];
            if (!empty($tournamentusers)) {
                $userModel = new User;
                if($tournament->format==1)
                {
                    foreach ($tournamentusers as $user) {
                        $userdata = $userModel->getUserInfo($user->user_id);
                        $userdata['user_level'] = $user->user_level;
                        $userdata['position'] = $user->position;
                        $userdata['status'] = $user->status;

                        $tournament_users[] = $userdata;
                    }
                    $data['tournament_users'] = $tournament_users;
                }
                elseif($tournament->format==2)
                {
                    $teamModel = New Team;
                    foreach ($tournamentusers as $user) {
                        $teamdata = $teamModel->getTeamShortDetails($tournament->game_id,$user->user_id);
                        $teamdata['user_level'] = $user->user_level;
                        $teamdata['position'] = $user->position;
                        $teamdata['status'] = $user->status;
                        $tournament_teams[] = $teamdata;
                    }
                    $data['tournament_teams'] = $tournament_teams;
                }
            }

        }
        $data['can_removeparticipants'] = $can_removeparticipants;
        $data['is_joined'] = !empty(TournamentUser::where('tournament_id', $id)->where('user_id',Auth::id())->first())?1:0;
        // $data['is_checked_in'] = !empty(CheckInTournament::where('tournament_id', $id)->where('user_id',Auth::id())->first())?1:0;
        $tournamentregionModel = New TournamentRegion();
        $is_able_to_join = 1;
        if($tournament->registration_regions==1)
        {
            $is_able_to_join = $tournamentregionModel->isAbleToJoinTournament($tournament->id,Auth::user()->region_id);
        }
        $data['is_able_to_join'] = $is_able_to_join;

        $data['tournament'] = $tournament;
        $tournament->formattedDateIni = Carbon::parse($tournament->dateIni)->format('l, F jS Y');
        return view('user_dashboard.tournaments.tournament-details_participants', $data);
    }
    public function tournamentBrackets($tournament_id)
    {

            $matches = Matches::where('round', 1)
                ->where('tournament_id', $tournament_id)->get();

            $tournamentData = [
                'teams' => [], // Array to hold team names
                'results' => [] // Array to hold match results
            ];

            // Initialize an array to hold match results for each round
            $matchResultsByRound = [];
            $tournament = Tournament::find($tournament_id);
            if($tournament->bracket_format!=4)
            {
                if($tournament->format==1)
                {
                    foreach ($matches as $match) {

                        $competitor1Name = ($match->competitor_1!=null || $match->competitor_1!=0)?User::find($match->competitor_1)->username:null;
                        $competitor2Name = ($match->competitor_2!=null || $match->competitor_2!=0)?User::find($match->competitor_2)->username:null;
                        $tournamentData['teams'][] = [$competitor1Name, $competitor2Name];

                    }
                }
                elseif($tournament->format==2)
                {
                    foreach ($matches as $match) {


                        $team_1 =Team::where(['game_id'=>$tournament->game_id,'captain'=>$match->competitor_1])->first();
                        $team1Name = !empty($team_1)?$team_1->name:null;
                        $team_2 =Team::where(['game_id'=>$tournament->game_id,'captain'=>$match->competitor_2])->first();
                        $team2Name = !empty($team_2)?$team_2->name:null;

                        $competitor1Name = ($match->competitor_1!=null || $match->competitor_1!=0)?$team1Name:null;
                        $competitor2Name = ($match->competitor_2!=null || $match->competitor_2!=0)?$team2Name:null;
                        $tournamentData['teams'][] = [$competitor1Name, $competitor2Name];


                    }
                }
            }
            if($tournament->bracket_format==1)
            {
                $matches = Matches::where('tournament_id', $tournament_id)->get();
                foreach ($matches as $match) {

                    // Add match result to the corresponding round
                    $matchResultsByRound[$match->round][] = [$match->c1_score, $match->c2_score,"Match " . $match->id];
                }

                // Add match results by round to the results array in the correct order
                foreach ($matchResultsByRound as $round => $matchResults) {
                    $tournamentData['results'][] = $matchResults;
                }
            }
            elseif($tournament->bracket_format==2)
            {
                $tournamentData = [
                    'teams' => [],
                    'results' => [
                        [],
                        [],
                        []
                    ]
                ];
                if($tournament->format==1)
                {
                    foreach ($matches as $match) {

                        $competitor1Name = ($match->competitor_1!=null || $match->competitor_1!=0)?$match->competitor_1.User::find($match->competitor_1)->username:null;
                        $competitor2Name = ($match->competitor_2!=null || $match->competitor_2!=0)?$match->competitor_2.User::find($match->competitor_2)->username:null;
                        $tournamentData['teams'][] = [$competitor1Name, $competitor2Name];

                    }
                }
                elseif($tournament->format==2)
                {
                    foreach ($matches as $match) {

                        $team_1 =Team::where(['game_id'=>$tournament->game_id,'captain'=>$match->competitor_1])->first();
                        $team1Name = !empty($team_1)?$team_1->name:null;
                        $team_2 =Team::where(['game_id'=>$tournament->game_id,'captain'=>$match->competitor_2])->first();
                        $team2Name = !empty($team_2)?$team_2->name:null;

                        $competitor1Name = ($match->competitor_1!=null || $match->competitor_1!=0)?$team1Name:null;
                        $competitor2Name = ($match->competitor_2!=null || $match->competitor_2!=0)?$team2Name:null;
                        $tournamentData['teams'][] = [$competitor1Name, $competitor2Name];

                    }
                }

                // Collect winner matches
                $winnermatches = Matches::where(['tournament_id' => $tournament_id, 'match_type' => 1])
                    ->orderBy('round', 'asc')
                    ->get();

                $winnerResultsByRound = [];
                foreach ($winnermatches as $winner) {
                    $winnerResultsByRound[$winner->round][] = [$winner->c1_score, $winner->c2_score,"Match " .$winner->id];
                }

                // Add winner results by round to the winner bracket
                foreach ($winnerResultsByRound as $round => $winnerResults) {
                    $tournamentData['results'][0][] = $winnerResults;
                }

                // Collect loser matches
                $loosermatches = Matches::where(['tournament_id' => $tournament_id, 'match_type' => 2])
                    ->orderBy('round', 'asc')
                    ->get();

                $looserResultsByRound = [];
                foreach ($loosermatches as $looser) {
                    $looserResultsByRound[$looser->round][] = [$looser->c1_score, $looser->c2_score,"Match " . $looser->id];
                }

                // Add loser results by round to the loser bracket
                if (count($loosermatches) > 0) {
                    foreach ($looserResultsByRound as $round => $looserResults) {
                        $tournamentData['results'][1][] = $looserResults;
                    }
                }

                // Collect final matches (including possible rematch)
                $finalMatches = Matches::where(['tournament_id' => $tournament_id, 'match_type' => 3])
                    ->orderBy('round', 'asc')
                    ->get();

                $finalResultsByRound = [];
                foreach ($finalMatches as $final) {
                    $finalResultsByRound[$final->round][] = [$final->c1_score, $final->c2_score,"Match " .$final->id];
                }

                // Add final results to the finals bracket
                foreach ($finalResultsByRound as $round => $finalResults) {
                    $tournamentData['results'][2][] = $finalResults;
                }
            }
            elseif($tournament->bracket_format==4)
            {
                $matchModel = New Matches;
                $matches = $matchModel->getSwissTournamentMatchs($tournament);
                $data['participants'] = $matchModel->leaderBoard($tournament);
            }


            $data['tournament'] = $tournament;
            $data['matches'] = $matches;
            $data['tournamentData'] = $tournamentData;
            $data['is_joined'] = !empty(TournamentUser::where('tournament_id', $tournament_id)->where('user_id',Auth::id())->first())?1:0;
            // $data['is_checked_in'] = !empty(CheckInTournament::where('tournament_id', $id)->where('user_id',Auth::id())->first())?1:0;
            $tournamentregionModel = New TournamentRegion();
            $is_able_to_join = 1;
            if($tournament->registration_regions==1)
            {
                $is_able_to_join = $tournamentregionModel->isAbleToJoinTournament($tournament->id,Auth::user()->region_id);
            }
            $data['is_able_to_join'] = $is_able_to_join;

        return view('user_dashboard.tournaments.tournamentbracket',$data);

    }
    public function matchDetails($id)
    {

        $match= Matches::find($id);

        $user_id = Auth::id();
        $userModel = New User;
        $current_round = $match->round;
        $tournament = Tournament::select(['format','org_id','game_id'])->where('id',$match->tournament_id)->first();

        if($current_round>1)
        {
            $prev_round = $current_round-1;
            $prev_roundMatches = Matches::where(['tournament_id'=>$match->tournament_id ,'round'=>$prev_round,'match_status'=>0])->count();
            if($prev_roundMatches>0)
            {
                abort(403, 'Previous match are pending can not access this match .');

            }
        }
        if($match->competitor_1==0 && $match->competitor_2==0)
        {
            abort(403, 'The match has no competitors  .');
        }
        if($tournament->format==1)
        {
            $data['competetor_1'] =(!empty($match->competitor_1))?$userModel->getUserInfo($match->competitor_1):'';
            $data['competetor_2'] =(!empty($match->competitor_1))?$userModel->getUserInfo($match->competitor_2):'';
        }
        elseif($tournament->format==2){
            $teamModel = New Team;
            $data['team_1'] =(!empty($match->competitor_1))?$teamModel->getTeamShortDetails($tournament->game_id,$match->competitor_1):'';
            $data['team_2'] =(!empty($match->competitor_2))?$teamModel->getTeamShortDetails($tournament->game_id,$match->competitor_2):'';
        }
        $data['can_update_score'] = false;
        $data['check_in'] = false;
        if($user_id!=$match->tournament_owner_id)
        {
            $data['can_update_score'] = true;        
        }
        elseif(($user_id==$match->competitor_1  && $match->c1_check_in==1) || ($user_id==$match->competitor_2  && $match->c2_check_in==1))
        {
            $data['can_update_score'] = true;
        }
        elseif($user_id==$match->tournament_owner_id)
        {
            $data['can_update_score'] = true;
        }

        if(Auth::id()==$match->competitor_1 && $match->c1_check_in==1)
        {
            $data['check_in']=  true;
        }
        elseif(Auth::id()==$match->competitor_2 && $match->c2_check_in==1)
        {
            $data['check_in'] = ($match->c2_check_in==1) ? true:false;
        }

        $data['match'] =$match;
        $data['tournament'] = $tournament;
        return view('user_dashboard.tournaments.match_details',$data);
    }
    public function editTournament($id)
    {
        $data['tournament'] = Tournament::find($id);
        return view('user_dashboard.tournaments.edit_tournament',$data);
    }

}
