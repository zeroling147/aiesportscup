@extends('layouts.userdashbaord')

@section('title', $tournament->name)

@section('extracsslibrary')
<link rel="stylesheet" href="{{ asset('assets/flipdown/flipdown.css') }}">
<style>
:root {
    --primary-color: #6366f1;
    --primary-dark: #4f46e5;
    --primary-gradient: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
    --secondary-gradient: linear-gradient(135deg, #1e1e2d 0%, #1a1a27 100%);
    --card-bg: #1e1e2d;
    --dark-bg: #151521;
    --border-color: rgba(255, 255, 255, 0.1);
    --card-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
    --text-primary: #ffffff;
    --text-secondary: rgba(255, 255, 255, 0.7);
    --text-muted: rgba(255, 255, 255, 0.5);
}

body {
    background: var(--dark-bg);
    color: var(--text-primary);
}

.tournament-header {
    background: var(--card-bg);
    color: var(--text-primary);
    border-radius: 0.75rem;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    box-shadow: var(--card-shadow);
    border: 1px solid var(--border-color);
}

.tournament-card {
    background: var(--card-bg);
    border-radius: 0.75rem;
    box-shadow: var(--card-shadow);
    overflow: hidden;
    border: 1px solid var(--border-color);
}

.tournament-banner {
    position: relative;
    height: 300px;
    background: var(--dark-bg);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    border-bottom: 1px solid var(--border-color);
}

.tournament-banner img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}

.tournament-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 1rem;
    padding: 1.5rem;
    background: var(--card-bg);
    border-bottom: 1px solid var(--border-color);
}

.stat-item {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 0.75rem;
    padding: 1.5rem;
    text-align: center;
    transition: all 0.3s ease;
    border: 1px solid var(--border-color);
}

.stat-item:hover {
    transform: translateY(-5px);
    background: rgba(255, 255, 255, 0.1);
}

.stat-item .text-muted {
    color: var(--text-muted) !important;
}

.tournament-info {
    padding: 2rem;
    background: var(--card-bg);
}

.tournament-tabs {
    background: var(--card-bg);
    border-radius: 0.75rem;
    margin-top: 1.5rem;
    box-shadow: var(--card-shadow);
    overflow: hidden;
    border: 1px solid var(--border-color);
}

.nav-tabs {
    background: rgba(255, 255, 255, 0.05);
    padding: 0.5rem;
    border: none;
    border-bottom: 1px solid var(--border-color);
}

.nav-tabs .nav-link {
    border: none;
    color: var(--text-secondary);
    padding: 0.75rem 1.25rem;
    font-weight: 500;
    transition: all 0.3s ease;
    border-radius: 0.5rem;
    margin: 0 0.25rem;
}

.nav-tabs .nav-link:hover {
    background: rgba(255, 255, 255, 0.1);
    color: var(--text-primary);
}

.nav-tabs .nav-link.active {
    color: var(--primary-color);
    background: rgba(99, 102, 241, 0.1);
}

.tab-content {
    padding: 1.5rem;
    background: var(--card-bg);
}

.prize-card {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 0.75rem;
    padding: 1.5rem;
    margin-bottom: 1rem;
    transition: all 0.3s ease;
    border: 1px solid var(--border-color);
}

.prize-card:hover {
    transform: translateY(-5px);
    background: rgba(255, 255, 255, 0.1);
}

.countdown-container {
    background: #1e1e2d;
    border-radius: 0.75rem;
    padding: 1.25rem 1rem;
    margin: 1rem auto;
    color: var(--text-primary);
    text-align: center;
    max-width: 450px;
}

.countdown-header {
    margin-bottom: 1.25rem;
}

.countdown-header h5 {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    color: var(--text-primary);
    font-size: 1rem;
    font-weight: 500;
    margin: 0;
}

.countdown-header h5 i {
    color: #6366f1;
}

.countdown-wrapper {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.75rem;
}

.timer-labels {
    display: flex;
    justify-content: space-between;
    width: 100%;
    max-width: 360px;
    padding: 0 0.25rem;
}

.time-label {
    color: #6c757d;
    font-size: 0.7rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    opacity: 0.7;
    flex: 1;
    text-align: center;
}

.timer-digits {
    display: flex;
    align-items: center;
    gap: 3px;
}

.digit-group {
    display: flex;
    gap: 1px;
}

.digit {
    background: #151521;
    color: #ffffff;
    font-size: 1.75rem;
    font-weight: 600;
    width: 35px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 3px;
    text-shadow: 0 0 10px rgba(255, 255, 255, 0.2);
}

.dot {
    color: #ffffff;
    font-size: 1.25rem;
    font-weight: 300;
    opacity: 0.5;
    padding: 0 2px;
    display: flex;
    align-items: center;
    height: 42px;
}

@media (max-width: 768px) {
    .countdown-container {
        padding: 1rem 0.75rem;
    }

    .digit {
        width: 32px;
        height: 38px;
        font-size: 1.5rem;
    }

    .dot {
        height: 38px;
        font-size: 1.125rem;
    }
}

@media (max-width: 480px) {
    .countdown-container {
        padding: 0.875rem 0.625rem;
    }

    .digit {
        width: 28px;
        height: 34px;
        font-size: 1.25rem;
    }

    .time-label {
        font-size: 0.65rem;
    }

    .dot {
        padding: 0 1px;
        font-size: 1rem;
        height: 34px;
    }

    .countdown-header h5 {
        font-size: 0.875rem;
    }
}

.tournament-action .btn {
    padding: 0.75rem 1.5rem;
    border-radius: 0.5rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.tournament-action .btn-primary {
    background: var(--primary-gradient);
    border: none;
    color: var(--text-primary);
}

.tournament-action .btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(99, 102, 241, 0.4);
}

.tournament-action .btn-outline-secondary {
    border: 1px solid var(--border-color);
    color: var(--text-secondary);
    background: transparent;
}

.tournament-action .btn-outline-secondary:hover {
    background: rgba(255, 255, 255, 0.1);
    color: var(--text-primary);
    border-color: var(--primary-color);
}

.badge {
    padding: 0.5rem 1rem;
    font-weight: 500;
    border-radius: 0.5rem;
}

.badge i {
    margin-right: 0.5rem;
}

.contact-icon, .format-icon {
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    margin-right: 1rem;
    background: var(--primary-gradient);
    color: var(--text-primary);
    box-shadow: 0 5px 15px rgba(99, 102, 241, 0.2);
}

.tournament-description {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 0.75rem;
    padding: 1.5rem;
    border: 1px solid var(--border-color);
}

.tab-pane {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 0.75rem;
    padding: 1.5rem;
    margin: 0.5rem;
    border: 1px solid var(--border-color);
}

.breadcrumb-item a {
    color: var(--text-secondary);
    text-decoration: none;
    transition: color 0.3s ease;
}

.breadcrumb-item a:hover {
    color: var(--text-primary);
}

.breadcrumb-item.active {
    color: var(--text-primary);
}

.btn-success {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    border: none;
    color: var(--text-primary);
}

.btn-success:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(16, 185, 129, 0.4);
}

.btn-warning {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    border: none;
    color: var(--text-primary);
}

.btn-warning:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(245, 158, 11, 0.4);
}

h1, h2, h3, h4, h5, h6 {
    color: var(--text-primary);
}

.text-muted {
    color: var(--text-muted) !important;
}

.bg-light {
    background: rgba(255, 255, 255, 0.05) !important;
}

.card {
    background: var(--card-bg);
    border: 1px solid var(--border-color);
}
</style>
@endsection

