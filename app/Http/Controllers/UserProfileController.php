<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Portfolio;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\TournamentUser;
use Illuminate\Http\Request;

class UserProfileController extends Controller
{
    /**
     * Display the user profile page
     *
     * @param string $username
     * @return \Illuminate\View\View
     */
    public function show($username)
    {
        // Find the user by username
        $user = User::where('username', $username)->firstOrFail();
        
        // Get user's portfolio items
        $portfolios = Portfolio::where('user_id', $user->id)->get();
        
        // Get user's joined tournaments
        $tournamentIds = TournamentUser::where('user_id', $user->id)->pluck('tournament_id')->toArray();
        $tournaments = Tournament::with(['region', 'organization', 'game'])
            ->whereIn('id', $tournamentIds)
            ->orderBy('created_at', 'desc')
            ->get();
        
        // You can add an achievements model/data if needed
        $achievements = collect(); // Empty collection for now
        
        // Pass data to the view
        return view('front_end.user-profile', compact('user', 'portfolios', 'achievements', 'tournaments'));
    }
}