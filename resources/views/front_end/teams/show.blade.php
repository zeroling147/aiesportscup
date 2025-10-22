@extends('front_end.layout.app')

@section('content')
<div class="container mt-5 mb-5">
    <div class="row">
        <div class="col-12 mb-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('teams.index') }}">Teams</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $team->name }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card team-profile-card">
                <div class="team-profile-banner">
                    <img src="{{ getMedia($team->logo) }}" alt="{{ $team->name }}">
                </div>
                <div class="team-profile-avatar">
                    <img src="{{ getMedia($team->logo) }}" alt="{{ $team->name }}">
                </div>
                <div class="card-body text-center pt-5">
                    <h1 class="team-profile-name text-light">{{ $team->name }}</h1>
                    <div class="team-profile-game">
                        <span class="game-badge">{{ $team->game->game_name ?? 'Unknown Game' }}</span>
                    </div>
                    
                    <div class="team-profile-stats mt-4">
                        {{-- <div class="stats-item">
                            <div class="stats-value">{{ $team->members_count ?? '0' }}</div>
                            <div class="stats-label">Members</div>
                        </div> --}}
                        <div class="stats-item">
                            <div class="stats-value">{{ $team->tournaments_count ?? '0' }}</div>
                            <div class="stats-label">Tournaments</div>
                        </div>
                        <div class="stats-item">
                            <div class="stats-value">{{ $team->wins_count ?? '0' }}</div>
                            <div class="stats-label">Wins</div>
                        </div>
                    </div>
                    
                    <div class="team-profile-actions mt-4">
                        @auth
                            <a href="{{route('dashboard.teamdetails',$team->id)}}" class="btn btn-primary btn-lg w-100">
                                <i class="fas fa-envelope"></i>  Team Detail Info
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary btn-lg w-100">
                                <i class="fas fa-sign-in-alt"></i> Login to Contact
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
            
            <div class="card team-social-card mt-4">
                <div class="card-header">
                    <h5><i class="fas fa-link"></i> Connect</h5>
                </div>
                <div class="card-body">
                    <div class="social-links">
                        @if($team->discord ?? false)
                            <a href="{{ $team->discord }}" class="social-link discord">
                                <i class="fab fa-discord"></i> Discord
                            </a>
                        @endif
                        
                        @if($team->twitter ?? false)
                            <a href="{{ $team->twitter }}" class="social-link twitter">
                                <i class="fab fa-twitter"></i> Twitter
                            </a>
                        @endif
                        
                        @if($team->twitch ?? false)
                            <a href="{{ $team->twitch }}" class="social-link twitch">
                                <i class="fab fa-twitch"></i> Twitch
                            </a>
                        @endif

                        @if($team->youtube ?? false)
                            <a href="{{ $team->youtube }}" class="social-link youtube">
                                <i class="fab fa-youtube"></i> YouTube
                            </a>
                        @endif

                        @if($team->instagram ?? false)
                            <a href="{{ $team->instagram }}" class="social-link instagram">
                                <i class="fab fa-instagram"></i> Instagram
                            </a>
                        @endif

                        @if($team->facebook ?? false)
                            <a href="{{ $team->facebook }}" class="social-link facebook">
                                <i class="fab fa-facebook"></i> Facebook
                            </a>
                        @endif

                        @if($team->website ?? false)
                            <a href="{{ $team->website }}" class="social-link website">
                                <i class="fas fa-globe"></i> Website
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="card team-detail-card">
                <div class="card-header">
                    <h5><i class="fas fa-info-circle"></i> About</h5>
                </div>
                <div class="card-body">
                    <p class="text-light">{{ $team->about ?? 'No description available.' }}</p>
                </div>
            </div>
            
            <div class="card team-detail-card mt-4">
                <div class="card-header">
                    <h5><i class="fas fa-users"></i> Team Members</h5>
                </div>
                <div class="card-body">
                    <div class="team-members-list">
                        @forelse($team->members ?? [] as $member)
                            <div class="team-member-item">
                                <div class="member-avatar">
                                    <img src="{{ getMedia($member->avatar ?? '') }}" alt="{{ $member->username }}">
                                    @if($member->id == $team->captain)
                                        <div class="captain-badge">
                                            <i class="fas fa-crown"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="member-info">
                                    <div class="member-name">{{ $member->username }}</div>
                                    <div class="member-role">{{ $member->role ?? 'Member' }}</div>
                                </div>
                                <div class="member-since">
                                    Member since {{ \Carbon\Carbon::parse($member->created_at)->format('M Y') }}
                                </div>
                            </div>
                        @empty
                            <div class="alert alert-info">
                                No team members found.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
            
            <div class="card team-detail-card mt-4">
                <div class="card-header">
                    <h5><i class="fas fa-trophy"></i> Recent Tournaments</h5>
                </div>
                <div class="card-body">
                    <div class="team-tournaments">
                        @forelse($team->tournaments ?? [] as $tournament)
                            <div class="tournament-item">
                                <div class="tournament-logo">
                                    <img src="{{ getMedia($tournament->banner ?? '') }}" alt="{{ $tournament->name }}">
                                </div>
                                <div class="tournament-info">
                                    <div class="tournament-name">{{ $tournament->name }}</div>
                                    <div class="tournament-date">{{ \Carbon\Carbon::parse($tournament->start_datetime)->format('M d, Y') }}</div>
                                </div>
                                <div class="tournament-result">
                                    <span class="badge bg-success">{{ $tournament->result ?? 'Participated' }}</span>
                                </div>
                            </div>
                        @empty
                            <div class="alert alert-info">
                                No tournament history available.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection