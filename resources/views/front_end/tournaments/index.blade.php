@extends('front_end.layout.app')

@section('content')
<!-- Hero Section with Background Image -->
<div class="hero-tournaments-section">
    <div class="overlay"></div>
    <div class="hero-content">
        <h1>Tournaments</h1>
        <div class="search-container">
            <form action="{{ route('tournaments.index') }}" method="GET">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Search tournaments..." name="search" value="{{ request('search') }}">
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
                <a href="{{ route('tournaments.index') }}" class="btn {{ !request('game') ? 'btn-primary' : 'btn-outline-primary' }}">All</a>
                @foreach($games as $game)
                    <a href="{{ route('tournaments.index', ['game' => $game->game_name, 'game_id' => $game->id]) }}" 
                       class="btn {{ request('game') == $game->game_name ? 'btn-primary' : 'btn-outline-primary' }}">
                        {{ $game->game_name }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="row">
        @forelse($tournaments as $tournament)
            <div class="col-md-4 mb-4">
                <div class="tournament-card">
                    <div class="tournament-banner">
                        <a href="{{ route('tournaments.show', $tournament->id) }}">
                            <div class="tournament-overlay"></div>
                            <img src="{{ getMedia($tournament->banner) }}" alt="{{ $tournament->name }}">
                            <div class="tournament-status">
                                <span class="status-badge upcoming">Upcoming</span>
                            </div>
                        </a>
                    </div>
                    <div class="tournament-body">
                        <h3 class="tournament-title">
                            <a href="{{ route('tournaments.show', $tournament->id) }}">{{ $tournament->name }}</a>
                        </h3>
                        <div class="tournament-info">
                            <div class="info-item">
                                <i class="fas fa-calendar"></i>
                                <span>{{ \Carbon\Carbon::parse($tournament->start_datetime)->format('Y-m-d H:i') }} UTC</span>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-globe-americas"></i>
                                <span>Allowed Regions: <strong>Asia</strong></span>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-gamepad"></i>
                                <span>Game: <strong>{{ $tournament->game->game_name ?? 'N/A' }}</strong></span>
                            </div>
                        </div>
                        <div class="tournament-organizer">
                            <div class="organizer-logo">
                                <img src="{{ getMedia($tournament->organization->logo ?? '') }}" alt="{{ $tournament->organization->name ?? 'Organizer' }}">
                            </div>
                            <div class="organizer-info">
                                <span class="organizer-label">HOSTED BY</span>
                                <span class="organizer-name">{{ $tournament->organization->name ?? 'Organization' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <div class="alert alert-info">
                    No tournaments found.
                </div>
            </div>
        @endforelse
    </div>

    <div class="row mt-4">
        <div class="col-12 d-flex justify-content-center">
            {{ $tournaments->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection 