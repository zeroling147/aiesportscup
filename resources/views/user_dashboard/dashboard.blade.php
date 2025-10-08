@extends('layouts.userdashbaord')

@section('title', __('User Dashboard'))


@section('main_content')
<div class="container-fluid user-dashboard-container">
    <!-- Welcome Section -->
    <div class="welcome-section mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h2>{{ __('Welcome back') }}, {{ auth()->user()->name ?? 'User' }}</h2>
                <p class="text-muted">{{ __('Manage your tournaments, teams, and portfolio from this dashboard') }}</p>
            </div>
            <div class="col-md-4 text-end">
            
            </div>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="row stats-container">
        <!-- My Teams Card -->
        <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
            <div class="stat-card-modern">
                <div class="stat-card-icon bg-primary-soft">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-card-info">
                    <h3 class="stat-value">{{ $my_teams_count ?? 0 }}</h3>
                    <p class="stat-label">{{ __('My Teams') }}</p>
                </div>
                <div class="stat-card-progress">
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 65%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- My Tournaments Card -->
        <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
            <div class="stat-card-modern">
                <div class="stat-card-icon bg-success-soft">
                    <i class="fas fa-trophy"></i>
                </div>
                <div class="stat-card-info">
                    <h3 class="stat-value">{{ $my_tournaments_count ?? 0 }}</h3>
                    <p class="stat-label">{{ __('My Tournaments') }}</p>
                </div>
                <div class="stat-card-progress">
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 78%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Wallet Balance Card -->
        <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
            <div class="stat-card-modern">
                <div class="stat-card-icon bg-info-soft">
                    <i class="fas fa-credit-card"></i>
                </div>
                <div class="stat-card-info">
                    <h3 class="stat-value">{{ number_format($wallet_balance ?? 0, 2) }}</h3>
                    <p class="stat-label">{{ __('Wallet Balance') }}</p>
                </div>
                <div class="stat-card-progress">
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 60%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Organizations Card -->
        <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
            <div class="stat-card-modern">
                <div class="stat-card-icon bg-purple-soft">
                    <i class="fas fa-building"></i>
                </div>
                <div class="stat-card-info">
                    <h3 class="stat-value">{{ $my_organizations_count ?? 0 }}</h3>
                    <p class="stat-label">{{ __('Organizations') }}</p>
                </div>
                <div class="stat-card-progress">
                    <div class="progress">
                        <div class="progress-bar bg-purple" style="width: 72%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Cards -->
    <div class="row">
        <!-- Upcoming Tournaments -->
        <div class="col-lg-8 mb-4">
            <div class="dashboard-card">
                <div class="dashboard-card-header d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-calendar me-2"></i>
                        <span>{{ __('Upcoming Tournaments') }}</span>
                    </div>
                    <a href="{{ route('dashboard.tournaments') }}" class="btn btn-primary">
                        <i class="fas fa-list me-1"></i> {{ __('View All') }}
                    </a>
                </div>
                <div class="dashboard-card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>{{ __('Tournament') }}</th>
                                    <th>{{ __('Game') }}</th>
                                    <th>{{ __('Start Date') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th>{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($upcoming_tournaments) && count($upcoming_tournaments) > 0)
                                    @foreach($upcoming_tournaments as $tournament)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="tournament-icon me-3">
                                                    <img src="{{ getMedia($tournament->banner) }}" alt="{{ $tournament->title }}" class="rounded" style="width: 40px; height: 40px; object-fit: cover;">
                                                </div>
                                                <div class="tournament-info">
                                                    <h6 class="mb-0">{{ substr($tournament->name, 0, 20) . (strlen($tournament->name) > 20 ? '...' : '') }}</h6>

                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $tournament->game->game_name ?? 'EA Sports' }}</td>
                                        <td>{{ $tournament->dateIni ? date('d M Y', strtotime($tournament->dateIni)) : 'N/A' }}</td>
                                        <td>
                                            <span class="badge bg-light text-primary rounded-pill px-3">{{ ucfirst($tournament->tournament_status ?? 'Incomplete') }}</span>
                                        </td>
                                        <td>
                                            <a href="{{ route('dashboard.tournament.detail', $tournament->id) }}" class="btn btn-info btn-sm rounded-circle">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="5" class="text-center py-4">{{ __('No upcoming tournaments found.') }}</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="col-lg-4 mb-4">
            <div class="dashboard-card">
                <div class="dashboard-card-header">
                    <h5><i class="fas fa-history me-2"></i>{{ __('Recent Activities') }}</h5>
                </div>
                <div class="dashboard-card-body p-0">
                    <div class="activity-timeline">
                        @if(isset($recent_activities) && count($recent_activities) > 0)
                            @foreach($recent_activities as $activity)
                            <div class="activity-item">
                                <div class="activity-icon bg-{{ $activity->type_class ?? 'primary' }}-soft">
                                    <i class="fas fa-{{ $activity->icon ?? 'bell' }}"></i>
                                </div>
                                <div class="activity-content">
                                    <p class="mb-1">{{ $activity->description }}</p>
                                    <small class="text-muted">{{ $activity->created_at->diffForHumans() }}</small>
                                </div>
                            </div>
                            @endforeach
                        @else
                            <div class="activity-item">
                                <div class="activity-content text-center py-4">
                                    <p class="mb-0">{{ __('No recent activities found.') }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- My Teams -->
        <div class="col-lg-6 mb-4">
            <div class="dashboard-card">
                <div class="dashboard-card-header">
                    <h5><i class="fas fa-users me-2"></i>{{ __('My Teams') }}</h5>
                    <div class="dashboard-card-tools">
                        <a href="{{ route('dashboard.myteams') }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-plus me-1"></i> {{ __('Manage Teams') }}
                        </a>
                    </div>
                </div>
                <div class="dashboard-card-body">
                    <div class="team-cards">
                        @if(isset($my_teams) && count($my_teams) > 0)
                            <div class="row">
                                @foreach($my_teams as $team)
                                <div class="col-md-6 mb-3">
                                    <div class="team-card">
                                        <div class="team-logo">
                                            <img src="{{ asset($team->logo ?? 'assets/images/default/team.png') }}" alt="{{ $team->name }}">
                                        </div>
                                        <div class="team-info">
                                            <h5 class="team-name">{{ $team->name }}</h5>
                                            <p class="team-members">{{ $team->members_count ?? 0 }} {{ __('Members') }}</p>
                                            <a href="{{ route('dashboard.teamdetails', $team->id) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i> {{ __('View') }}</a>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-4">
                                <p class="mb-3">{{ __('You have not created any teams yet.') }}</p>
                                <a href="{{ route('dashboard.myteams') }}" class="btn btn-primary">
                                    <i class="fas fa-plus me-1"></i> {{ __('My Teams') }}
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- My Portfolio -->
        <div class="col-lg-6 mb-4">
            <div class="dashboard-card">
                <div class="dashboard-card-header">
                    <h5><i class="fas fa-folder-open me-2"></i>{{ __('My Portfolio') }}</h5>
                    <div class="dashboard-card-tools">
                        <a href="{{ route('dashboard.portfolios') }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-pencil-alt me-1"></i> {{ __('Manage Portfolio') }}
                        </a>
                    </div>
                </div>
                <div class="dashboard-card-body">
                    @if(isset($portfolio_items) && count($portfolio_items) > 0)
                        <div class="portfolio-items">
                            <div class="row">
                                @foreach($portfolio_items as $item)
                                <div class="col-md-6 mb-3">
                                    <div class="portfolio-item">
                                        <img src="{{ getMedia($item->media) }}" alt="{{ $item->title }}" class="img-fluid">
                                        <div class="portfolio-overlay">
                                            <h5>{{ $item->title }}</h5>
                                            <p>{{ $item->description }}</p>
                                            <a href="{{ route('dashboard.editportfolio', $item->id) }}" class="btn btn-sm btn-light">{{ __('Edit') }}</a>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <p class="mb-3">{{ __('Your portfolio is empty.') }}</p>
                            <a href="{{ route('dashboard.portfolios') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i> {{ __('Add Portfolio Item') }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('extraJs')
<script>
    // Set current date
    document.getElementById('currentDate').textContent = new Date().toLocaleDateString('en-US', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
</script>
@endsection
