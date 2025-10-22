
@extends('front_end.layout.app')

@section('title', 'Home')

@php
    use Illuminate\Support\Facades\Auth;

    // Get follow section settings as JSON with getvalue helper for better error handling
    $followSettingsJson = getvalue('follow_section', '{}');
    $followSettings = is_string($followSettingsJson) ? json_decode($followSettingsJson, true) : [];

    // Make sure we have a valid array even if JSON decode fails
    if (!is_array($followSettings)) {
        $followSettings = [];
    }
@endphp

@push('styles')
<style>
</style>
@endpush

@section('content')
    <!-- Hero Section with Banners -->
    @if($banners && count($banners) > 0)
        <div class="swiper hero-slider">
            <div class="swiper-wrapper">
                @foreach ($banners as $banner)
                    @if($banner && $banner->image)
                        <div class="swiper-slide">
                            <div class="hero-slide">
                                <img src="{{ getMedia($banner->image) }}" alt="{{ $banner->title ?? 'Gaming Tournament' }}" class="hero-img">
                                <div class="hero-content" @if($banner->text_color) style="color: {{ $banner->text_color }};" @endif>
                                    @if($banner->title)
                                        <h1 class="hero-title">{{ $banner->title }}</h1>
                                    @endif
                                    @if($banner->subtitle)
                                        <p class="hero-subtitle">{{ $banner->subtitle }}</p>
                                    @endif
                                    @if($banner->button_text && $banner->button_url)
                                        <div class="hero-buttons">
                                            <a href="{{ $banner->button_url }}" class="btn btn-primary btn-lg">{{ $banner->button_text }}</a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    @else
        <div class="hero-section bg-dark text-white text-center py-5">
            <div class="container">
                <h1 class="display-4 mb-4">Welcome to AI Esports Master Cup</h1>
                <p class="lead">The Ultimate Esports Tournament Platform</p>
            </div>
        </div>
    @endif

    <!-- Games Section -->
    @if($games && count($games) > 0)
        <section class="games-section py-5 bg-dark">
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center mb-5">
                        <h2 class="section-title text-white">Featured Games</h2>
                    </div>
                </div>
                <div class="row">
                    @foreach($games as $game)
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="game-card">
                                <div class="game-image-container">
                                    <img src="{{ getMedia($game->game_image) }}" class="game-image" alt="{{ $game->game_name }}">
                                </div>
                                <div class="game-info">
                                    <h5 class="game-name">{{ $game->game_name }}</h5>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Tournaments Section -->
    @if($tournaments && count($tournaments) > 0)
        <section class="tournaments-section py-5">
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center mb-5">
                        <h2 class="section-title">Latest Tournaments</h2>
                    </div>
                </div>
                <div class="row">
                    @foreach($tournaments as $tournament)
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="tournament-card">
                                @if($tournament->logo)
                                    <div class="tournament-image">
                                        <img src="{{ getMedia($tournament->logo) }}" alt="{{ $tournament->name }}">
                                    </div>
                                @endif
                                <div class="tournament-info">
                                    <h5 class="tournament-name">{{ $tournament->name }}</h5>
                                    <p class="tournament-game">{{ $tournament->game->game_name ?? 'Unknown Game' }}</p>
                                    <p class="tournament-prize">${{ number_format($tournament->prize_pool ?? 0) }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Teams Section -->
    @if($teams && count($teams) > 0)
        <section class="teams-section py-5 bg-dark">
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center mb-5">
                        <h2 class="section-title text-white">Featured Teams</h2>
                    </div>
                </div>
                <div class="row">
                    @foreach($teams as $team)
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="team-card">
                                <div class="team-logo">
                                    <img src="{{ getMedia($team->logo) }}" alt="{{ $team->name }}">
                                </div>
                                <div class="team-info">
                                    <h5 class="team-name">{{ $team->name }}</h5>
                                    <p class="team-game">{{ $team->game->game_name ?? 'Unknown Game' }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- News Section -->
    @if($blogs && count($blogs) > 0)
        <section class="news-section py-5">
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center mb-5">
                        <h2 class="section-title">Latest News</h2>
                    </div>
                </div>
                <div class="row">
                    @foreach($blogs as $blog)
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="news-card">
                                @if($blog->image)
                                    <div class="news-image">
                                        <img src="{{ $blog->image }}" alt="{{ $blog->title }}">
                                    </div>
                                @endif
                                <div class="news-content">
                                    <h5 class="news-title">{{ $blog->title }}</h5>
                                    <p class="news-excerpt">{{ Str::limit(strip_tags($blog->descriptions), 100) }}</p>
                                    <div class="news-meta">
                                        <span class="news-date">{{ $blog->created_at->format('M d, Y') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Partners Section -->
    @if($partners && count($partners) > 0)
        <section class="partners-section py-5 bg-light">
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center mb-5">
                        <h2 class="section-title">Our Partners</h2>
                    </div>
                </div>
                <div class="row">
                    @foreach($partners as $partner)
                        <div class="col-lg-2 col-md-3 col-sm-4 col-6 mb-4">
                            <div class="partner-logo">
                                <img src="{{ getMedia($partner->logo) }}" alt="{{ $partner->name }}">
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
