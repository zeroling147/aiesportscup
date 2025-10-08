@extends('front_end.layout.app')

@section('content')
<!-- Hero Section with Background Image -->
<div class="hero-games-section">
    <div class="overlay"></div>
    <div class="hero-content">
        <h1>Games</h1>
        <div class="search-container">
            <form action="{{ route('games.index') }}" method="GET">
                <div class="input-group">
                    <input type="text" class="form-control bg-white" placeholder="Search games..." name="search" value="{{ request('search') }}">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="container mt-5 mb-5">
    <div class="row">
        @forelse($games as $game)
            <div class="col-lg-2 col-md-3 col-sm-4 col-6 mb-4">
                <div class="card game-card">
                    <div class="game-image-container">
                        <img src="{{ getMedia($game->game_image) }}" class="card-img-top game-image" alt="{{ $game->game_name }}">
                    </div>
                    <div class="card-body text-center p-2">
                        <a href="{{ route('games.show', $game->id) }}" class="game-name">{{ $game->game_name }}</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <div class="alert alert-info">
                    No games found.
                </div>
            </div>
        @endforelse
    </div>

    <div class="row mt-4">
        <div class="col-12 d-flex justify-content-center">
            {{ $games->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection 