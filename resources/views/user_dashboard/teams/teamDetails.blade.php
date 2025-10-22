@extends('layouts.userdashbaord')
@section('title', __('Team Details'))
<style>
    .select2-container--default .select2-selection--single
    {
        background: #444
    }
</style>
@section('main_content')


<div class="container-fluid">

    <!-- Breadcrumb -->
    <div class="row">
        <div class="col-12">
            <div class="card bg-light-info shadow-none position-relative overflow-hidden mb-4">
                <div class="card-body px-4 py-3">
                    <div class="row align-items-center">
                        <div class="col-lg-5 align-self-center">
                            <h4 class="card-title fw-semibold mb-1">Teams Management</h4>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb m-0 p-0">
                                    <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}" class="text-muted">Dashboard</a></li>
                                    <li class="breadcrumb-item"><a href="{{ route('dashboard.myteams') }}" class="text-muted">My Teams</a></li>
                                    <li class="breadcrumb-item text-muted active" aria-current="page">Team Details</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="col-lg-7 align-self-center">
                            <div class="text-end">
                                <div class="d-flex justify-content-end">
                                    <a href="{{ route('dashboard.myteams') }}" class="btn btn-light btn-sm me-2">
                                        <i class="fas fa-arrow-left"></i> Back to Teams
                                    </a>
                                    @if($teamdetails->captain == Auth::id())
                                    <a href="{{ route('dashboard.editTeam', $team_id) }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-edit"></i> Edit Team
                                    </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-sm-12">
            <div class="card shadow-sm">
                <div class="card-header pb-2 d-flex justify-content-between align-items-center bg-gradient-primary text-white">
                    <h4 class="fs-20 mb-0"><i class="fas fa-users me-2"></i> Team Details</h4>
                </div>
                <div class="card-body pt-4">
                    <meta name="csrf-token" content="{{ csrf_token() }}">
                    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/css/select2.min.css" rel="stylesheet" />

                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="team-logo-container bg-light rounded shadow-sm d-flex align-items-center justify-content-center p-3" style="height: 260px;">
                                <img src="{{ $teamdetails->logo }}" alt="Team Logo" class="img-fluid" style="max-height: 240px; max-width: 100%;">
                            </div>
                            <div class="team-stats d-flex justify-content-center gap-2 mt-3">
                                <div class="stat-item text-center p-2 bg-light rounded shadow-sm flex-grow-1">
                                    <i class="fas fa-users text-primary" style="font-size: 1.5rem;"></i>
                                    <div class="stat-value">{{ count($teamdetails->members) }}</div>
                                    <div class="stat-label small">Members</div>
                                </div>
                                <div class="stat-item text-center p-2 bg-light rounded shadow-sm flex-grow-1">
                                    <i class="fas fa-trophy text-warning" style="font-size: 1.5rem;"></i>
                                    <div class="stat-value">0</div>
                                    <div class="stat-label small">Tournaments</div>
                                </div>
                                <div class="stat-item text-center p-2 bg-light rounded shadow-sm flex-grow-1">
                                    <i class="fas fa-calendar-alt text-success" style="font-size: 1.5rem;"></i>
                                    <div class="stat-value">{{ \Carbon\Carbon::parse($teamdetails->created_at)->format('M Y') }}</div>
                                    <div class="stat-label small">Created</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="team-info p-3  rounded shadow-sm">
                                <div class="d-flex justify-content-between align-items-start">
                                    <h3 class="mb-3 d-flex align-items-center">
                                        <i class="fas fa-flag me-2 text-primary"></i>
                                        {{ $teamdetails->name }}
                                    </h3>
                                </div>
                                <div class="team-stats mb-3">
                                    <span class="badge bg-info me-2">
                                        <i class="fas fa-gamepad me-1"></i> {{ $teamdetails->game ? $teamdetails->game->game_name : 'No Game' }}
                                    </span>
                                    <span class="badge bg-success me-2">
                                        <i class="fas fa-users me-1"></i> {{ count($teamdetails->members) }} Members
                                    </span>
                                    <span class="badge bg-secondary">
                                        <i class="fas fa-calendar-alt me-1"></i> Created {{ \Carbon\Carbon::parse($teamdetails->created_at)->diffForHumans() }}
                                    </span>
                                </div>
                                <h5 class="mb-2 d-flex align-items-center">
                                    <i class="fas fa-info-circle me-2 text-primary"></i>
                                    About the Team
                                </h5>
                                <div class="team-about p-3 bg-light rounded mb-3">
                                    <p class="mb-0">{{ $teamdetails->about ?: 'No team description available.' }}</p>
                                </div>

                                <!-- Social Media Section -->
                                <h5 class="mb-2 d-flex align-items-center">
                                    <i class="fas fa-share-alt me-2 text-primary"></i>
                                    Social Media Links
                                    @if($teamdetails->captain == Auth::id())
                                        <button class="btn btn-sm btn-outline-primary ms-auto" data-bs-toggle="modal" data-bs-target="#socialMediaModal">
                                            <i class="fas fa-edit me-1"></i> Edit Social Media
                                        </button>
                                    @endif
                                </h5>
                                <div class="social-media-links p-3 bg-light rounded mb-3">
                                    <div class="row">
                                        @if($teamdetails->discord)
                                            <div class="col-md-6 mb-2">
                                                <a href="{{ $teamdetails->discord }}" target="_blank" class="btn btn-outline-primary btn-sm w-100">
                                                    <i class="fab fa-discord me-2"></i> Discord
                                                </a>
                                            </div>
                                        @endif
                                        @if($teamdetails->twitter)
                                            <div class="col-md-6 mb-2">
                                                <a href="{{ $teamdetails->twitter }}" target="_blank" class="btn btn-outline-info btn-sm w-100">
                                                    <i class="fab fa-twitter me-2"></i> Twitter
                                                </a>
                                            </div>
                                        @endif
                                        @if($teamdetails->twitch)
                                            <div class="col-md-6 mb-2">
                                                <a href="{{ $teamdetails->twitch }}" target="_blank" class="btn btn-outline-purple btn-sm w-100" style="color: #9146ff; border-color: #9146ff;">
                                                    <i class="fab fa-twitch me-2"></i> Twitch
                                                </a>
                                            </div>
                                        @endif
                                        @if($teamdetails->youtube)
                                            <div class="col-md-6 mb-2">
                                                <a href="{{ $teamdetails->youtube }}" target="_blank" class="btn btn-outline-danger btn-sm w-100">
                                                    <i class="fab fa-youtube me-2"></i> YouTube
                                                </a>
                                            </div>
                                        @endif
                                        @if($teamdetails->instagram)
                                            <div class="col-md-6 mb-2">
                                                <a href="{{ $teamdetails->instagram }}" target="_blank" class="btn btn-outline-warning btn-sm w-100" style="color: #e4405f; border-color: #e4405f;">
                                                    <i class="fab fa-instagram me-2"></i> Instagram
                                                </a>
                                            </div>
                                        @endif
                                        @if($teamdetails->facebook)
                                            <div class="col-md-6 mb-2">
                                                <a href="{{ $teamdetails->facebook }}" target="_blank" class="btn btn-outline-primary btn-sm w-100" style="background-color: #1877f2; border-color: #1877f2; color: white;">
                                                    <i class="fab fa-facebook me-2"></i> Facebook
                                                </a>
                                            </div>
                                        @endif
                                        @if($teamdetails->website)
                                            <div class="col-md-6 mb-2">
                                                <a href="{{ $teamdetails->website }}" target="_blank" class="btn btn-outline-secondary btn-sm w-100">
                                                    <i class="fas fa-globe me-2"></i> Website
                                                </a>
                                            </div>
                                        @endif
                                        @if(!$teamdetails->discord && !$teamdetails->twitter && !$teamdetails->twitch && !$teamdetails->youtube && !$teamdetails->instagram && !$teamdetails->facebook && !$teamdetails->website)
                                            <div class="col-12">
                                                <p class="text-muted mb-0">
                                                    <i class="fas fa-info-circle me-2"></i>
                                                    No social media links added yet.
                                                    @if($teamdetails->captain == Auth::id())
                                                        Click "Edit Social Media" to add links.
                                                    @endif
                                                </p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                @if($teamdetails->captain == Auth::id())
                                <div class="team-captain-controls mt-4">
                                    <h5 class="mb-3 d-flex align-items-center">
                                        <i class="fas fa-cogs me-2 text-primary"></i>
                                        Team Management
                                    </h5>
                                    <div class="d-flex flex-wrap gap-2">
                                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#inviteModal">
                                            <i class="fas fa-user-plus me-1"></i> Invite Players
                                        </button>
                                        {{-- <button class="btn btn-outline-info" id="sendTeamMessage">
                                            <i class="fas fa-comment-dots me-1"></i> Message Team
                                        </button>
                                        <button class="btn btn-outline-secondary" id="teamStatsBtn">
                                            <i class="fas fa-chart-bar me-1"></i> Team Stats
                                        </button> --}}
                                    </div>
                                </div>
                                
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="team-members-section mt-4">
                        <div class="card shadow-sm">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">
                                    <i class="fas fa-users me-2 text-primary"></i>
                                    Team Members
                                </h5>
                                <div class="d-flex gap-2 align-items-center">
                                    {{-- <div class="form-check mb-0">
                                        <input class="form-check-input" type="checkbox" id="showPendingOnly">
                                        <label class="form-check-label" for="showPendingOnly">
                                            <i class="fas fa-hourglass-half me-1"></i> Show all
                                        </label>
                                    </div> --}}
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text image.png"><i class="fas fa-search"></i></span>
                                        <input type="text" class="form-control form-control-sm" id="memberSearch" placeholder="Search members..." style="width: 150px;">
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                   <table class="table mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Player</th> <!-- No change here -->
                                                <th><i class="fas fa-medal me-1 text-primary"></i> Role</th>
                                                <th><i class="fas fa-check-circle me-1 text-primary"></i> Status</th>
                                                <th><i class="fas fa-calendar-plus me-1 text-primary"></i> Joined</th>
                                                <th><i class="fas fa-cogs me-1 text-primary"></i> Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="teamMembersTable">
                                            @foreach ($teamdetails->members as $member)
                                                <tr class="member-row" data-status="{{ $member->pivot->status ?? 0 }}">
                                                    <td class="player-column"> <!-- Add the class player-column -->
                                                        <div class="d-flex align-items-center">
                                                            <div class="member-avatar rounded-circle overflow-hidden me-2 shadow-sm" style="width: 50px; height: 50px;"> <!-- Adjusted size -->
                                                                <img src="{{ $member->image }}" class="img-fluid" alt="Profile Image of {{ $member->username }}">
                                                            </div>
                                                            <div>
                                                                <div class="fw-bold">{{ $member->username }}</div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        @if ($member->id == $teamdetails->captain)
                                                            <span class="badge bg-primary">
                                                                <i class="fas fa-crown me-1"></i> Team Captain
                                                            </span>
                                                        @else
                                                            <span class="badge bg-secondary">
                                                                <i class="fas fa-user me-1"></i> Member
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($member->pivot && $member->pivot->status == 0)
                                                            <span class="badge bg-warning text-dark">
                                                                <i class="fas fa-hourglass-half me-1"></i> Pending
                                                            </span>
                                                        @elseif ($member->pivot && $member->pivot->status == 1)
                                                            <span class="badge bg-success">
                                                                <i class="fas fa-check-circle me-1"></i> Active
                                                            </span>
                                                        @elseif ($member->pivot && $member->pivot->status == 2)
                                                            <span class="badge bg-danger">
                                                                <i class="fas fa-times-circle me-1"></i> Rejected
                                                            </span>
                                                        @else
                                                            <span class="badge bg-secondary">
                                                                <i class="fas fa-question-circle me-1"></i> Unknown
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <small>
                                                            <i class="fas fa-calendar-day me-1"></i>
                                                            {{ $member->pivot ? \Carbon\Carbon::parse($member->pivot->created_at)->format('M d, Y') : 'N/A' }}
                                                        </small>
                                                    </td>
                                                    <td>
                                                        <div class="btn-group btn-group-sm">
                                                            @if ($member->id != $teamdetails->captain)
                                                                {{-- <button class="btn btn-outline-primary markCaptain" data-user_id="{{ $member->id }}">
                                                                    <i class="fas fa-crown"></i> Make Captain
                                                                </button> --}}
                                                                <button class="btn btn-outline-danger removemember" data-user_id="{{ $member->id }}">
                                                                    <i class="fas fa-user-minus"></i> Remove
                                                                </button>
                                                            @elseif($member->id == Auth::id() && $member->id != $teamdetails->captain)
                                                                <button class="btn btn-outline-danger leaveteam">
                                                                    <i class="fas fa-sign-out-alt"></i> Leave Team
                                                                </button>
                                                            @elseif($member->id == $teamdetails->captain)
                                                                <span class="text-success">
                                                                    <i class="fas fa-crown me-1"></i> Team Leader
                                                                </span>
                                                            @endif
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Invite Modal -->
<div class="modal fade" id="inviteModal" tabindex="-1" aria-labelledby="inviteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-gradient-primary text-white">
                <h5 class="modal-title" id="inviteModalLabel">
                    <i class="fas fa-user-plus me-2"></i> Invite Players
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="AddTeamMember" method="post">
                <div class="modal-body p-4">
                    @csrf
                    <div class="form-group mb-4">
                        <label for="freeusers" class="form-label fw-bold">
                            <i class="fas fa-search me-1"></i> Search for Players
                        </label>
                        <br/>
                        <select name="user_id" class="form-select shadow-sm" id="freeusers" required>
                            <option value="">Search for players...</option>
                        </select>
                        <input type="hidden" name="team_id" value="{{ $team_id }}">
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i> Type to search for players by username or email
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="invite_message" class="form-label fw-bold">
                            <i class="fas fa-comment-alt me-1"></i> Invitation Message (Optional)
                        </label>
                        <textarea id="invite_message" name="message" class="form-control shadow-sm" rows="3" placeholder="Hey, join our team!"></textarea>
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i> Add a personal message to your invitation
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Send Invitation
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Social Media Modal -->
<div class="modal fade" id="socialMediaModal" tabindex="-1" aria-labelledby="socialMediaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-gradient-primary text-white">
                <h5 class="modal-title" id="socialMediaModalLabel">
                    <i class="fas fa-share-alt me-2"></i> Edit Social Media Links
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="socialMediaForm" method="post" action="{{ route('dashboard.updateTeam') }}">
                <div class="modal-body p-4">
                    @csrf
                    <input type="hidden" name="team_id" value="{{ $team_id }}">
                    <input type="hidden" name="name" value="{{ $teamdetails->name }}">
                    <input type="hidden" name="about" value="{{ $teamdetails->about }}">
                    <input type="hidden" name="game_id" value="{{ $teamdetails->game_id }}">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="discord" class="form-label fw-bold">
                                <i class="fab fa-discord me-1 text-primary"></i> Discord
                            </label>
                            <input type="url" class="form-control" id="discord" name="discord" value="{{ $teamdetails->discord }}" placeholder="https://discord.gg/...">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="twitter" class="form-label fw-bold">
                                <i class="fab fa-twitter me-1 text-info"></i> Twitter
                            </label>
                            <input type="url" class="form-control" id="twitter" name="twitter" value="{{ $teamdetails->twitter }}" placeholder="https://twitter.com/...">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="twitch" class="form-label fw-bold">
                                <i class="fab fa-twitch me-1" style="color: #9146ff;"></i> Twitch
                            </label>
                            <input type="url" class="form-control" id="twitch" name="twitch" value="{{ $teamdetails->twitch }}" placeholder="https://twitch.tv/...">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="youtube" class="form-label fw-bold">
                                <i class="fab fa-youtube me-1 text-danger"></i> YouTube
                            </label>
                            <input type="url" class="form-control" id="youtube" name="youtube" value="{{ $teamdetails->youtube }}" placeholder="https://youtube.com/...">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="instagram" class="form-label fw-bold">
                                <i class="fab fa-instagram me-1" style="color: #e4405f;"></i> Instagram
                            </label>
                            <input type="url" class="form-control" id="instagram" name="instagram" value="{{ $teamdetails->instagram }}" placeholder="https://instagram.com/...">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="facebook" class="form-label fw-bold">
                                <i class="fab fa-facebook me-1" style="color: #1877f2;"></i> Facebook
                            </label>
                            <input type="url" class="form-control" id="facebook" name="facebook" value="{{ $teamdetails->facebook }}" placeholder="https://facebook.com/...">
                        </div>
                        <div class="col-12 mb-3">
                            <label for="website" class="form-label fw-bold">
                                <i class="fas fa-globe me-1 text-secondary"></i> Website
                            </label>
                            <input type="url" class="form-control" id="website" name="website" value="{{ $teamdetails->website }}" placeholder="https://yourteamwebsite.com">
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Note:</strong> Leave fields empty to remove social media links. All URLs will be validated before saving.
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('extraJs')
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/js/select2.min.js"></script>
<script>
    $('#inviteModal').on('show.bs.modal', function (e) {
    // Clear the form fields
    $('#AddTeamMember')[0].reset();

    // Optionally reset select2 or other custom fields (if applicable)
    $('#freeusers').val('').trigger('change');
});
    $(document).ready(function() {
        // Initialize Select2
        $('#freeusers').select2({
            dropdownParent: $('#inviteModal'),
            ajax: {
                url: "{{ route('dashboard.getfreeusers') }}",
                dataType: 'json',
                delay: 250,
                width: '100%',
                data: function(params) {
                    return {
                        q: params.term,
                        team_id: "{{ $team_id }}"
                    };
                },
                processResults: function(data) {
                    return {
                        results: $.map(data, function(item) {
                            if (item.username && item.email) {
                                return {
                                    id: item.id,
                                    text: item.username + " (" + item.email + ")"
                                };
                            }
                            return null;
                        })
                    };
                },
                cache: true
            },
            placeholder: 'Search for players',
            minimumInputLength: 2,
            templateResult: formatPlayer
        });

        // Format player selection
        function formatPlayer(player) {
            if (!player.id) {
                return player.text;
            }
            var display = player.text ? player.text : 'Unknown';
            return $(
                '<div class="select-player">' +
                '<i class="fas fa-user me-2"></i>' +
                '<span>' + display + '</span>' +
                '</div>'
            );
        }

        // Member search functionality
        $("#memberSearch").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $("#teamMembersTable tr").filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
            });
        });

        // Show pending only filter
        $("#showPendingOnly").on("change", function() {
            if (this.checked) {
                $(".member-row").hide();
                $(".member-row[data-status='0']").show();
            } else {
                $(".member-row").show();
            }
        });

        // Team stats button (placeholder)
        $("#teamStatsBtn").on("click", function() {
            Swal.fire({
                title: '<i class="fas fa-chart-bar me-2"></i> Team Statistics',
                html: `
                    <div class="text-start">
                        <div class="mb-3">
                            <h6><i class="fas fa-users me-2 text-primary"></i>Team Composition</h6>
                            <div class="progress mb-2" style="height: 20px;">
                                <div class="progress-bar bg-success" style="width: 20%">Active (2)</div>
                                <div class="progress-bar bg-warning" style="width: 10%">Pending (1)</div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <h6><i class="fas fa-trophy me-2 text-warning"></i>Tournament Participation</h6>
                            <div class="alert alert-light">
                                <i class="fas fa-info-circle me-2"></i>No tournament history yet
                            </div>
                        </div>
                    </div>
                `,
                showCloseButton: true,
                showConfirmButton: false
            });
        });

        // Add team member
        $('#AddTeamMember').submit(function(event) {
            event.preventDefault();
            var formData = $(this).serialize();

            // Show loading state
            var submitBtn = $(this).find('button[type="submit"]');
            var originalBtnText = submitBtn.html();
            submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Sending...').prop('disabled', true);

            $.ajax({
                url: "{{ route('webapi.addteamMember') }}",
                type: 'POST',
                data: formData,
                success: function(response) {
                    if (response.status == 200) {
                        Swal.fire({
                            icon: "success",
                            title: "Success",
                            text: response.message,
                            showConfirmButton: true,
                            timer: 3000
                        }).then(() => {
                            window.location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Error while inviting player",
                            text: response.message,
                            showConfirmButton: true,
                            timer: 3000
                        });
                        // Reset button
                        submitBtn.html(originalBtnText).prop('disabled', false);
                    }
                },
                error: function(xhr) {
                    let errorMsg = 'An error occurred. Please try again.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }

                    Swal.fire({
                        icon: "error",
                        title: "Server Error",
                        text: errorMsg,
                        showConfirmButton: true
                    });
                    // Reset button
                    submitBtn.html(originalBtnText).prop('disabled', false);
                }
            });
        });

        // Mark as captain
        $('.markCaptain').click(function() {
            var that = $(this);
            var user_id = that.data('user_id');
            var team_id = '{{ $team_id }}';
            Swal.fire({
                title: '<i class="fas fa-crown me-2"></i> Change Team Captain',
                text: "Are you sure you want to make this player the team captain? You will no longer be the captain.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: '<i class="fas fa-check-circle"></i> Yes, make captain',
                cancelButtonText: '<i class="fas fa-times-circle"></i> Cancel',
                confirmButtonColor: '#198754',
                cancelButtonColor: '#6c757d'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading state
                    var originalBtnText = that.html();
                    that.html('<i class="fas fa-spinner fa-spin"></i> Processing...').prop('disabled', true);

                    $.ajax({
                        type: "POST",
                        url: "{{ route('webapi.chooseCaptain') }}",
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            team_id: team_id,
                            user_id: user_id
                        },
                        success: function(response) {
                            if (response.status == 200) {
                                Swal.fire({
                                    icon: "success",
                                    title: "Success",
                                    text: response.message,
                                    showConfirmButton: true,
                                    timer: 3000
                                }).then(() => {
                                    window.location.reload();
                                });
                            } else {
                                Swal.fire({
                                    icon: "error",
                                    title: "Error while changing captain",
                                    text: response.message,
                                    showConfirmButton: true,
                                    timer: 3000
                                });
                                // Reset button
                                that.html(originalBtnText).prop('disabled', false);
                            }
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: "error",
                                title: "Server Error",
                                text: "An error occurred. Please try again.",
                                showConfirmButton: true
                            });
                            // Reset button
                            that.html(originalBtnText).prop('disabled', false);
                        }
                    });
                }
            });
        });

        // Remove team member
        $('.removemember').click(function() {
            var that = $(this);
            var user_id = that.data('user_id');
            var team_id = '{{ $team_id }}';
            Swal.fire({
                title: '<i class="fas fa-user-minus me-2"></i> Remove Member',
                text: "Are you sure you want to remove this player from the team?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: '<i class="fas fa-trash-alt"></i> Yes, remove',
                cancelButtonText: '<i class="fas fa-times-circle"></i> Cancel',
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading state
                    var originalBtnText = that.html();
                    that.html('<i class="fas fa-spinner fa-spin"></i> Removing...').prop('disabled', true);

                    $.ajax({
                        type: "POST",
                        url: "{{ route('webapi.deleteTeamMember') }}",
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            team_id: team_id,
                            user_id: user_id
                        },
                        success: function(response) {
                            if (response.status == 200) {
                                Swal.fire({
                                    icon: "success",
                                    title: "Success",
                                    text: response.message,
                                    showConfirmButton: true,
                                    timer: 3000
                                }).then(() => {
                                    window.location.reload();
                                });
                            } else {
                                Swal.fire({
                                    icon: "error",
                                    title: "Error while removing team member",
                                    text: response.message,
                                    showConfirmButton: true,
                                    timer: 3000
                                });
                                // Reset button
                                that.html(originalBtnText).prop('disabled', false);
                            }
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: "error",
                                title: "Server Error",
                                text: "An error occurred. Please try again.",
                                showConfirmButton: true
                            });
                            // Reset button
                            that.html(originalBtnText).prop('disabled', false);
                        }
                    });
                }
            });
        });

        // Leave team
        $('.leaveteam, .leave-team-btn').click(function() {
            var team_id = '{{ $team_id }}';
            Swal.fire({
                title: '<i class="fas fa-sign-out-alt me-2"></i> Leave Team',
                text: "Are you sure you want to leave this team?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: '<i class="fas fa-check-circle"></i> Yes, leave team',
                cancelButtonText: '<i class="fas fa-times-circle"></i> Cancel',
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading state
                    var that = $(this);
                    var originalBtnText = that.html();
                    that.html('<i class="fas fa-spinner fa-spin"></i> Processing...').prop('disabled', true);

                    $.ajax({
                        type: "POST",
                        url: "{{ route('webapi.leaveTeam') }}",
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            team_id: team_id
                        },
                        success: function(response) {
                            if (response.status == 200) {
                                Swal.fire({
                                    icon: "success",
                                    title: "Success",
                                    text: response.message,
                                    showConfirmButton: true,
                                    timer: 3000
                                }).then(() => {
                                    window.location.href = "{{ route('dashboard.myteams') }}";
                                });
                            } else {
                                Swal.fire({
                                    icon: "error",
                                    title: "Error while leaving team",
                                    text: response.message,
                                    showConfirmButton: true,
                                    timer: 3000
                                });
                                // Reset button
                                that.html(originalBtnText).prop('disabled', false);
                            }
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: "error",
                                title: "Server Error",
                                text: "An error occurred. Please try again.",
                                showConfirmButton: true
                            });
                            // Reset button
                            that.html(originalBtnText).prop('disabled', false);
                        }
                    });
                }
            });
        });

        // Send message to team (placeholder functionality)
        $('#sendTeamMessage').click(function() {
            Swal.fire({
                title: '<i class="fas fa-comment-dots me-2"></i> Message Team',
                input: 'textarea',
                inputLabel: 'Message',
                inputPlaceholder: 'Type your message here...',
                showCancelButton: true,
                confirmButtonText: '<i class="fas fa-paper-plane"></i> Send',
                cancelButtonText: '<i class="fas fa-times-circle"></i> Cancel',
                confirmButtonColor: '#0d6efd',
                cancelButtonColor: '#6c757d',
                showLoaderOnConfirm: true,
                preConfirm: (message) => {
                    if (!message) {
                        Swal.showValidationMessage('Please enter a message');
                        return false;
                    }
                    return message;
                },
                allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {
                if (result.isConfirmed) {
                    // This is a placeholder for actual implementation
                    Swal.fire({
                        icon: "success",
                        title: "Message Sent",
                        text: "Your message has been sent to all team members",
                        showConfirmButton: true,
                        timer: 3000
                    });
                }
            });
        });

        $('#inviteModal').on('shown.bs.modal', function () {
            $('#freeusers').select2('destroy');
            $('#freeusers').select2({
                dropdownParent: $('#inviteModal'),
                width: '100%',
                ajax: {
                    url: "{{ route('dashboard.getfreeusers') }}",
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term,
                            team_id: "{{ $team_id }}"
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: $.map(data, function(item) {
                                if (item.username && item.email) {
                                    return {
                                        id: item.id,
                                        text: item.username + " (" + item.email + ")"
                                    };
                                }
                                return null;
                            })
                        };
                    },
                    cache: true
                },
                placeholder: 'Search for players',
                minimumInputLength: 2,
                templateResult: formatPlayer
            });
        });

        // Social Media Form Handling
        $('#socialMediaForm').submit(function(event) {
            event.preventDefault();
            var formData = $(this).serialize();

            // Show loading state
            var submitBtn = $(this).find('button[type="submit"]');
            var originalBtnText = submitBtn.html();
            submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Saving...').prop('disabled', true);

            $.ajax({
                url: "{{ route('dashboard.updateTeam') }}",
                type: 'POST',
                data: formData,
                success: function(response) {
                    if (response.status == 200 || response.success) {
                        Swal.fire({
                            icon: "success",
                            title: "Success",
                            text: "Social media links updated successfully!",
                            showConfirmButton: true,
                            timer: 3000
                        }).then(() => {
                            window.location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: response.message || "Failed to update social media links",
                            showConfirmButton: true,
                            timer: 3000
                        });
                        // Reset button
                        submitBtn.html(originalBtnText).prop('disabled', false);
                    }
                },
                error: function(xhr) {
                    let errorMsg = 'An error occurred. Please try again.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                        // Handle validation errors
                        let errors = xhr.responseJSON.errors;
                        errorMsg = Object.values(errors).flat().join('\n');
                    }

                    Swal.fire({
                        icon: "error",
                        title: "Server Error",
                        text: errorMsg,
                        showConfirmButton: true
                    });
                    // Reset button
                    submitBtn.html(originalBtnText).prop('disabled', false);
                }
            });
        });
    });
</script>
@endsection

<style>
    /* Select2 - Dark Theme Customization */
    .select2-container--default .select2-selection--single {
        background-color: #23263a;
        border: 1px solid #0dcaf0;
        color: #fff;
        border-radius: 0.5rem;
        min-height: 44px;
        transition: border-color 0.2s;
    }
    .select2-container--default .select2-selection--single:focus,
    .select2-container--default .select2-selection--single:hover {
        border-color: #7b2ff2;
        box-shadow: 0 0 8px #0dcaf0;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 44px;
        font-size: 1rem;
        padding-left: 12px;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 44px;
        right: 10px;
    }
    .select2-dropdown {
        background-color: #181a29;
        color: #fff;
        border: 1px solid #0dcaf0;
        border-radius: 0.5rem;
    }
    .select2-results__option {
        padding: 10px 16px;
        font-size: 1rem;
        background-color: #181a29;
        color: #fff;
        transition: background 0.2s;
    }
    .select2-results__option--highlighted,
    .select2-results__option--selected {
        background: linear-gradient(90deg, #0dcaf0 0%, #7b2ff2 100%) !important;
        color: #fff !important;
    }
    .select2-container--default .select2-results__option[aria-selected="true"] {
        background: #0dcaf0;
    }
    .select2-container--open .select2-dropdown--below {
        border-top: none;
        box-shadow: 0 8px 24px rgba(13,202,240,0.15);
    }
    .select2-container--default .select2-search--dropdown .select2-search__field {
        background-color: #23263a;
        color: #fff;
        border: 1px solid #0dcaf0;
        border-radius: 0.25rem;
    }
    .select2-selection__rendered,.select2-selection .select2-selection--single{
        color: #fff;
        background-color: #23263a;

    }
</style>