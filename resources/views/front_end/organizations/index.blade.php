@extends('front_end.layout.app')

@section('content')
<!-- Hero Section with Background Image -->
<div class="hero-teams-section">
    <div class="overlay"></div>
    <div class="hero-content">
        <h1>Organizations</h1>
        <div class="search-container">
            <form action="{{ route('organizations.index') }}" method="GET">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Search organizations..." name="search" value="{{ request('search') }}">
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
        @forelse($organizations as $organization)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="team-card">
                    <div class="team-card-banner">
                        <div class="team-card-overlay"></div>
                        <img src="{{ getMedia($organization->logo) ?? asset('assets/images/default/organization.png') }}" class="team-banner-img" alt="{{ $organization->name }}">
                    </div>
                    <div class="team-card-body">
                        <div class="team-logo">
                            <img src="{{ getMedia($organization->logo) ?? asset('assets/images/default/organization.png') }}" alt="{{ $organization->name }}">
                        </div>
                        <h5 class="team-name">{{ $organization->name }}</h5>
                        <div class="team-info">
                            <span class="game-tag">Organization</span>
                            <span class="team-stats">Channels: {{ $organization->channels_count ?? 0 }}</span>
                        </div>
                        <div class="organization-description">
                            <p>{{ Str::limit($organization->description ?? 'No description available', 100) }}</p>
                        </div>
                        @if($organization->website)
                            <div class="organization-website">
                                <a href="{{ $organization->website }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-external-link-alt"></i> Visit Website
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <div class="alert alert-info">
                    No organizations found.
                </div>
            </div>
        @endforelse
    </div>

    <div class="row mt-4">
        <div class="col-12 d-flex justify-content-center">
            {{ $organizations->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection