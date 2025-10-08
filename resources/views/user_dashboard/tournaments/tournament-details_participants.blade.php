@extends('layouts.userdashbaord')

@section('title', __('Tournament Participants'))

@section('extracsslibrary')
<style>
    .badge-role {
        padding: 4px 8px;
        background-color: #394150;
        border-radius: 4px;
        font-size: 0.8rem;
        font-weight: 500;
        color: #fff;
    }
    .img-circle {
        border-radius: 50%;
    }
    .action-btns .btn {
        margin-right: 6px;
    }
    .info-label {
        font-weight: 600;
    }
    .user-table td img {
        max-width: 50px;
        border-radius: 50%;
    }
    .highlight-box {
        background: #2d3348;
        border: 1px solid #3e455a;
        border-radius: 8px;
        padding: 15px;
        margin-top: 20px;
        color: #fff;
    }
    .highlight-box h5 {
        font-weight: 600;
    }
</style>
@endsection

@section('main_content')
<!-- Main Container -->
<div class="container-fluid">
    <!-- Breadcrumb -->
    <div class="row">
        <div class="col-12">
            <div class="card bg-light-info shadow-none position-relative overflow-hidden mb-4">
                <div class="card-body px-4 py-3">
                    <div class="row align-items-center">
                        <div class="col-lg-5 align-self-center">
                            <h4 class="card-title fw-semibold mb-1">Tournaments Management</h4>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb m-0 p-0">
                                    <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}" class="text-muted">Dashboard</a></li>
                                    <li class="breadcrumb-item"><a href="{{ route('dashboard.tournaments') }}" class="text-muted">My Tournaments</a></li>
                                    <li class="breadcrumb-item"><a href="{{ url('dashboard/tournament-detail') }}/{{ $tournament->id }}" class="text-muted">{{ $tournament->name }}</a></li>
                                    <li class="breadcrumb-item text-muted active" aria-current="page">Participants</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="col-lg-7 align-self-center">
                            <div class="text-end">
                                <div class="d-flex justify-content-end">
                                    <a href="{{ url('dashboard/tournament-detail') }}/{{ $tournament->id }}" class="btn btn-light btn-sm me-2">
                                        <i class="fas fa-arrow-left"></i> Back to Details
                                    </a>
                                    @if($tournament->user_id == Auth::id() && $tournament->is_start == 0)
                                    {{-- <button class="btn btn-primary btn-sm" id="inviteParticipants">
                                        <i class="fas fa-user-plus"></i> Invite Participants
                                    </button> --}}
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header pb-2 d-flex justify-content-between align-items-center bg-gradient-primary text-white">
                    <h4 class="fs-20 mb-0">
                        <i class="fas fa-users me-2"></i>
                        {{ $tournament->format == 1 ? 'Tournament Participants' : 'Tournament Teams' }}
                    </h4>
                </div>
                <div class="card-body pt-4">
                    <meta name="csrf-token" content="{{ csrf_token() }}">

                    <div class="tournament-action mb-4">
                        <div class="btn-tournament-nav d-flex flex-wrap gap-2">
                            <a class="btn btn-sm btn-outline-secondary" href="{{ url('dashboard/tournament-detail') }}/{{ $tournament->id }}">
                                <i class="fas fa-info-circle me-1"></i> Overview
                            </a>
                            <a class="btn btn-sm btn-primary" href="{{ url('dashboard/tournament-detail_participants') }}/{{ $tournament->id }}">
                                <i class="fas fa-users me-1"></i> Participants
                            </a>
                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('dashboard.tournament.detail.brackets', $tournament->id) }}">
                                <i class="fas fa-sitemap me-1"></i> Brackets
                            </a>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-search"></i></span>
                                <input type="text" class="form-control" id="participant-search" placeholder="Search participants...">
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        @if (!empty($tournament_users))
                            <table class="table table-hover participants-table">
                                <thead class="table-light">
                                    <tr>
                                        <th><i class="fas fa-hashtag me-1 text-primary"></i> No.</th>
                                        <th><i class="fas fa-user-circle me-1 text-primary"></i> User</th>
                                        <th><i class="fas fa-tag me-1 text-primary"></i> Role</th>
                                        <th><i class="fas fa-check-circle me-1 text-primary"></i> Status</th>
                                        @if ($tournament->seeding_type == 2 && $tournament->bracket_format != 5)
                                            <th><i class="fas fa-sort-numeric-down me-1 text-primary"></i> Seeding</th>
                                        @endif
                                        @if ($tournament->bracket_format == 5)
                                            <th><i class="fas fa-medal me-1 text-primary"></i> Position</th>
                                        @endif
                                        <th><i class="fas fa-link me-1 text-primary"></i> Profile</th>
                                        @if ($can_removeparticipants && $tournament->is_start == 0)
                                            {{-- <th><i class="fas fa-cogs me-1 text-primary"></i> Actions</th> --}}
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($tournament_users as $user)
                                        <tr class="participant-row">
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="participant-avatar rounded-circle overflow-hidden me-2 shadow-sm" style="width: 40px; height: 40px;">
                                                        <img src="{{ getMedia($user->image, 'avatar') }}" class="img-fluid" alt="{{ $user->name }}">
                                                    </div>
                                                    <div>
                                                        <div class="fw-bold">{{ $user->username }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-info">
                                                    <i class="fas fa-user me-1"></i> {{ $user->user_type }}
                                                </span>
                                            </td>
                                            <td>
                                                @if ($user->status == 0)
                                                    <span class="badge bg-warning">
                                                        <i class="fas fa-clock me-1"></i> Pending
                                                    </span>
                                                @elseif ($user->status == 1)
                                                    <span class="badge bg-success">
                                                        <i class="fas fa-check me-1"></i> Active
                                                    </span>
                                                @elseif ($user->status == 2)
                                                    <span class="badge bg-danger">
                                                        <i class="fas fa-times me-1"></i> Inactive
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary">
                                                        <i class="fas fa-question me-1"></i> Unknown
                                                    </span>
                                                @endif
                                            </td>
                                            @if ($tournament->seeding_type == 2 && $tournament->bracket_format != 5)
                                                <td>
                                                    <select class="form-select form-select-sm" onchange="updateUserLevel({{ $user->id }}, this.value)">
                                                        @for ($i = 1; $i <= 10; $i++)
                                                            <option value="{{ $i }}" {{ $user->user_level == $i ? 'selected' : '' }}>{{ $i }}</option>
                                                        @endfor
                                                    </select>
                                                </td>
                                            @endif
                                            @if ($tournament->bracket_format == 5)
                                                <td>
                                                    <select class="form-select form-select-sm" onchange="updateuserPosition({{ $user->id }}, this.value)" id="position{{ $user->id }}">
                                                        <option value="0">Select Position</option>
                                                        <option value="1" {{ $user->position == 1 ? 'selected' : '' }}>First</option>
                                                        <option value="2" {{ $user->position == 2 ? 'selected' : '' }}>Second</option>
                                                    </select>
                                                </td>
                                            @endif
                                            <td>
                                                <a href="{{ route('user.profile', $user->username) }}" class="btn btn-sm btn-outline-info">
                                                    <i class="fas fa-external-link-alt"></i> View
                                                </a>
                                            </td>
                                            {{-- @if ($can_removeparticipants && $tournament->is_start == 0)
                                                <td>
                                                    <button class="btn btn-sm btn-outline-danger removeuser" data-user_id="{{ $user->id }}">
                                                        <i class="fas fa-user-minus"></i> Remove
                                                    </button>
                                                </td>
                                            @endif --}}
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @elseif(!empty($tournament_teams))
                            <table class="table table-hover participants-table">
                                <thead class="table-light">
                                    <tr>
                                        <th><i class="fas fa-hashtag me-1 text-primary"></i> No.</th>
                                        <th><i class="fas fa-users me-1 text-primary"></i> Team</th>
                                        <th><i class="fas fa-crown me-1 text-primary"></i> Captain</th>
                                        @if ($tournament->seeding_type == 2 && $tournament->bracket_format != 5)
                                            <th><i class="fas fa-sort-numeric-down me-1 text-primary"></i> Seeding</th>
                                        @endif
                                        @if ($tournament->bracket_format == 5)
                                            <th><i class="fas fa-medal me-1 text-primary"></i> Position</th>
                                        @endif
                                        <th><i class="fas fa-link me-1 text-primary"></i> Details</th>
                                        @if ($can_removeparticipants && $tournament->is_start == 0)
                                            <th><i class="fas fa-cogs me-1 text-primary"></i> Actions</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($tournament_teams as $team)
                                        <tr class="participant-row">
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="team-avatar rounded-circle overflow-hidden me-2 shadow-sm" style="width: 40px; height: 40px;">
                                                        <img src="{{ $team->logo }}" class="img-fluid" alt="{{ $team->name }}">
                                                    </div>
                                                    <div>
                                                        <div class="fw-bold">{{ $team->name }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ $team->captaindata->username ?? 'Unknown' }}</td>
                                            @if ($tournament->seeding_type == 2 && $tournament->bracket_format != 5)
                                                <td>
                                                    <select class="form-select form-select-sm" onchange="updateUserLevel({{ $team->captain }}, this.value)">
                                                        @for ($i = 1; $i <= 10; $i++)
                                                            <option value="{{ $i }}" {{ $team->user_level == $i ? 'selected' : '' }}>{{ $i }}</option>
                                                        @endfor
                                                    </select>
                                                </td>
                                            @endif
                                            @if ($tournament->bracket_format == 5)
                                                <td>
                                                    <select class="form-select form-select-sm" onchange="updateuserPosition({{ $team->captain }}, this.value)" id="position{{ $team->captain }}">
                                                        <option value="0">Select Position</option>
                                                        <option value="1" {{ $team->position == 1 ? 'selected' : '' }}>First</option>
                                                        <option value="2" {{ $team->position == 2 ? 'selected' : '' }}>Second</option>
                                                    </select>
                                                </td>
                                            @endif
                                            <td>
                                                <a href="{{ route('dashboard.teamdetails', $team->id) }}" class="btn btn-sm btn-outline-info">
                                                    <i class="fas fa-external-link-alt"></i> View
                                                </a>
                                            </td>
                                            @if ($can_removeparticipants && $tournament->is_start == 0)
                                                <td>
                                                    <button class="btn btn-sm btn-outline-danger removeuser" data-team_id="{{ $team->id }}">
                                                        <i class="fas fa-users-slash"></i> Remove
                                                    </button>
                                                </td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-users text-muted" style="font-size: 4rem;"></i>
                                <h5 class="mt-3">No participants yet</h5>
                                <p class="text-muted">This tournament doesn't have any participants yet.</p>
                            </div>
                        @endif
                    </div>

                    @if ($tournament->bracket_format == 5 && $tournament->tournament_status == 'incomplete' && $can_removeparticipants)
                        <div class="text-center mt-4">
                            <button class="btn btn-primary completeTournament">
                                <i class="fas fa-check-circle me-1"></i> Complete Tournament
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header pb-2 bg-gradient-primary text-white">
                    <h4 class="fs-20 mb-0"><i class="fas fa-info-circle me-2"></i> Tournament Status</h4>
                </div>
                <div class="card-body">
                    <div class="tournament-stats mb-4">
                        <div class="d-flex justify-content-between mb-3">
                            <div class="stat-label"><i class="fas fa-users text-primary me-2"></i> Required Participants:</div>
                            <div class="stat-value fw-bold">{{ $tournament->registration_participant_limit }}</div>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <div class="stat-label"><i class="fas fa-user-check text-success me-2"></i> Joined:</div>
                            <div class="stat-value fw-bold">{{ !empty($tournament_users) ? count($tournament_users) : (!empty($tournament_teams) ? count($tournament_teams) : '0') }}</div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <div class="stat-label"><i class="fas fa-hourglass-half text-warning me-2"></i> Status:</div>
                            <div class="stat-value">
                                @if($tournament->is_start == 1)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-warning">Pending</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="tournament-actions">
                        @if ($tournament->is_start == 0 && $tournament->user_id == Auth::id())
                            <button class="btn btn-success w-100 start_tournament" id="start_tournament">
                                <i class="fas fa-play-circle me-1"></i> Start Tournament
                            </button>
                        @elseif($tournament->is_start == 1)
                            <div class="alert alert-success mb-0">
                                <i class="fas fa-check-circle me-2"></i> Tournament is active
                            </div>
                        @endif

                        @if (!$is_joined && ($tournament->registration_participant_limit > $tournament->joined_participent) && $tournament->is_start == 0)
                            @if ($is_able_to_join )
                            @if (1==1)
                                <button class="btn btn-primary w-100 mt-3 join_tournament" data-tournament_id="{{ $tournament->id }}">
                                    <i class="fas fa-user-plus me-1"></i> Join Tournament
                                </button>
                            @endif
                            @else
                                <div class="alert alert-warning mt-3 mb-0">
                                    <i class="fas fa-exclamation-triangle me-2"></i> Tournament is not in your region
                                </div>
                            @endif
                        @elseif ($is_joined)
                            <div class="alert alert-info mt-3 mb-0">
                                <i class="fas fa-check-circle me-2"></i> You've already joined this tournament
                            </div>
                        @elseif ($tournament->registration_participant_limit == $tournament->joined_participent)
                            <div class="alert alert-secondary mt-3 mb-0">
                                <i class="fas fa-users-slash me-2"></i> Participant limit reached
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header pb-2 bg-gradient-success text-white">
                    <h4 class="fs-20 mb-0"><i class="fas fa-question-circle me-2"></i> Need Help?</h4>
                </div>
                <div class="card-body">
                    <div class="support-info">
                        <p class="mb-3">Having trouble with tournament organization or participation? Contact the tournament admin for assistance.</p>
                        <div class="contact-options">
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
                                    <div class="d-flex align-items-center p-2 bg-light rounded mb-2">
                                        <div class="contact-icon me-3 bg-light-success text-success rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            <i class="{{ $contactIcons[$contact->contact_option] ?? 'fas fa-question-circle' }}"></i>
                                        </div>
                                        <div>
                                            <div class="small text-muted">{{ $contactOptions[$contact->contact_option] ?? 'Contact' }}</div>
                                            <div class="fw-bold text-break">
                                                @if(in_array($contact->contact_option, [7])) {{-- Email --}}
                                                    <a href="mailto:{{ $contact->contact_value }}">{{ $contact->contact_value }}</a>
                                                @elseif(in_array($contact->contact_option, [1, 2, 3, 4, 6])) {{-- Social media --}}
                                                    <a href="{{ $contact->contact_value }}" target="_blank">{{ $contact->contact_value }}</a>
                                                @else
                                                    {{ $contact->contact_value }}
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                {{-- Fallback to old single contact option --}}
                                @if($tournament->contact_option && $tournament->contact_value)
                                    <div class="d-flex align-items-center p-2 bg-light rounded mb-2">
                                        <div class="contact-icon me-3 bg-light-success text-success rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            <i class="{{ $contactIcons[$tournament->contact_option] ?? 'fas fa-question-circle' }}"></i>
                                        </div>
                                        <div>
                                            <div class="small text-muted">{{ $contactOptions[$tournament->contact_option] ?? 'Contact' }}</div>
                                            <div class="fw-bold text-break">
                                                @if($tournament->contact_option == 7) {{-- Email --}}
                                                    <a href="mailto:{{ $tournament->contact_value }}">{{ $tournament->contact_value }}</a>
                                                @elseif(in_array($tournament->contact_option, [1, 2, 3, 4, 6])) {{-- Social media --}}
                                                    <a href="{{ $tournament->contact_value }}" target="_blank">{{ $tournament->contact_value }}</a>
                                                @else
                                                    {{ $tournament->contact_value }}
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="p-2 bg-light rounded mb-2">
                                        <div class="small text-muted">No contact information available.</div>
                                    </div>
                                @endif
                            @endif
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
$(document).ready(function() {
    // Participant search functionality
    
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
});

// Remove user/team button
 
</script>
@endsection