@section('main_content')
<div class="container-fluid">
    <div class="tournament-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1">{{ $tournament->name }}</h4>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}" class="text-white-50">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('dashboard.tournaments') }}" class="text-white-50">My Tournaments</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">Tournament Details</li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('dashboard.tournaments') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
                @if($tournament->user_id == Auth::id() && $tournament->is_start == 0)
                <a href="#" class="btn btn-light btn-sm edit-tournament">
                    <i class="fas fa-edit me-1"></i> Edit
                </a>
                @endif
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="tournament-card">
                <div class="row g-0">
                    <div class="col-lg-4">
                        <div class="tournament-banner">
                            <img src="{{ getMedia($tournament->banner) }}" alt="Tournament Banner">
                        </div>
                        <div class="tournament-stats">
                            <div class="stat-item">
                                <i class="fas fa-users text-primary mb-2" style="font-size: 1.5rem;"></i>
                                <div class="h4 mb-0">{{ $tournament->joined_participent }}</div>
                                <div class="text-muted">Participants</div>
                            </div>
                            <div class="stat-item">
                                <i class="fas fa-globe text-warning mb-2" style="font-size: 1.5rem;"></i>
                                <div class="h4 mb-0">{{ $tournament->region ? $tournament->region->name : 'N/A' }}</div>
                                <div class="text-muted">Region</div>
                            </div>
                            <div class="stat-item">
                                <i class="fas fa-calendar-alt text-success mb-2" style="font-size: 1.5rem;"></i>
                                <div class="h4 mb-0">{{ \Carbon\Carbon::parse($tournament->dateIni)->format('M d') }}</div>
                                <div class="text-muted">Date</div>
                            </div>
                        </div>
                        
                        @if ($tournament->is_start == 0)
                        <div class="countdown-container">
                            <div class="countdown-header">
                                <h5>
                                    <i class="fas fa-hourglass-half"></i>
                                    Tournament Starts In
                                </h5>
                            </div>
                            <div class="countdown-wrapper">
                                <div class="timer-labels">
                                    <div class="time-label">Days</div>
                                    <div class="time-label">Hours</div>
                                    <div class="time-label">Minutes</div>
                                    <div class="time-label">Seconds</div>
                                </div>
                                <div class="timer-digits">
                                    <div id="days" class="digit-group"></div>
                                    <div class="dot">.</div>
                                    <div id="hours" class="digit-group"></div>
                                    <div class="dot">.</div>
                                    <div id="minutes" class="digit-group"></div>
                                    <div class="dot">.</div>
                                    <div id="seconds" class="digit-group"></div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                    
                    <div class="col-lg-8">
                        <div class="tournament-info">
                            <div class="d-flex justify-content-between align-items-start mb-4">
                                <div>
                                    <h3 class="mb-2">
                                        <i class="fas fa-trophy text-primary me-2"></i>{{ $tournament->name }}
                                    </h3>
                                    <div class="d-flex gap-2 mb-3">
                                        <span class="badge bg-info">
                                            <i class="fas fa-gamepad"></i> {{ $tournament->game->name ?? 'Game' }}
                                        </span>
                                        <span class="badge bg-success">
                                            <i class="fas fa-users"></i> {{ $tournament->joined_participent }}/{{ $tournament->registration_participant_limit }}
                                        </span>
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-calendar"></i> {{ $tournament->dateIni }}
                                        </span>
                                    </div>
                                </div>
                                <div>
                                    @if ($tournament->is_start == 1)
                                    <span class="badge bg-success"><i class="fas fa-play-circle"></i> Active</span>
                                    @else
                                    <span class="badge bg-warning text-dark"><i class="fas fa-hourglass-half"></i> Upcoming</span>
                                    @endif
                                </div>
                            </div>

                            <div class="tournament-action mb-4">
                                <div class="d-flex gap-2">
                                    <a class="btn btn-primary" href="{{url('dashboard/tournament-detail')}}/{{$tournament->id}}">
                                        <i class="fas fa-info-circle me-1"></i> Overview
                                    </a>
                                    <a class="btn btn-outline-secondary" href="{{url('dashboard/tournament-detail_participants')}}/{{$tournament->id}}">
                                        <i class="fas fa-users me-1"></i> Participants
                                    </a>
                                    <a class="btn btn-outline-secondary" href="{{ route('dashboard.tournament.detail.brackets',$tournament->id) }}">
                                        <i class="fas fa-sitemap me-1"></i> Brackets
                                    </a>
                                </div>
                            </div>

                            <div class="tournament-description mb-4">
                                <h5 class="mb-3"><i class="fas fa-info-circle text-primary me-2"></i>About the Tournament</h5>
                                <div class="bg-light rounded p-3">
                                    {!! $tournament->description !!}
                                </div>
                            </div>

                            @if($tournament->user_id == Auth::id())
                            <div class="tournament-controls">
                                <h5 class="mb-3"><i class="fas fa-cogs text-primary me-2"></i>Tournament Management</h5>
                                <div class="d-flex gap-2">
                                    @if ($tournament->is_start == 0)
                                    <button class="btn btn-success start_tournament">
                                        <i class="fas fa-play-circle me-1"></i> Start Tournament
                                    </button>
                                    @endif
                                </div>
                            </div>
                            @else
                            <div class="tournament-join mt-4">
                                @if ($is_joined)
                                <button class="btn btn-success btn-lg">
                                    <i class="fas fa-check-circle me-1"></i> Already Joined
                                </button>
                                @else
                                    @if ($tournament->registration_participant_limit > $tournament->joined_participent && $tournament->is_start == 0)
                                        @if ($is_able_to_join)
                                        <button class="btn btn-primary btn-lg join_tournament" data-tournament_id="{{ $tournament->id }}">
                                            <i class="fas fa-user-plus me-1"></i> Join Tournament
                                        </button>
                                        @else
                                        <button class="btn btn-warning btn-lg" disabled>
                                            <i class="fas fa-exclamation-triangle me-1"></i> Not in your region
                                        </button>
                                        @endif
                                    @else
                                    <button class="btn btn-secondary btn-lg" disabled>
                                        <i class="fas fa-ban me-1"></i> Participant Limit Reached
                                    </button>
                                    @endif
                                @endif
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="tournament-tabs mt-4">
                <ul class="nav nav-tabs" id="tournamentTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="rules-tab" data-bs-toggle="tab" href="#rules" role="tab">
                            <i class="fas fa-gavel me-1"></i> Rules
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="prizes-tab" data-bs-toggle="tab" href="#prizes" role="tab">
                            <i class="fas fa-award me-1"></i> Prizes
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="schedule-tab" data-bs-toggle="tab" href="#schedule" role="tab">
                            <i class="fas fa-calendar-day me-1"></i> Schedule
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="contact-tab" data-bs-toggle="tab" href="#contact" role="tab">
                            <i class="fas fa-address-card me-1"></i> Contact
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="format-tab" data-bs-toggle="tab" href="#format" role="tab">
                            <i class="fas fa-dice-d6 me-1"></i> Format
                        </a>
                    </li>
                </ul>

                <div class="tab-content" id="tournamentTabContent">
                    <div class="tab-pane fade show active" id="rules" role="tabpanel">
                        <div class="p-4">
                            <h5 class="mb-3">Tournament Rules</h5>
                            <div class="bg-light rounded p-3">
                                {!! $tournament->rules !!}
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="prizes" role="tabpanel">
                        <div class="p-4">
                            <h5 class="mb-4">Prize Pool</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="prize-card">
                                        <div class="d-flex align-items-center">
                                            <div class="prize-icon bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                                                <i class="fas fa-trophy" style="font-size: 1.5rem;"></i>
                                            </div>
                                            <div>
                                                <h6 class="text-muted mb-1">First Place</h6>
                                                <h4 class="mb-0">{{ $tournament->first_prize }}</h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="prize-card">
                                        <div class="d-flex align-items-center">
                                            <div class="prize-icon bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                                                <i class="fas fa-medal" style="font-size: 1.5rem;"></i>
                                            </div>
                                            <div>
                                                <h6 class="text-muted mb-1">Second Place</h6>
                                                <h4 class="mb-0">{{ $tournament->second_prize }}</h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="schedule" role="tabpanel">
                        <div class="p-4">
                            <h5 class="mb-3">Tournament Schedule</h5>
                            <div class="bg-light rounded p-3">
                                {!! $tournament->schedule !!}
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="contact" role="tabpanel">
                        <div class="p-4">
                            <h5 class="mb-4">Contact Information</h5>
                            @php
                                $contactOptions = [
                                    1 => 'Facebook', 2 => 'Twitch', 3 => 'Instagram', 4 => 'Youtube',
                                    5 => 'Discord', 6 => 'Twitter', 7 => 'Email', 8 => 'Curse Voice',
                                    9 => 'Teamspeak', 10 => 'Custom'
                                ];
                                $contactIcons = [
                                    1 => 'fab fa-facebook', 2 => 'fab fa-twitch', 3 => 'fab fa-instagram', 4 => 'fab fa-youtube',
                                    5 => 'fab fa-discord', 6 => 'fab fa-twitter', 7 => 'fas fa-envelope', 8 => 'fas fa-headset',
                                    9 => 'fas fa-microphone', 10 => 'fas fa-link'
                                ];
                            @endphp
                            
                            @if($tournament->contacts && $tournament->contacts->count() > 0)
                                {{-- Display multiple contact options from new table --}}
                                @foreach($tournament->contacts as $contact)
                                    <div class="bg-light rounded p-4 mb-3">
                                        <div class="d-flex align-items-center">
                                            <div class="contact-icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                                <i class="{{ $contactIcons[$contact->contact_option] ?? 'fas fa-question-circle' }}" style="font-size: 1.25rem;"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-1">{{ $contactOptions[$contact->contact_option] ?? 'N/A' }}</h6>
                                                <p class="mb-0 text-break">
                                                    @if(in_array($contact->contact_option, [7])) {{-- Email --}}
                                                        <a href="mailto:{{ $contact->contact_value }}">{{ $contact->contact_value }}</a>
                                                    @elseif(in_array($contact->contact_option, [1, 2, 3, 4, 6])) {{-- Social media --}}
                                                        <a href="{{ $contact->contact_value }}" target="_blank">{{ $contact->contact_value }}</a>
                                                    @else
                                                        {{ $contact->contact_value }}
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                {{-- Fallback to old single contact option --}}
                                @if($tournament->contact_option && $tournament->contact_value)
                                    <div class="bg-light rounded p-4">
                                        <div class="d-flex align-items-center">
                                            <div class="contact-icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                                <i class="{{ $contactIcons[$tournament->contact_option] ?? 'fas fa-question-circle' }}" style="font-size: 1.25rem;"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-1">{{ $contactOptions[$tournament->contact_option] ?? 'N/A' }}</h6>
                                                <p class="mb-0 text-break">
                                                    @if($tournament->contact_option == 7) {{-- Email --}}
                                                        <a href="mailto:{{ $tournament->contact_value }}">{{ $tournament->contact_value }}</a>
                                                    @elseif(in_array($tournament->contact_option, [1, 2, 3, 4, 6])) {{-- Social media --}}
                                                        <a href="{{ $tournament->contact_value }}" target="_blank">{{ $tournament->contact_value }}</a>
                                                    @else
                                                        {{ $tournament->contact_value }}
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="bg-light rounded p-4">
                                        <p class="mb-0 text-muted">No contact information available.</p>
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>

                    <div class="tab-pane fade" id="format" role="tabpanel">
                        <div class="p-4">
                            <h5 class="mb-4">Tournament Format</h5>
                            @php
                                $format = [1 => '1 VS 1', 2 => 'Team Vs Team'];
                                $formatIcons = [1 => 'fas fa-user-vs-user', 2 => 'fas fa-users'];
                            @endphp
                            <div class="bg-light rounded p-4">
                                <div class="d-flex align-items-center">
                                    <div class="format-icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                        <i class="fas fa-gamepad" style="font-size: 1.25rem;"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1">Match Format</h6>
                                        <h4 class="mb-0">{{ $format[$tournament->format] ?? 'Unknown' }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('extraJs')
<script>
document.addEventListener('DOMContentLoaded', () => {
    let hasShownCompletionMessage = false;

    function updateTimer() {
        let tournamentTime = new Date("{{ formatUserSpecificTime($tournament->start_datetime) }}");
        let now = new Date();
        let diff = tournamentTime - now;

        if (diff <= 0) {
            // Hide the countdown container
            $('.countdown-container').hide();
            $('#start_tournament').show();

            // Show completion message only once
            if (!hasShownCompletionMessage) {
                hasShownCompletionMessage = true;
                Swal.fire({
                    icon: 'success',
                    title: 'Time Completed',
                    text: "Tournament time is completed. Please start the tournament.",
                    confirmButtonText: 'OK',
                    allowOutsideClick: false,
                    allowEscapeKey: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Scroll to the start tournament button
                        const startButton = document.querySelector('.start_tournament');
                        if (startButton) {
                            startButton.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            startButton.classList.add('btn-pulse');
                        }
                    }
                });
            }
            return;
        }

        let days = Math.floor(diff / (1000 * 60 * 60 * 24));
        let hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        let minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        let seconds = Math.floor((diff % (1000 * 60)) / 1000);

        // Pad with zeros
        days = String(days).padStart(2, '0');
        hours = String(hours).padStart(2, '0');
        minutes = String(minutes).padStart(2, '0');
        seconds = String(seconds).padStart(2, '0');

        // Update DOM with horizontally arranged digits
        document.getElementById('days').innerHTML = days.split('').map(digit => 
            `<div class="digit">${digit}</div>`).join('');
        document.getElementById('hours').innerHTML = hours.split('').map(digit => 
            `<div class="digit">${digit}</div>`).join('');
        document.getElementById('minutes').innerHTML = minutes.split('').map(digit => 
            `<div class="digit">${digit}</div>`).join('');
        document.getElementById('seconds').innerHTML = seconds.split('').map(digit => 
            `<div class="digit">${digit}</div>`).join('');
    }

    // Add pulse animation style
    const style = document.createElement('style');
    style.textContent = `
        .btn-pulse {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(25, 135, 84, 0.7);
            }
            70% {
                box-shadow: 0 0 0 10px rgba(25, 135, 84, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(25, 135, 84, 0);
            }
        }
    `;
    document.head.appendChild(style);

    // Update immediately and then every second
    updateTimer();
    setInterval(updateTimer, 1000);

    // Join tournament button
    $('.join_tournament').click(function() {
        const tournamentId = $(this).data('tournament_id');
        
        // Show loading state
        let btn = $(this);
        let originalText = btn.html();
        btn.html('<i class="fas fa-spinner fa-spin"></i> Processing...').prop('disabled', true);
        
        $.ajax({
            method: 'POST',
            url: "{{ route('webapi.join-tournament') }}",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: { tournament_id: tournamentId },
            success: function(res) {
                if (res.status == 200) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: res.message,
                        showConfirmButton: true
                    }).then(() => window.location.reload());
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: res.message,
                        showConfirmButton: true
                    });
                    btn.html(originalText).prop('disabled', false);
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Server Error',
                    text: 'An error occurred. Please try again.',
                    showConfirmButton: true
                });
                btn.html(originalText).prop('disabled', false);
            }
        });
    });

    // Start tournament button
    $('.start_tournament').click(function() {
        const tournamentId = {{ $tournament->id }};
        
        Swal.fire({
            title: '<i class="fas fa-play-circle me-2"></i> Start Tournament',
            text: 'Are you sure you want to start this tournament? This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: '<i class="fas fa-check-circle"></i> Yes, start now',
            cancelButtonText: '<i class="fas fa-times-circle"></i> Cancel',
            confirmButtonColor: '#198754',
            cancelButtonColor: '#6c757d'
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading state
                let btn = $(this);
                let originalText = btn.html();
                btn.html('<i class="fas fa-spinner fa-spin"></i> Processing...').prop('disabled', true);
                
                $.ajax({
                    type: 'POST',
                    url: "{{ route('webapi.startTournament') }}",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: { tournament_id: tournamentId },
                    success: function(res) {
                        if (res.status == 200) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Tournament Started',
                                text: res.message,
                                showConfirmButton: true
                            }).then(() => location.reload());
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: res.message,
                                showConfirmButton: true
                            });
                            btn.html(originalText).prop('disabled', false);
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Server Error',
                            text: 'Something went wrong. Please try again.',
                            showConfirmButton: true
                        });
                        btn.html(originalText).prop('disabled', false);
                    }
                });
            }
        });
    });

    // Edit tournament button
    $('.edit-tournament').click(function(e) {
        e.preventDefault();
        window.location.href = "/dashboard/edit-tournament/{{ $tournament->id }}";
    });

    // Invite participants button (placeholder functionality)
    $('#inviteParticipants').click(function() {
        Swal.fire({
            title: '<i class="fas fa-user-plus me-2"></i> Invite Participants',
            html: `
                <div class="mb-3">
                    <label for="invite-emails" class="form-label">Email Addresses (comma separated)</label>
                    <textarea id="invite-emails" class="form-control" rows="3" placeholder="email1@example.com, email2@example.com"></textarea>
                </div>
                <div class="mb-3">
                    <label for="invite-message" class="form-label">Invitation Message</label>
                    <textarea id="invite-message" class="form-control" rows="3" placeholder="Join my tournament!"></textarea>
                </div>
            `,
            showCancelButton: true,
            confirmButtonText: '<i class="fas fa-paper-plane"></i> Send Invitations',
            cancelButtonText: '<i class="fas fa-times-circle"></i> Cancel',
            confirmButtonColor: '#0d6efd',
            cancelButtonColor: '#6c757d',
            preConfirm: () => {
                const emails = document.getElementById('invite-emails').value;
                if (!emails) {
                    Swal.showValidationMessage('Please enter at least one email address');
                    return false;
                }
                return {
                    emails: emails,
                    message: document.getElementById('invite-message').value
                };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Placeholder success message - would normally send to API
                Swal.fire({
                    icon: 'success',
                    title: 'Invitations Sent',
                    text: 'Your invitations have been sent successfully!',
                    showConfirmButton: true
                });
            }
        });
    });

    // Send announcement button (placeholder functionality)
    $('#sendAnnouncement').click(function() {
        Swal.fire({
            title: '<i class="fas fa-bullhorn me-2"></i> Send Announcement',
            input: 'textarea',
            inputLabel: 'Message to all participants',
            inputPlaceholder: 'Type your announcement here...',
            showCancelButton: true,
            confirmButtonText: '<i class="fas fa-paper-plane"></i> Send',
            cancelButtonText: '<i class="fas fa-times-circle"></i> Cancel',
            confirmButtonColor: '#0d6efd',
            cancelButtonColor: '#6c757d',
            preConfirm: (message) => {
                if (!message) {
                    Swal.showValidationMessage('Please enter a message');
                    return false;
                }
                return message;
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Placeholder success message - would normally send to API
                Swal.fire({
                    icon: 'success',
                    title: 'Announcement Sent',
                    text: 'Your announcement has been sent to all participants',
                    showConfirmButton: true
                });
            }
        });
    });
});
</script>
@endsection