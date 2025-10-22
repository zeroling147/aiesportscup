<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\Team;
use App\Models\User;
use App\Models\Tournament;
use App\Models\Organization;
use App\Models\Matches;
use Illuminate\Http\Request;
use App\Models\TournamentUser;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class TournamentController extends Controller
{
    public function index()
    {
        $data['pageTitle'] = "All Tournaments";
        return view('admin.tournaments.index',$data);
    }
    public function list(Request $request)
    {
        if ($request->ajax()) {
            $data = Tournament::orderBy('id','desc')->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('organization_name', function ($data) {
                    return Organization::withTrashed()->find($data->org_id)->name??"Unknown";
                })
                ->addColumn('featured', function($row){
                    $featureButton = '';
                    if($row->is_start==0 )
                    {
                        if($row->is_featured==0)
                        {
                            $featureButton = "<a href='" . route('admin.tournaments.featured', $row) . "' onclick='return confirm(\"Are you sure to mark as featured?\")' class='badge bg-success text-light'><i class='fa fa-check m-1'></i>Mark</a>";
                        }
                        else
                        {
                            $featureButton = "<a href='" . route('admin.tournaments.featured', $row) . "' onclick='return confirm(\"Are you sure to unmark as featured?\")' class='badge bg-danger text-light'><i class='fa fa-times  m-1'></i>Unmark</a>";
                        }
                    }



                    return $featureButton;
                })
                ->addColumn('action', function($row){
                    $actionBtn = '';

                    if (Auth::user()->can('view-tournament')) {
                        $actionBtn .= "<a href='" . route('admin.tournaments.show', $row) . "'><i class='fa fa-eye text-warning m-1'></i></a>";
                    }
                    
                    if ($row->is_start == 0) {
                        if (Auth::user()->can('edit-tournament')) {
                            $actionBtn .= "<a href='" . route('admin.tournaments.edit', $row) . "'><i class='fa fa-edit text-info m-1'></i></a>";
                        }
                    
                        if (Auth::user()->can('delete-tournament')) {
                            $actionBtn .= "<a href='" . route('admin.tournaments.delete', $row) . "' onclick='return confirm(\"Are you sure you want to delete this tournament?\");'>
                                <i class='fa fa-trash text-danger m-1'></i>
                            </a>";
                        }
                    }
                    
                    return $actionBtn;
                                    })
                ->rawColumns(['featured','action'])
                ->make(true);
        }
    }
    public function show($id)
    {

        $data['page_title'] = 'Tournament Details ';
        $tournament = Tournament::find($id);
        if(!empty($tournament))
        {
            $data['organization'] = Organization::find($tournament->org_id);
            $tournamentusers = TournamentUser::where('tournament_id', $id)->get();

            $data['tournament_regions'] = TournamentUser::where('tournament_id', $id)->get();

            $tournament_users = [];
            $tournament_teams = [];
            if (!empty($tournamentusers)) {
                $userModel = new User;
                if($tournament->format==1)
                {
                    foreach ($tournamentusers as $user) {
                        $userdata = $userModel->getUserInfo($user->user_id);

                        $userdata['user_level'] = $user->user_level;
                        $tournament_users[] = $userdata;

                    }
                    $data['tournament_users'] = $tournament_users;
                    $data['tournament_teams'] = [];

                }
                elseif($tournament->format==2)
                {
                    $teamModel = New Team;
                    foreach ($tournamentusers as $user) {
                        $teamdata = $teamModel->getTeamShortDetails($tournament->game_id,$user->user_id);
                        $teamdata['user_level'] = $user->user_level;
                        $teamdata['tournament_user_id'] = $user->id;
                        $tournament_teams[] = $teamdata;
                    }
                    $data['tournament_teams'] = $tournament_teams;
                    $data['tournament_users'] = [];

                }
            }
            $data['tournament'] = $tournament;
            return view('admin.tournaments.details',$data);

        }
    }
    public function edit($id)
    {
        $data['page_title'] = 'Edit Tournament ';
        $data['tournament'] = Tournament::find($id);
        return view('admin.tournaments.edit',$data);
    }
    public function update($id, Request $request)
    {
        $tournament = Tournament::find($id);

        if (!$tournament) {
            session()->flash('error', 'Tournament data not found');
            return redirect()->route('admin.tournaments.index');
        }

        $tournament->description = $request->description;
        $tournament->name = $request->name;

        // Handle banner upload
        if ($request->hasFile('banner')) {
            $tournament->banner = storeMedia($request->file('banner'), 'banner');
        }

        // Get user's timezone (e.g., "Asia/Kolkata")
        $userTimeZone = getUserTimezone();

        // Get and clean inputs
        $dateInput = trim($request->dateIni);         // "2025-06-10"
        $timeInput = trim($request->start_time);      // "14:30"

        if (!$dateInput || !$timeInput) {
            session()->flash('error', 'Start date and time are required.');
            return redirect()->back()->withInput();
        }

        try {
            // Combine date and time
            $dateTimeString = $dateInput . ' ' . $timeInput;

            // Parse in user's timezone (let Carbon auto-detect the format)
            $userLocalDateTime = Carbon::parse($dateTimeString, $userTimeZone);

            // Convert to UTC and store in ISO 8601
            $tournament->start_datetime = $userLocalDateTime->copy()->setTimezone('UTC')->toIso8601ZuluString();

            // Save date and time separately for form repopulation
            $tournament->dateIni = $dateInput;
            $tournament->start_time = $userLocalDateTime->format('H:i'); // only hours:minutes

        } catch (\Exception $e) {
            session()->flash('error', 'Invalid date/time input: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }

        $tournament->save();

        session()->flash('success', 'Tournament updated Successfully');
        return redirect()->route('admin.tournaments.index');
    }





    public function delete($id)
    {
        $tournamentModel = New Tournament;
        $tournament = Tournament::find($id);
        if(!empty($tournament))
        {
            $tournamentModel->deleteTournament($id);
            session()->flash('success', 'Tournament deleted Successfully');
            return redirect()->route('admin.tournaments.index');
        }
        else
        {
            session()->flash('error', 'Tournament not found');
            return redirect()->route('admin.tournaments.index');
        }

    }
    public function removeteam($tournament_user_id,Request $request)
    {
        $tournament_id = $request->tournament_id;
        $tournament = Tournament::find($tournament_id);
        if(empty($tournament))
        {
            session()->flash('error', 'Tournament not found');
            return redirect()->route('admin.tournaments.show',$tournament_id);
        }
        if($tournament->is_start==1)
        {
            session()->flash('error', 'Tournament is started can not remove this team');
            return redirect()->route('admin.tournaments.show',$tournament_id);
        }
        $tournamentuserdata = TournamentUser::find($tournament_user_id);
        if(empty($tournamentuserdata))
        {
            session()->flash('error', 'Team not found');
            return redirect()->route('admin.tournaments.show',$tournament_id);
        }
        $tournamentuserdata->delete();
        $tournament->decrement('joined_participent');
        session()->flash('success', 'Team removed from tournament successfully');
        return redirect()->route('admin.tournaments.show',$tournament_id);
    }
    public function featured(Request $request,$id)
    {
        $tournament = Tournament::find($id);
        if(!empty($tournament))
        {
            if($tournament->is_featured==0)
            {
                $tournament->is_featured = 1;
                $message = 'Tournament marked as featured';
            }
            else
            {
                $tournament->is_featured = 0;
                $message = 'Tournament unmarked as featured';
            }

            $tournament->update();

            session()->flash('message', $message);
            return redirect()->route('admin.tournaments.index');
        }
        else
        {
            session()->flash('error', 'Tournament not found');
            return redirect()->route('admin.tournaments.index');
        }
    }

    public function getBracketData($id)
    {
        try {
            $tournament = Tournament::find($id);
            
            if (!$tournament) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tournament not found'
                ], 404);
            }

            // If no bracket format or format is 5 (No Bracket)
            if ($tournament->bracket_format == 5) {
                return response()->json([
                    'success' => false,
                    'message' => 'This tournament has no bracket format configured'
                ]);
            }

            $matches = Matches::where('round', 1)
                ->where('tournament_id', $id)->get();

            $tournamentData = [
                'teams' => [],
                'results' => []
            ];

            // Initialize match results by round
            $matchResultsByRound = [];

            if ($tournament->bracket_format != 4) {
                // Get team/user names for first round
                if ($tournament->format == 1) { // Individual format
                    foreach ($matches as $match) {
                        $competitor1Name = ($match->competitor_1 != null && $match->competitor_1 != 0) 
                            ? User::find($match->competitor_1)->username ?? 'Unknown User' 
                            : 'TBD';
                        $competitor2Name = ($match->competitor_2 != null && $match->competitor_2 != 0) 
                            ? User::find($match->competitor_2)->username ?? 'Unknown User' 
                            : 'TBD';
                        $tournamentData['teams'][] = [$competitor1Name, $competitor2Name];
                    }
                } elseif ($tournament->format == 2) { // Team format
                    foreach ($matches as $match) {
                        $team_1 = Team::where(['game_id' => $tournament->game_id, 'captain' => $match->competitor_1])->first();
                        $team1Name = !empty($team_1) ? $team_1->name : 'TBD';
                        
                        $team_2 = Team::where(['game_id' => $tournament->game_id, 'captain' => $match->competitor_2])->first();
                        $team2Name = !empty($team_2) ? $team_2->name : 'TBD';

                        $tournamentData['teams'][] = [$team1Name, $team2Name];
                    }
                }

                // Handle different bracket formats
                if ($tournament->bracket_format == 1) { // Single Elimination
                    $allMatches = Matches::where('tournament_id', $id)->orderBy('round')->get();
                    foreach ($allMatches as $match) {
                        $matchResultsByRound[$match->round][] = [
                            $match->c1_score ?? 0, 
                            $match->c2_score ?? 0, 
                            "Match " . $match->id
                        ];
                    }

                    foreach ($matchResultsByRound as $round => $matchResults) {
                        $tournamentData['results'][] = $matchResults;
                    }

                } elseif ($tournament->bracket_format == 2) { // Double Elimination
                    $tournamentData['results'] = [[], [], []]; // Winner, Loser, Finals

                    // Winner bracket matches
                    $winnerMatches = Matches::where(['tournament_id' => $id, 'match_type' => 1])
                        ->orderBy('round', 'asc')->get();
                    
                    $winnerResultsByRound = [];
                    foreach ($winnerMatches as $winner) {
                        $winnerResultsByRound[$winner->round][] = [
                            $winner->c1_score ?? 0, 
                            $winner->c2_score ?? 0, 
                            "Match " . $winner->id
                        ];
                    }

                    foreach ($winnerResultsByRound as $round => $winnerResults) {
                        $tournamentData['results'][0][] = $winnerResults;
                    }

                    // Loser bracket matches
                    $loserMatches = Matches::where(['tournament_id' => $id, 'match_type' => 2])
                        ->orderBy('round', 'asc')->get();
                    
                    $loserResultsByRound = [];
                    foreach ($loserMatches as $loser) {
                        $loserResultsByRound[$loser->round][] = [
                            $loser->c1_score ?? 0, 
                            $loser->c2_score ?? 0, 
                            "Match " . $loser->id
                        ];
                    }

                    if (count($loserMatches) > 0) {
                        foreach ($loserResultsByRound as $round => $loserResults) {
                            $tournamentData['results'][1][] = $loserResults;
                        }
                    }

                    // Final matches
                    $finalMatches = Matches::where(['tournament_id' => $id, 'match_type' => 3])
                        ->orderBy('round', 'asc')->get();
                    
                    $finalResultsByRound = [];
                    foreach ($finalMatches as $final) {
                        $finalResultsByRound[$final->round][] = [
                            $final->c1_score ?? 0, 
                            $final->c2_score ?? 0, 
                            "Match " . $final->id
                        ];
                    }

                    foreach ($finalResultsByRound as $round => $finalResults) {
                        $tournamentData['results'][2][] = $finalResults;
                    }
                }
            } else {
                // Swiss format - different handling
                return response()->json([
                    'success' => false,
                    'message' => 'Swiss format brackets are not supported in this view'
                ]);
            }

            return response()->json([
                'success' => true,
                'data' => $tournamentData,
                'tournament' => [
                    'name' => $tournament->name,
                    'bracket_format' => $tournament->bracket_format,
                    'format' => $tournament->format
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error loading bracket data: ' . $e->getMessage()
            ], 500);
        }
    }
}
