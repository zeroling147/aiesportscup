@extends('front_end.layout.app')

@section('content')
<!-- Hero Section with Background Image -->
<div class="hero-teams-section">
    <div class="overlay"></div>
    <div class="hero-content">
        <h1>Channels</h1>
        <div class="search-container">
            <form action="{{ route('channels.index') }}" method="GET">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Search channels..." name="search" value="{{ request('search') }}">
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
        @forelse($channels as $channel)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="team-card">
                    <div class="team-card-banner">
                        <div class="team-card-overlay"></div>
                        <img src="{{ asset('assets/images/default/channel.png') }}" class="team-banner-img" alt="{{ $channel->name }}">
                    </div>
                    <div class="team-card-body">
                        <div class="team-logo">
                            <img src="{{ asset('assets/images/default/channel.png') }}" alt="{{ $channel->name }}">
                        </div>
                        <h5 class="team-name">{{ $channel->name }}</h5>
                        <div class="team-info">
                            <span class="game-tag">{{ $channel->organization->name ?? 'No Organization' }}</span>
                            <span class="team-stats">Status: {{ $channel->status ? 'Active' : 'Inactive' }}</span>
                        </div>
                        <div class="channel-description">
                            <p>{{ Str::limit($channel->description ?? 'No description available', 100) }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <div class="alert alert-info">
                    No channels found.
                </div>
            </div>
        @endforelse
    </div>

    <div class="row mt-4">
        <div class="col-12 d-flex justify-content-center">
            {{ $channels->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection