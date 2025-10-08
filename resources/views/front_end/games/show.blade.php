@extends('front_end.layout.app')

@section('content')
<div class="container mt-5 mb-5">
    <div class="row">
        <div class="col-12 mb-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('games.index') }}">Games</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $game->game_name }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card game-detail-card">
                <div class="game-banner">
                    <img src="{{ getMedia($game->game_image) }}" class="img-fluid" alt="{{ $game->game_name }}">
                </div>
                <div class="card-body text-center">
                    <h1 class="card-title">{{ $game->game_name }}</h1>
                    <div class="game-meta mt-3">
                        <div class="meta-item">
                            <i class="fas fa-gamepad"></i>
                            <span>Game Category: <strong>{{ $game->category ?? 'General' }}</strong></span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-calendar"></i>
                            <span>Added: <strong>{{ \Carbon\Carbon::parse($game->created_at)->format('M d, Y') }}</strong></span>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('tournaments.index', ['game' => $game->game_name]) }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-trophy"></i> Find Tournaments
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="card game-detail-card">
                <div class="card-header">
                    <h5><i class="fas fa-info-circle"></i> Game Rules</h5>
                </div>
                <div class="card-body">
                    <div class="game-rules">
                        {!! $game->game_rules !!}
                    </div>
                </div>
            </div>
            
            <div class="card game-detail-card mt-4">
                <div class="card-header">
                    <h5><i class="fas fa-trophy"></i> Related Tournaments</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <a href="{{ route('tournaments.index', ['game' => $game->game_name]) }}" class="alert-link">
                            View all tournaments for {{ $game->game_name }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 