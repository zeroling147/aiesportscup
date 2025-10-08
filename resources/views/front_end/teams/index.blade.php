@extends('front_end.layout.app')

@section('content')
<!-- Hero Section with Background Image -->
<div class="hero-teams-section">
    <div class="overlay"></div>
    <div class="hero-content">
        <h1>Teams</h1>
        <div class="search-container">
            <form action="{{ route('teams.index') }}" method="GET">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Search teams..." name="search" value="{{ request('search') }}">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="container mt-5 mb-5">
    <!-- Game filter buttons -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="game-filter-buttons">
                <a href="{{ route('teams.index') }}" class="btn {{ !request('game') ? 'btn-primary' : 'btn-outline-primary' }}">All</a>
                @foreach($games as $game)
                    <a href="{{ route('teams.index', ['game' => $game->game_name]) }}" 
                       class="btn {{ request('game') == $game->game_name ? 'btn-primary' : 'btn-outline-primary' }}">
                        {{ $game->game_name }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="row">
        @forelse($teams as $team)
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="team-card">
                    <div class="team-card-banner">
                        <div class="team-card-overlay"></div>
                        <img src="{{ getMedia($team->logo) }}" class="team-banner-img" alt="{{ $team->name }}">
                    </div>
                    <div class="team-card-body">
                        <div class="team-logo">
                            <img src="{{ getMedia($team->logo) }}" alt="{{ $team->name }}">
                        </div>
                        <h5 class="team-name">{{ $team->name }}</h5>
                        <div class="team-info">
                            <span class="game-tag">{{ $team->game->game_name ?? 'Unknown Game' }}</span>
                            <span class="team-stats">Members: {{ $team->members_count ?? 0 }}</span>
                        </div>
                        <a href="{{ route('teams.show', $team->id) }}" class="btn btn-team-action">View Details</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <div class="alert alert-info">
                    No teams found.
                </div>
            </div>
        @endforelse
    </div>

    <div class="row mt-4">
        <div class="col-12 d-flex justify-content-center">
            {{ $teams->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection