<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Game;
use App\Models\Plan;
use App\Models\Team;
use App\Models\User;
use App\Models\Banner;
use App\Models\Option;
use App\Models\Policy;
use App\Models\Feature;
use App\Models\Matches;
use App\Models\Partner;
use App\Models\ContactUs;
use App\Models\TeamMember;
use App\Models\Tournament;
use App\Models\ContentPage;
use App\Models\Testimonial;
use App\Models\Subscription;
use Illuminate\Http\Request;
use App\Models\TournamentUser;
use App\Models\PosAppInterface;
use Illuminate\Support\Facades\Log;

class WebController extends Controller
{
    public function index()
    {
        $data['games'] = Game::inRandomOrder()->limit(4)->get();
        $data['partners'] = Partner::all();

        $data['tournaments']  = Tournament::limit(3)->orderBy('id', 'desc')->get();
        $data['banners'] = Banner::where('status', 1)->get();
        $data['blogs'] = Blog::where('status', 1)->orderBy('created_at', 'desc')->limit(3)->get();

        $data['teams'] = Team::inRandomOrder()->limit(4)->get();
        foreach ($data['blogs'] as $blog) {
            $blog->image = getMedia($blog->image);
        }

        return view('front_end.index', $data);
    }
    public function newsletter(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:subscriptions,email',
        ]);

        // Create the new subscriber
        Subscription::create([
            'email' => $request->email,
        ]);

        // Redirect back with a success message
        return redirect()->back()->with('success', 'You have successfully subscribed!');
    }

    public function terms()
    {
        $data['contentpage'] = ContentPage::where('type', 1)->first();
        return view('front_end.contentpage', $data);
    }
    public function privacyPolicy()
    {
        $data['contentpage'] = ContentPage::where('type', 2)->first();
        return view('front_end.contentpage', $data);
    }
    public function about()
    {
        $data['teams'] = Team::limit(4)->inRandomOrder()->get();
        return view('front_end.about', $data);
    }



    public function dataDeletion()
    {
        $data['contentpage'] = ContentPage::where('type', 5)->first();
        return view('front_end.contentpage', $data);
    }

    public function contact()
    {
        return view('front_end.contact');
    }

    public function saveContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);
        ContactUs::create($validated);

        // You can add your contact saving logic here
        // For example, save to database or send email

        return redirect()->back()->with('success', 'Your message has been sent successfully!');
    }

    public function games(Request $request)
    {
        $query = Game::where('status', '1');
        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where('game_name', 'like', "%{$search}%");
        }
        // Get games with pagination
        $games = $query->orderBy('game_name', 'asc')->paginate(12);

        return view('front_end.games.index', compact('games'));
    }

    public function game_detail($id)
    {
        $game = Game::findOrFail($id);
        return view('front_end.games.show', compact('game'));
    }
    public function tournaments(Request $request)
    {
        $query = Tournament::query();
        $game_id = $request->game_id;
        if ($request->has('game') && !empty($request->game)) {
            $game = Game::where('game_name', 'like', "%{$request->game}%")->first();
            if ($game) {
                $query->where('game_id', $game->id);
            }
        }

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }

        // Get tournaments with pagination
        $tournaments = $query->orderBy('start_datetime', 'asc')->paginate(9);

        // Get games for filtering
        $games = Game::where('status', '1')->get();

        return view('front_end.tournaments.index', compact('tournaments', 'games'));
    }

    public function tournament_detail($id)
    {
        $tournament = Tournament::findOrFail($id);
        $tournamentusers = TournamentUser::where('tournament_id', $id)->get();
        $tournament_users = [];
        $tournament_teams = [];

        if (!empty($tournamentusers)) {
            if ($tournament->format == 1) {
                $userModel = new User;
                foreach ($tournamentusers as $user) {
                    $tournament_users[] = $userModel->getUserInfo($user->user_id);
                }
            } elseif ($tournament->format == 2) {
                $teamModel = new Team;
                foreach ($tournamentusers as $user) {

                    $teamdata = $teamModel->getTeamShortDetails($tournament->game_id, $user->user_id);
                    $teamdata['user_level'] = $user->user_level;
                    $tournament_teams[] = $teamdata;
                }
            }
        }
        $data['tournament'] = $tournament;
        $data['tournament_teams'] = $tournament_teams;
        $data['tournament_users'] = $tournament_users;
        $data['matches']  = Matches::where('tournament_id', $tournament->id)->get();
        $data['tournamentData'] = $this->getBracketsData($tournament->id);
        return view('front_end.tournaments.show', $data);
    }
    public function getBracketsData($tournament_id)
    {
        $matches = Matches::orderBy('round')
            ->where('round', 1)
            ->where('tournament_id', $tournament_id)->get();

        $tournamentData = [
            'teams' => [], // Array to hold team names
            'results' => [] // Array to hold match results
        ];
        $tournament = Tournament::find($tournament_id);
        // Initialize an array to hold match results for each round
        $matchResultsByRound = [];

        if ($tournament->format == 1) {
            foreach ($matches as $match) {

                $competitor1Name = ($match->competitor_1 != null || $match->competitor_1 != 0) ? User::find($match->competitor_1)->username : null;
                $competitor2Name = ($match->competitor_2 != null || $match->competitor_2 != 0) ? User::find($match->competitor_2)->username : null;
                $tournamentData['teams'][] = [$competitor1Name, $competitor2Name];
            }
        } elseif ($tournament->format == 2) {
            foreach ($matches as $match) {

                $competitor1Name = ($match->competitor_1 != null || $match->competitor_1 != 0) ? Team::where(['game_id' => $tournament->game_id, 'captain' => $match->competitor_1])->first()->name : null;
                $competitor2Name = ($match->competitor_2 != null || $match->competitor_2 != 0) ? Team::where(['game_id' => $tournament->game_id, 'captain' => $match->competitor_2])->first()->name : null;
                $tournamentData['teams'][] = [$competitor1Name, $competitor2Name];
            }
        }

        if ($tournament->bracket_format == 1) {
            $matches = Matches::where('tournament_id', $tournament_id)->get();
            foreach ($matches as $match) {

                // Add match result to the corresponding round
                $matchResultsByRound[$match->round][] = [$match->c1_score, $match->c2_score, $match->id];
            }

            // Add match results by round to the results array in the correct order
            foreach ($matchResultsByRound as $round => $matchResults) {
                $tournamentData['results'][] = $matchResults;
            }
        } elseif ($tournament->bracket_format == 2) {
            $tournamentData = [
                'teams' => [],
                'results' => [
                    [],
                    [],
                    []
                ]
            ];
            foreach ($matches as $match) {

                $competitor1Name = ($match->competitor_1 != null || $match->competitor_1 != 0) ? User::find($match->competitor_1)->username : null;
                $competitor2Name = ($match->competitor_2 != null || $match->competitor_2 != 0) ? User::find($match->competitor_2)->username : null;
                $tournamentData['teams'][] = [$competitor1Name, $competitor2Name];
            }

            // Collect winner matches
            $winnermatches = Matches::where(['tournament_id' => $tournament_id, 'match_type' => 1])
                ->orderBy('round', 'asc')
                ->get();

            $winnerResultsByRound = [];
            foreach ($winnermatches as $winner) {
                $winnerResultsByRound[$winner->round][] = [$winner->c1_score, $winner->c2_score, $winner->id];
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
                $looserResultsByRound[$looser->round][] = [$looser->c1_score, $looser->c2_score, $looser->id];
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
                $finalResultsByRound[$final->round][] = [$final->c1_score, $final->c2_score, $final->id];
            }

            // Add final results to the finals bracket
            foreach ($finalResultsByRound as $round => $finalResults) {
                $tournamentData['results'][2][] = $finalResults;
            }
        }
        return $tournamentData;
    }

    public function teams(Request $request)
    {
        $query = Team::query();

        // Filter by game
        if ($request->has('game') && !empty($request->game)) {
            $game = Game::where('game_name', 'like', "%{$request->game}%")->first();
            if ($game) {
                $query->where('game_id', $game->id);
            }
        }

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }

        // Get teams with pagination and preload relationships
        $teams = $query->with(['game', 'teamMember' => function($query) {
            $query->where('status', 1);
        }])->orderBy('name', 'asc')->paginate(12);

        // Calculate members count for each team
        foreach ($teams as $team) {
            $team->members_count = $team->teamMember->count();
        }

        // Get games for filtering
        $games = Game::where('status', '1')->get();

        return view('front_end.teams.index', compact('teams', 'games'));
    }

    public function channels(Request $request)
    {
        $query = \App\Models\Channel::query();

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
        }

        // Get channels with pagination and preload relationships
        $channels = $query->with(['organization'])
                          ->orderBy('name', 'asc')
                          ->paginate(12);

        return view('front_end.channels.index', compact('channels'));
    }

    public function organizations(Request $request)
    {
        $query = \App\Models\Organization::query();

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
        }

        // Get organizations with pagination
        $organizations = $query->orderBy('name', 'asc')->paginate(12);

        return view('front_end.organizations.index', compact('organizations'));
    }

    public function users(Request $request)
    {
        $query = User::query();

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where('username', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%");
        }

        // Get users with pagination
        $users = $query->orderBy('username', 'asc')
                      ->paginate(12);

        return view('front_end.users.index', compact('users'));
    }

    public function team_detail($id)
    {
        $team = Team::with(['members', 'game'])->findOrFail($id);
        $team->members_count = TeamMember::where('team_id',$id)->where('status', 1)->count();
        return view('front_end.teams.show', compact('team'));
    }

    public function brackets(Request $request, $tournament_id)
    {
        try {
            // Validate tournament ID
            if (!is_numeric($tournament_id) || $tournament_id <= 0) {
                abort(404, 'Invalid tournament ID');
            }
    
            $tournament = Tournament::find($tournament_id);
            
            if (!$tournament) {
                abort(404, 'Tournament not found');
            }
            
            // Get theme from query parameters (default to 'light' if not specified)
            $theme = $request->query('theme', 'light');
            
            // Validate theme (only allow 'dark' or 'light')
            if (!in_array($theme, ['dark', 'light'])) {
                $theme = 'light';
            }
    
            if ($tournament->bracket_format == 1 || $tournament->bracket_format == 2) {
                $matches = Matches::where('round', 1)
                    ->where('tournament_id', $tournament_id)->get();
    
                $tournamentData = [
                    'teams' => [], // Array to hold team names
                    'results' => [] // Array to hold match results
                ];
    
                // Initialize an array to hold match results for each round
                $matchResultsByRound = [];
                
                if ($tournament->format == 1) {
                    foreach ($matches as $match) {
                        try {
                            $competitor1Name = ($match->competitor_1 != null && $match->competitor_1 != 0) 
                                ? optional(User::find($match->competitor_1))->username ?? 'Unknown Player'
                                : null;
                            $competitor2Name = ($match->competitor_2 != null && $match->competitor_2 != 0) 
                                ? optional(User::find($match->competitor_2))->username ?? 'Unknown Player'
                                : null;
                            $tournamentData['teams'][] = [$competitor1Name, $competitor2Name];
                        } catch (\Exception $e) {
                            // Log the error but continue processing
                            Log::warning("Error processing match {$match->id} competitors: " . $e->getMessage());
                            $tournamentData['teams'][] = ['Unknown Player', 'Unknown Player'];
                        }
                    }
                } elseif ($tournament->format == 2) {
                    foreach ($matches as $match) {
                        try {
                            $competitor1Name = ($match->competitor_1 != null && $match->competitor_1 != 0) 
                                ? optional(Team::where(['game_id' => $tournament->game_id, 'captain' => $match->competitor_1])->first())->name ?? 'Unknown Team'
                                : null;
                            $competitor2Name = ($match->competitor_2 != null && $match->competitor_2 != 0) 
                                ? optional(Team::where(['game_id' => $tournament->game_id, 'captain' => $match->competitor_2])->first())->name ?? 'Unknown Team'
                                : null;
                            $tournamentData['teams'][] = [$competitor1Name, $competitor2Name];
                        } catch (\Exception $e) {
                            // Log the error but continue processing
                            Log::warning("Error processing match {$match->id} team competitors: " . $e->getMessage());
                            $tournamentData['teams'][] = ['Unknown Team', 'Unknown Team'];
                        }
                    }
                }
    
                // Iterate through each match and add teams and results to tournament data
                if ($tournament->bracket_format == 1) {
                    try {
                        $matches = Matches::where('tournament_id', $tournament_id)->get();
                        foreach ($matches as $match) {
                            // Add match result to the corresponding round
                            $matchResultsByRound[$match->round][] = [
                                $match->c1_score ?? 0, 
                                $match->c2_score ?? 0, 
                                $match->id
                            ];
                        }
                        // Add match results by round to the results array in the correct order
                        foreach ($matchResultsByRound as $round => $matchResults) {
                            $tournamentData['results'][] = $matchResults;
                        }
                    } catch (\Exception $e) {
                        Log::error("Error processing single elimination bracket: " . $e->getMessage());
                        // Return empty results to prevent breaking the view
                        $tournamentData['results'] = [];
                    }
                } elseif ($tournament->bracket_format == 2) {
                    try {
                        $tournamentData = [
                            'teams' => [],
                            'results' => [
                                [],
                                [],
                                []
                            ]
                        ];
                        
                        if ($tournament->format == 1) {
                            foreach ($matches as $match) {
                                try {
                                    $competitor1Name = ($match->competitor_1 != null && $match->competitor_1 != 0) 
                                        ? optional(User::find($match->competitor_1))->username ?? 'Unknown Player'
                                        : null;
                                    $competitor2Name = ($match->competitor_2 != null && $match->competitor_2 != 0) 
                                        ? optional(User::find($match->competitor_2))->username ?? 'Unknown Player'
                                        : null;
                                    $tournamentData['teams'][] = [$competitor1Name, $competitor2Name];
                                } catch (\Exception $e) {
                                    Log::warning("Error processing double elimination match {$match->id} competitors: " . $e->getMessage());
                                    $tournamentData['teams'][] = ['Unknown Player', 'Unknown Player'];
                                }
                            }
                        } elseif ($tournament->format == 2) {
                            foreach ($matches as $match) {
                                try {
                                    $competitor1Name = ($match->competitor_1 != null && $match->competitor_1 != 0) 
                                        ? optional(Team::where(['game_id' => $tournament->game_id, 'captain' => $match->competitor_1])->first())->name ?? 'Unknown Team'
                                        : null;
                                    $competitor2Name = ($match->competitor_2 != null && $match->competitor_2 != 0) 
                                        ? optional(Team::where(['game_id' => $tournament->game_id, 'captain' => $match->competitor_2])->first())->name ?? 'Unknown Team'
                                        : null;
                                    $tournamentData['teams'][] = [$competitor1Name, $competitor2Name];
                                } catch (\Exception $e) {
                                    Log::warning("Error processing double elimination match {$match->id} team competitors: " . $e->getMessage());
                                    $tournamentData['teams'][] = ['Unknown Team', 'Unknown Team'];
                                }
                            }
                        }
    
                        // Collect winner matches
                        $winnermatches = Matches::where(['tournament_id' => $tournament_id, 'match_type' => 1])
                            ->orderBy('round', 'asc')
                            ->get();
    
                        $winnerResultsByRound = [];
                        foreach ($winnermatches as $winner) {
                            $winnerResultsByRound[$winner->round][] = [
                                $winner->c1_score ?? 0, 
                                $winner->c2_score ?? 0, 
                                $winner->id
                            ];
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
                            $looserResultsByRound[$looser->round][] = [
                                $looser->c1_score ?? 0, 
                                $looser->c2_score ?? 0, 
                                $looser->id
                            ];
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
                            $finalResultsByRound[$final->round][] = [
                                $final->c1_score ?? 0, 
                                $final->c2_score ?? 0, 
                                $final->id
                            ];
                        }
    
                        // Add final results to the finals bracket
                        foreach ($finalResultsByRound as $round => $finalResults) {
                            $tournamentData['results'][2][] = $finalResults;
                        }
                    } catch (\Exception $e) {
                        Log::error("Error processing double elimination bracket: " . $e->getMessage());
                        // Ensure basic structure exists to prevent view errors
                        $tournamentData = [
                            'teams' => [],
                            'results' => [[], [], []]
                        ];
                    }
                }
    
                // Pass the tournament data and theme to the view
                return view('front_end.brackets', [
                    'tournamentData' => $tournamentData,
                    'tournament' => $tournament,
                    'theme' => $theme
                ]);
            } elseif ($tournament->bracket_format == 4) {
                try {
                    $matchModel = new Matches;
                    $data['matches'] = $matchModel->getSwissTournamentMatchs($tournament);
                    $data['participants'] = $matchModel->leaderBoard($tournament);
                    // Pass theme to the view
                    $data['theme'] = $theme;
                    return view('front_end.SwissTournament', $data);
                } catch (\Exception $e) {
                    Log::error("Error processing Swiss tournament: " . $e->getMessage());
                    return view('front_end.SwissTournament', [
                        'matches' => [],
                        'participants' => []
                    ]);
                }
            } else {
                // Handle unsupported bracket formats
                abort(404, 'Unsupported bracket format');
            }
            
        } catch (\Exception $e) {
            Log::error("Fatal error in brackets function: " . $e->getMessage());
            
            // Return a user-friendly error page or redirect
            return redirect()->back()->with('error', 'Unable to load tournament brackets. Please try again.');
        }
    }
}
