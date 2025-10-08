@extends('front_end.layout.app')

@section('content')
<!-- Hero Section with Background Image -->
<div class="hero-teams-section">
    <div class="overlay"></div>
    <div class="hero-content">
        <h1>Users</h1>
        <div class="search-container">
            <form action="{{ route('users.index') }}" method="GET">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Search users..." name="search" value="{{ request('search') }}">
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
        @forelse($users as $user)
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="team-card">
                    <div class="team-card-banner">
                        <div class="team-card-overlay"></div>
                        <img src="{{ asset('assets/images/default/user.png') }}" class="team-banner-img" alt="{{ $user->username }}">
                    </div>
                    <div class="team-card-body">
                        <div class="team-logo">
                            <img src="{{ asset('assets/images/default/user.png') }}" alt="{{ $user->username }}">
                        </div>
                        <h5 class="team-name">{{ $user->username }}</h5>
                        <div class="team-info">
                            <span class="game-tag">User</span>
                            <span class="team-stats">Joined: {{ $user->created_at->format('M Y') }}</span>
                        </div>
                        <div class="user-stats">
                            @if($user->name)
                                <p class="user-name">{{ $user->name }}</p>
                            @endif
                            @if($user->country)
                                <p class="user-country"><i class="fas fa-map-marker-alt"></i> {{ $user->country }}</p>
                            @endif
                        </div>
                        <div class="btn btn-team-action">View Profile</div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <div class="alert alert-info">
                    No users found.
                </div>
            </div>
        @endforelse
    </div>

    <div class="row mt-4">
        <div class="col-12 d-flex justify-content-center">
            {{ $users->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection