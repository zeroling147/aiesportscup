@extends('front_end.layout.app')

@section('title', $user->username . ' | Player Profile')

@section('additional-css')
<style>
    /* Custom styles for profile page */
    .hero-profile-banner {
        position: relative;
        height: 300px;
        background-image: linear-gradient(135deg, #1E2A78, #FF304F);
        background-size: cover;
        background-position: center;
        color: #fff;
        overflow: hidden;
    }
    
    .profile-hero-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.4);
        z-index: 1;
    }
    
    .profile-avatar {
        width: 150px;
        height: 150px;
        border: 5px solid #fff;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
        object-fit: cover;
        border-radius: 50%;
        z-index: 2;
        position: relative;
        margin-top: -75px;
    }
    
    .profile-header {
        padding-bottom: 10px;
        border-bottom: 2px solid #f0f0f0;
        margin-bottom: 25px;
    }
    
    .user-stats-card {
        border-radius: 15px;
        overflow: hidden;
        transition: transform 0.3s;
        height: 100%;
        background: linear-gradient(145deg, #1a1a2e, #16213e);
        border: none;
    }
    
    .user-stats-card:hover {
        transform: translateY(-5px);
    }
    
    .stat-icon {
        font-size: 2.5rem;
        color: #FF304F;
        margin-bottom: 15px;
    }
    
    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: #fff;
    }
    
    .stat-label {
        font-size: 1rem;
        color: #adb5bd;
    }
    
    .portfolio-item {
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s ease;
        height: 100%;
    }
    
    .portfolio-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    }
    
    .portfolio-image {
        height: 200px;
        position: relative;
        overflow: hidden;
    }
    
    .portfolio-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    
    .portfolio-item:hover .portfolio-image img {
        transform: scale(1.05);
    }
    
    .portfolio-video-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .play-icon {
        font-size: 3rem;
        color: white;
    }
    
    .portfolio-info {
        padding: 15px;
        background: #1a1a2e;
        color: #fff;
    }
    
    .portfolio-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 5px;
        color: #fff;
    }
    
    .portfolio-type {
        font-size: 0.9rem;
        color: #9da8b3;
        margin-bottom: 10px;
    }
    
    .portfolio-description {
        font-size: 0.9rem;
        color: #adb5bd;
    }
    
    .team-card {
        transition: transform 0.3s;
        border-radius: 15px;
        overflow: hidden;
        height: 100%;
        border: none;
        background: linear-gradient(145deg, #1a1a2e, #16213e);
    }
    
    .team-card:hover {
        transform: translateY(-5px);
    }
    
    .team-header {
        background: rgba(0, 0, 0, 0.2);
        padding: 15px;
        position: relative;
    }
    
    .team-logo1 {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
        margin-right: 15px;
        border: 3px solid #FF304F;
    }
    
    .team-name {
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 5px;
        color: #fff;
    }
    
    .achievement-item {
        padding: 10px 15px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.05);
        margin-bottom: 10px;
    }
    
    .trophy-icon {
        color: gold;
        font-size: 1.2rem;
    }
    
    .achievement-title {
        margin-bottom: 5px;
        font-weight: 600;
        color: #fff;
    }
    
    .achievement-meta {
        color: #adb5bd;
        font-size: 0.9rem;
    }
    
    .section-title {
        position: relative;
        margin-bottom: 30px;
        color: #fff;
    }
    
    .section-title::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 0;
        width: 60px;
        height: 3px;
        background: #FF304F;
    }
    
    .role-badge {
        display: inline-block;
        padding: 5px 12px;
        margin-right: 5px;
        margin-bottom: 8px;
        background: rgba(255, 48, 79, 0.15);
        color: #FF304F;
        border-radius: 20px;
        font-size: 0.85rem;
    }
    
    .social-icons a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #1a1a2e;
        color: #fff;
        margin-right: 10px;
        font-size: 1.2rem;
        transition: all 0.3s;
    }
    
    .social-icons a:hover {
        background: #FF304F;
        transform: translateY(-3px);
    }
    
    .game-tag {
        display: inline-block;
        padding: 5px 12px;
        margin-right: 5px;
        margin-bottom: 8px;
        background: rgba(255, 255, 255, 0.1);
        color: #fff;
        border-radius: 20px;
        font-size: 0.85rem;
    }
    
    body {
        background-color: #0F1123;
        color: #fff;
    }
    
    .profile-section {
        background-color: #1a1a2e;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        padding: 25px;
        margin-bottom: 30px;
    }
    
    .nav-tabs {
        border-bottom: 1px solid #2d3748;
    }
    
    .nav-tabs .nav-link {
        color: #adb5bd;
        border: none;
        padding: 12px 20px;
        font-weight: 600;
        border-radius: 0;
    }
    
    .nav-tabs .nav-link.active {
        color: #FF304F;
        background: transparent;
        border-bottom: 2px solid #FF304F;
    }
    
    .tab-content {
        padding: 20px 0;
    }
    
    .tournament-card {
        transition: transform 0.3s;
        border-radius: 15px;
        overflow: hidden;
        height: 100%;
        border: none;
        background: linear-gradient(145deg, #1a1a2e, #16213e);
    }
    
    .tournament-card:hover {
        transform: translateY(-5px);
    }
    
    .tournament-header {
        position: relative;
        height: 200px;
        overflow: hidden;
    }
    
    .tournament-banner img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    
    .tournament-card:hover .tournament-banner img {
        transform: scale(1.05);
    }
    
    .tournament-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(transparent, rgba(0, 0, 0, 0.8));
        padding: 20px 15px 15px;
    }
    
    .tournament-name {
        color: #fff;
        font-size: 1.2rem;
        font-weight: 700;
        margin: 0;
    }
    
    .tournament-info {
        padding: 20px;
        color: #fff;
    }
    
    .tournament-meta {
        color: #adb5bd;
        font-size: 0.9rem;
    }
    
    .tournament-dates {
        color: #9da8b3;
        font-size: 0.9rem;
    }
    
    .tournament-org {
        color: #9da8b3;
        font-size: 0.9rem;
    }
    
    .tournament-status .badge {
        font-size: 0.8rem;
    }
</style>
@endsection

@section('content')
<!-- Hero Banner Section -->
<div class="hero-profile-banner">
    <div class="profile-hero-overlay"></div>
    <div class="container position-relative" style="z-index: 2; height: 100%;">
        <div class="d-flex align-items-end h-100 pb-5">
            <h1 class="text-white mb-0">{{ $user->username }}</h1>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row">
        <!-- Profile Info Section -->
        <div class="col-lg-4 mb-4">
            <div class="text-center mb-4">
                <img src="{{ getMedia($user->image) }}" class="profile-avatar" alt="{{ $user->username }}">
            </div>
            
            <div class="profile-section">
                <div class="profile-header">
                    <h3 class="mb-0">{{ $user->first_name }} {{ $user->last_name }}</h3>
                    <p class="text-muted mb-0">@{{ $user->username }}</p>
                </div>
                
                <div class="mb-4">
                    <h5 class="section-title">Roles</h5>
                    <div class="mt-3">
                        @php
                            $userRoles = [
                                1 => ['name' => 'Streamer', 'icon' => 'video'],
                                2 => ['name' => 'Caster', 'icon' => 'microphone'],
                                3 => ['name' => 'Tournament Organiser', 'icon' => 'calendar-check'],
                                4 => ['name' => 'Tournament Moderator', 'icon' => 'shield'],
                                5 => ['name' => 'Content Creator', 'icon' => 'photo-video'],
                                6 => ['name' => 'Influencer', 'icon' => 'star'],
                                7 => ['name' => 'Brand/Company', 'icon' => 'building'],
                                8 => ['name' => 'Gamer', 'icon' => 'gamepad'],
                                9 => ['name' => 'Coach', 'icon' => 'chalkboard-teacher']
                            ];
                            $userTypeArray = explode(',', $user->user_type);
                        @endphp
                        
                        @foreach($userTypeArray as $roleId)
                            @if(isset($userRoles[$roleId]))
                                <span class="role-badge">
                                    <i class="fas fa-{{ $userRoles[$roleId]['icon'] }} me-1"></i>
                                    {{ $userRoles[$roleId]['name'] }}
                                </span>
                            @endif
                        @endforeach
                    </div>
                </div>
                
                <div class="mb-4">
                    <h5 class="section-title">Region</h5>
                    <p class="mt-3">
                        <i class="fas fa-globe me-2"></i>
                        {{ $user->region ? $user->region->name : 'Not specified' }}
                    </p>
                </div>
                
                {{-- <div class="mb-4">
                    <h5 class="section-title">Preferred Games</h5>
                    <div class="mt-3">
                     
                    </div>
                </div> --}}
                
                {{-- <div class="mb-4">
                    <h5 class="section-title">Social Media</h5>
                    <div class="social-icons mt-3">
                        @if($user->twitter)
                            <a href="{{ $user->twitter }}" target="_blank" title="Twitter">
                                <i class="fab fa-twitter"></i>
                            </a>
                        @endif
                        
                        @if($user->twitch)
                            <a href="{{ $user->twitch }}" target="_blank" title="Twitch">
                                <i class="fab fa-twitch"></i>
                            </a>
                        @endif
                        
                        @if($user->discord)
                            <a href="{{ $user->discord }}" target="_blank" title="Discord">
                                <i class="fab fa-discord"></i>
                            </a>
                        @endif
                        
                        @if($user->youtube)
                            <a href="{{ $user->youtube }}" target="_blank" title="YouTube">
                                <i class="fab fa-youtube"></i>
                            </a>
                        @endif
                        
                        @if(!$user->twitter && !$user->twitch && !$user->discord && !$user->youtube)
                            <p class="text-muted">No social media links available</p>
                        @endif
                    </div>
                </div> --}}
                
                <div class="mb-4">
                    <h5 class="section-title">Member Since</h5>
                    <p class="mt-3">
                        <i class="fas fa-calendar-alt me-2"></i>
                        {{ $user->created_at->format('F Y') }}
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Main Content Section -->
        <div class="col-lg-8">
            <!-- Stats Cards Row -->
            <div class="row mb-4">
                <div class="col-md-4 mb-4">
                    <div class="user-stats-card p-4 text-center">
                        <div class="stat-icon">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <div class="stat-value">{{ $user->tournaments_won }}</div>
                        <div class="stat-label">Tournaments Won</div>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="user-stats-card p-4 text-center">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-value">{{ $user->teams->count() }}</div>
                        <div class="stat-label">Teams</div>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="user-stats-card p-4 text-center">
                        <div class="stat-icon">
                            <i class="fas fa-gamepad"></i>
                        </div>
                        <div class="stat-value">{{ $user->tournaments->count() }}</div>
                        <div class="stat-label">Tournaments Joined</div>
                    </div>
                </div>
            </div>
            
            <!-- Tabs Section -->
            <div class="profile-section">
                <ul class="nav nav-tabs" id="profileTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="portfolio-tab" data-bs-toggle="tab" data-bs-target="#portfolio" type="button" role="tab" aria-controls="portfolio" aria-selected="true">Portfolio</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="teams-tab" data-bs-toggle="tab" data-bs-target="#teams" type="button" role="tab" aria-controls="teams" aria-selected="false">Teams</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tournaments-tab" data-bs-toggle="tab" data-bs-target="#tournaments" type="button" role="tab" aria-controls="tournaments" aria-selected="false">Tournaments</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="achievements-tab" data-bs-toggle="tab" data-bs-target="#achievements" type="button" role="tab" aria-controls="achievements" aria-selected="false">Achievements</button>
                    </li>
                </ul>
                
                <div class="tab-content" id="profileTabsContent">
                    <!-- Portfolio Tab -->
                    <div class="tab-pane fade show active" id="portfolio" role="tabpanel" aria-labelledby="portfolio-tab">
                        <h4 class="section-title">Portfolio</h4>
                        
                        @if($portfolios && count($portfolios) > 0)
                            <div class="row">
                                @foreach($portfolios as $portfolio)
                                    <div class="col-md-6 col-lg-4 mb-4">
                                        <div class="portfolio-item shadow">
                                            <div class="portfolio-image">
                                                @if($portfolio->media_type == 1)
                                                    <img src="{{ getMedia($portfolio->media) }}" alt="{{ $portfolio->title }}">
                                                @else
                                                    <img src="{{ getMedia($portfolio->thumbnail) }}" alt="{{ $portfolio->title }}">
                                                    <div class="portfolio-video-overlay">
                                                        <a href="{{ getMedia($portfolio->media) }}" class="play-video">
                                                            <i class="fas fa-play-circle play-icon"></i>
                                                        </a>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="portfolio-info">
                                                <h5 class="portfolio-title">{{ $portfolio->title }}</h5>
                                                <div class="portfolio-type">
                                                    <i class="fas fa-{{ $portfolio->media_type == 1 ? 'image' : 'video' }} me-1"></i>
                                                    {{ $portfolio->media_type == 1 ? 'Image' : 'Video' }}
                                                </div>
                                                <p class="portfolio-description">
                                                    {{ Str::limit($portfolio->description, 100) ?: 'No description available' }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-images text-muted" style="font-size: 3rem;"></i>
                                <h5 class="mt-3">No portfolio items yet</h5>
                                <p class="text-muted">This user hasn't added any portfolio items.</p>
                            </div>
                        @endif
                    </div>
                    
                    <!-- Teams Tab -->
                    <div class="tab-pane fade" id="teams" role="tabpanel" aria-labelledby="teams-tab">
                        <h4 class="section-title">Teams</h4>
                        
                        @if($user->teams && count($user->teams) > 0)
                            <div class="row">
                                @foreach($user->teams as $team)
                                    <div class="col-md-6 mb-4">
                                        <div class="team-card shadow">
                                            <div class="team-header d-flex align-items-center">
                                                <img src="{{ getMedia($team->logo) }}" alt="{{ $team->name }}" class="teamlogo">
                                                <div>
                                                    <h5 class="team-name">{{ $team->name }}</h5>
                                                    <p class=" mb-0">
                                                        <i class="fas fa-gamepad me-1"></i>
                                                        {{ $team->game->name ?? 'Multiple Games' }}
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="p-3">
                                                <div class="mb-3">
                                                    <p>
                                                        {{ Str::limit($team->about, 150) ?: 'No team description available' }}
                                                    </p>
                                                </div>
                                                <div class="d-flex justify-content-between">
                                                    <span class="text-muted">
                                                        <i class="fas fa-users me-1"></i>
                                                        
                                                        {{ isset($team->members) ? $team->members->count() : '0' }} Members

                                                    </span>
                                                    <a href="{{ route('teams.show', $team->id) }}" class="btn btn-sm btn-primary">
                                                        View Team
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-users text-muted" style="font-size: 3rem;"></i>
                                <h5 class="mt-3">No teams yet</h5>
                                <p class="text-muted">This user hasn't joined any teams.</p>
                            </div>
                        @endif
                    </div>
                    
                    <!-- Tournaments Tab -->
                    <div class="tab-pane fade" id="tournaments" role="tabpanel" aria-labelledby="tournaments-tab">
                        <h4 class="section-title">Tournaments</h4>
                        
                        @if($tournaments && count($tournaments) > 0)
                            <div class="row">
                                @foreach($tournaments as $tournament)
                                    <div class="col-md-6 col-lg-4 mb-4">
                                        <div class="tournament-card shadow">
                                            <div class="tournament-header">
                                                <div class="tournament-banner">
                                                    <img src="{{ getMedia($tournament->banner) }}" alt="{{ $tournament->name }}" class="img-fluid">
                                                </div>
                                                <div class="tournament-overlay">
                                                    <h5 class="tournament-name">{{ $tournament->name }}</h5>
                                                </div>
                                            </div>
                                            <div class="tournament-info">
                                                <div class="mb-3">
                                                    <div class="tournament-meta">
                                                        @if($tournament->game)
                                                            <span class="me-3">
                                                                <i class="fas fa-gamepad me-1"></i>
                                                                {{ $tournament->game->game_name }}
                                                            </span>
                                                        @endif
                                                        @if($tournament->region)
                                                            <span>
                                                                <i class="fas fa-map-marker-alt me-1"></i>
                                                                {{ $tournament->region->name }}
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <div class="tournament-dates mt-2">
                                                        <i class="fas fa-calendar-alt me-1"></i>
                                                        {{ \Carbon\Carbon::parse($tournament->dateIni)->format('M d, Y') }}
                                                        @if($tournament->dateFin)
                                                            - {{ \Carbon\Carbon::parse($tournament->dateFin)->format('M d, Y') }}
                                                        @endif
                                                    </div>
                                                    @if($tournament->organization)
                                                        <div class="tournament-org mt-2">
                                                            <i class="fas fa-building me-1"></i>
                                                            {{ $tournament->organization->name }}
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span class="tournament-status">
                                                        @if($tournament->tournament_status == 'complete')
                                                            <span class="badge bg-success">Completed</span>
                                                        @elseif($tournament->is_start)
                                                            <span class="badge bg-warning">In Progress</span>
                                                        @else
                                                            <span class="badge bg-primary">Upcoming</span>
                                                        @endif
                                                    </span>
                                                    <a href="{{ route('tournaments.show', $tournament->id) }}" class="btn btn-sm btn-primary">
                                                        View Details
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-trophy text-muted" style="font-size: 3rem;"></i>
                                <h5 class="mt-3">No tournaments yet</h5>
                                <p class="text-muted">This user hasn't joined any tournaments.</p>
                            </div>
                        @endif
                    </div>
                    
                    <!-- Achievements Tab -->
                    <div class="tab-pane fade" id="achievements" role="tabpanel" aria-labelledby="achievements-tab">
                        <h4 class="section-title">Achievements</h4>
                        
                        @if($achievements && count($achievements) > 0)
                            <div class="achievement-list">
                                @foreach($achievements as $achievement)
                                    <div class="achievement-item">
                                        <div class="d-flex align-items-center">
                                            <div class="me-3">
                                                <i class="fas fa-trophy trophy-icon"></i>
                                            </div>
                                            <div>
                                                <h5 class="achievement-title">{{ $achievement->title }}</h5>
                                                <div class="achievement-meta">
                                                    <span class="me-3">
                                                        <i class="fas fa-gamepad me-1"></i>
                                                        {{ $achievement->game->name }}
                                                    </span>
                                                    <span>
                                                        <i class="fas fa-calendar-alt me-1"></i>
                                                        {{ $achievement->date->format('M Y') }}
                                                    </span>
                                                </div>
                                                <p class="mb-0 mt-2">
                                                    {{ $achievement->description }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-trophy text-muted" style="font-size: 3rem;"></i>
                                <h5 class="mt-3">No achievements yet</h5>
                                <p class="">This user hasn't earned any achievements.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Initialize video popup lightbox if needed
    document.addEventListener('DOMContentLoaded', function() {
        const playButtons = document.querySelectorAll('.play-video');
        
        // Add your video lightbox code here if needed
        // This could be with libraries like Magnific Popup, Fancybox, etc.
    });
</script>
@endsection