@extends('layouts.userdashbaord')

@section('title', __('Edit Team'))

@section('main_content')
<!-- Breadcrumb Section -->
<div class="container-fluid">

    <!-- Breadcrumb -->
    <div class="row">
        <div class="col-12">
            <div class="card bg-light-info shadow-none position-relative overflow-hidden mb-4">
                <div class="card-body px-4 py-3">
                    <div class="row align-items-center">
                        <div class="col-9">
                            <h4 class="card-title fw-semibold mb-1">Teams Management</h4>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0 pb-0">
                                    <li class="breadcrumb-item">
                                        <a href="{{ route('dashboard.index') }}" class="text-muted">
                                            <i class="fas fa-home me-1"></i>Dashboard
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item text-primary active" aria-current="page">Edit Team => ({{ $teamdetails->name }})</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="col-3">
                            <div class="text-end">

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
                    <h4 class="fs-20 mb-0"><i class="fas fa-edit me-2"></i> Edit Team</h4>
                </div>
                <div class="card-body pt-4">
                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <div class="team-stats-card bg-light rounded shadow-sm p-3 mb-4">
                                <h5 class="mb-3"><i class="fas fa-chart-line me-2 text-primary"></i> Team Statistics</h5>
                                <div class="d-flex justify-content-around mb-2">
                                    <div class="text-center">
                                        <div class="stat-circle bg-primary text-white mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; border-radius: 50%;">
                                            <i class="fas fa-users" style="font-size: 1.5rem;"></i>
                                        </div>
                                        <div class="stat-value fw-bold">{{ count($teamdetails->members) }}</div>
                                        <div class="stat-label small">Members</div>
                                    </div>
                                    <div class="text-center">
                                        <div class="stat-circle bg-success text-white mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; border-radius: 50%;">
                                            <i class="fas fa-trophy" style="font-size: 1.5rem;"></i>
                                        </div>
                                        <div class="stat-value fw-bold">0</div>
                                        <div class="stat-label small">Tournaments</div>
                                    </div>
                                </div>
                            </div>

                            <div class="team-logo-preview rounded bg-light shadow-sm p-3 text-center">
                                <h5 class="mb-3"><i class="fas fa-image me-2 text-primary"></i> Team Logo</h5>
                                <div class="logo-container bg-white rounded shadow-sm d-flex align-items-center justify-content-center mx-auto mb-3" style="height: 180px; width: 180px;">
                                    <img id="logo-preview" src="{{ $teamdetails->logo }}" class="img-fluid" style="max-height: 160px; max-width: 160px;">
                                </div>
                                <div class="small text-muted mb-3">
                                    <i class="fas fa-info-circle me-1"></i> Upload a new logo to change your team's image
                                </div>
                            </div>

                            <div class="team-management-tips mt-4 bg-light rounded shadow-sm p-3">
                                <h5 class="mb-3"><i class="fas fa-lightbulb me-2 text-warning"></i> Team Management Tips</h5>
                                <div class="tips-list">
                                    <div class="tip-item mb-2 d-flex">
                                        <i class="fas fa-check-circle text-success me-2 mt-1"></i>
                                        <div>Keep your team name and logo consistent with your brand</div>
                                    </div>
                                    <div class="tip-item mb-2 d-flex">
                                        <i class="fas fa-check-circle text-success me-2 mt-1"></i>
                                        <div>Add a detailed description to attract new members</div>
                                    </div>
                                    <div class="tip-item d-flex">
                                        <i class="fas fa-check-circle text-success me-2 mt-1"></i>
                                        <div>Update your team information regularly</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-8">
                            <form id="editTeamForm" method="post" action="{{ route('dashboard.updateTeam') }}" enctype="multipart/form-data">
                                @csrf
                                <meta name="csrf-token" content="{{ csrf_token() }}">
                                <input type="hidden" name="team_id" value="{{ $team_id }}">

                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="teamname" class="form-label fw-bold">
                                                <i class="fas fa-flag me-1 text-primary"></i> Team Name
                                            </label>
                                            <input type="text" class="form-control" id="teamname" name="name" required value="{{ $teamdetails->name }}" placeholder="Enter team name">
                                            <div class="form-text"><i class="fas fa-info-circle me-1"></i> Choose a name that represents your team's identity</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="game_id" class="form-label fw-bold">
                                                <i class="fas fa-gamepad me-1 text-primary"></i> Team Game
                                            </label>
                                            <select class="form-select" id="game_id" name="game_id" required>
                                                <option value="">Select Game</option>
                                                @foreach($games as $game)
                                                <option value="{{ $game->id }}" {{ $teamdetails->game_id == $game->id ? 'selected' : '' }}>{{ $game->game_name }}</option>
                                                @endforeach
                                            </select>
                                            <div class="form-text"><i class="fas fa-info-circle me-1"></i> Select the main game your team competes in</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mb-4">
                                    <label for="about" class="form-label fw-bold">
                                        <i class="fas fa-info-circle me-1 text-primary"></i> Team Description
                                    </label>
                                    <textarea class="form-control" id="about" name="about" rows="4" placeholder="Tell us about your team...">{{ $teamdetails->about }}</textarea>
                                    <div class="form-text"><i class="fas fa-info-circle me-1"></i> Describe your team's goals, achievements, and recruitment needs</div>
                                </div>

                                <div class="form-group mb-4">
                                    <label for="teamlogo" class="form-label fw-bold">
                                        <i class="fas fa-image me-1 text-primary"></i> Team Logo
                                    </label>
                                    <input type="file" class="form-control" id="teamlogo" name="teamlogo" accept="image/*">
                                    <div class="form-text"><i class="fas fa-info-circle me-1"></i> Upload a square image for best results (PNG or JPG)</div>
                                </div>

                                <!-- Social Media Section -->
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0"><i class="fas fa-share-alt me-2 text-primary"></i> Social Media Links</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label for="discord" class="form-label">
                                                        <i class="fab fa-discord me-1 text-primary"></i> Discord
                                                    </label>
                                                    <input type="url" class="form-control" id="discord" name="discord" value="{{ $teamdetails->discord }}" placeholder="https://discord.gg/...">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label for="twitter" class="form-label">
                                                        <i class="fab fa-twitter me-1 text-primary"></i> Twitter
                                                    </label>
                                                    <input type="url" class="form-control" id="twitter" name="twitter" value="{{ $teamdetails->twitter }}" placeholder="https://twitter.com/...">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label for="twitch" class="form-label">
                                                        <i class="fab fa-twitch me-1 text-primary"></i> Twitch
                                                    </label>
                                                    <input type="url" class="form-control" id="twitch" name="twitch" value="{{ $teamdetails->twitch }}" placeholder="https://twitch.tv/...">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label for="youtube" class="form-label">
                                                        <i class="fab fa-youtube me-1 text-primary"></i> YouTube
                                                    </label>
                                                    <input type="url" class="form-control" id="youtube" name="youtube" value="{{ $teamdetails->youtube }}" placeholder="https://youtube.com/...">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label for="instagram" class="form-label">
                                                        <i class="fab fa-instagram me-1 text-primary"></i> Instagram
                                                    </label>
                                                    <input type="url" class="form-control" id="instagram" name="instagram" value="{{ $teamdetails->instagram }}" placeholder="https://instagram.com/...">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label for="facebook" class="form-label">
                                                        <i class="fab fa-facebook me-1 text-primary"></i> Facebook
                                                    </label>
                                                    <input type="url" class="form-control" id="facebook" name="facebook" value="{{ $teamdetails->facebook }}" placeholder="https://facebook.com/...">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group mb-3">
                                                    <label for="website" class="form-label">
                                                        <i class="fas fa-globe me-1 text-primary"></i> Website
                                                    </label>
                                                    <input type="url" class="form-control" id="website" name="website" value="{{ $teamdetails->website }}" placeholder="https://yourteamwebsite.com">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between mt-4">
                                    <button type="button" class="btn btn-danger" id="deleteTeam">
                                        <i class="fas fa-trash-alt me-1"></i> Delete Team
                                    </button>
                                    <div>
                                        <a href="route('dashboard.teamdetails', $team_id) }}" class="btn btn-light me-2">
                                            <i class="fas fa-times me-1"></i> Cancel
                                        </a>
                                        <button type="submit" class="btn btn-primary" id="saveTeamBtn">
                                            <i class="fas fa-save me-1"></i> Save Changes
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="team-members-section mt-5">
                        <div class="card shadow-sm">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h5 class="mb-0"><i class="fas fa-users me-2 text-primary"></i> Team Members</h5>
                                <div class="input-group input-group-sm" style="width: 200px;">
                                    <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
                                    <input type="text" class="form-control" id="searchMembers" placeholder="Search members...">
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th><i class="fas fa-user-circle me-1 text-primary"></i> Player</th>
                                                <th><i class="fas fa-medal me-1 text-primary"></i> Role</th>
                                                <th><i class="fas fa-check-circle me-1 text-primary"></i> Status</th>
                                                <th><i class="fas fa-calendar-plus me-1 text-primary"></i> Joined</th>
                                                <th><i class="fas fa-cogs me-1 text-primary"></i> Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($teamdetails->members as $member)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="member-avatar rounded-circle overflow-hidden me-2 shadow-sm" style="width: 40px; height: 40px;">
                                                            <img src="{{ $member->profile_image }}" class="img-fluid" alt="Profile Image">
                                                        </div>
                                                        <div>
                                                            <div class="fw-bold">{{ $member->username }}</div>
                                                            <small class="text-muted">
                                                                <i class="fas fa-envelope me-1"></i>
                                                                {{ $member->email ?? 'No email available' }}
                                                            </small>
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
                                                        @if ($member->id != $teamdetails->captain && $teamdetails->captain == Auth::id())
                                                        <button class="btn btn-outline-primary markCaptain" data-user_id="{{ $member->id }}">
                                                            <i class="fas fa-crown"></i> Make Captain
                                                        </button>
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
@endsection

@section('extraJs')
<script>
    $(document).ready(function() {
        // Logo preview
        $("#teamlogo").change(function() {
            const file = this.files[0];
            if (file) {
                let reader = new FileReader();
                reader.onload = function(event) {
                    $("#logo-preview").attr("src", event.target.result);
                };
                reader.readAsDataURL(file);
            }
        });

        // Search members functionality
        $("#searchMembers").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $("table tbody tr").filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });

        // Edit team form submission
        $("#editTeamForm").submit(function(e) {
            e.preventDefault();

            // Show loading state
            var saveBtn = $("#saveTeamBtn");
            var originalBtnText = saveBtn.html();
            saveBtn.html('<i class="fas fa-spinner fa-spin"></i> Saving...').prop('disabled', true);

            var formData = new FormData(this);

            $.ajax({
                url: "{{ route('webapi.updateTeam') }}",
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    if (response.status == 200) {
                        Swal.fire({
                            icon: "success",
                            title: "Success",
                            text: response.message,
                            confirmButtonText: '<i class="fas fa-check-circle"></i> OK'
                        }).then(function() {
                            window.location.href = "{{ route('dashboard.teamdetails', $team_id) }}";
                        });
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: response.message,
                            confirmButtonText: '<i class="fas fa-check-circle"></i> OK'
                        });
                        saveBtn.html(originalBtnText).prop('disabled', false);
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
                        confirmButtonText: '<i class="fas fa-check-circle"></i> OK'
                    });
                    saveBtn.html(originalBtnText).prop('disabled', false);
                }
            });
        });

        // Delete team
        $("#deleteTeam").click(function() {
            Swal.fire({
                title: '<i class="fas fa-trash-alt me-2"></i> Delete Team',
                text: "Are you sure you want to delete this team? This action cannot be undone.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: '<i class="fas fa-trash-alt"></i> Yes, delete team',
                cancelButtonText: '<i class="fas fa-times-circle"></i> Cancel',
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading state
                    var btn = $(this);
                    var originalBtnText = btn.html();
                    btn.html('<i class="fas fa-spinner fa-spin"></i> Deleting...').prop('disabled', true);

                    $.ajax({
                        url: "{{ route('webapi.deleteTeam') }}",
                        type: "POST",
                        data: {
                            team_id: {{$team_id}},
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            if (response.status == 200) {
                                Swal.fire({
                                    icon: "success",
                                    title: "Success",
                                    text: response.message,
                                    confirmButtonText: '<i class="fas fa-check-circle"></i> OK'
                                }).then(function() {
                                    window.location.href = "{{ route('dashboard.myteams') }}";
                                });
                            } else {
                                Swal.fire({
                                    icon: "error",
                                    title: "Error",
                                    text: response.message,
                                    confirmButtonText: '<i class="fas fa-check-circle"></i> OK'
                                });
                                btn.html(originalBtnText).prop('disabled', false);
                            }
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: "error",
                                title: "Server Error",
                                text: "An error occurred. Please try again.",
                                confirmButtonText: '<i class="fas fa-check-circle"></i> OK'
                            });
                            btn.html(originalBtnText).prop('disabled', false);
                        }
                    });
                }
            });
        });

        // Mark captain functionality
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
                                    confirmButtonText: '<i class="fas fa-check-circle"></i> OK'
                                }).then(() => {
                                    window.location.reload();
                                });
                            } else {
                                Swal.fire({
                                    icon: "error",
                                    title: "Error",
                                    text: response.message,
                                    confirmButtonText: '<i class="fas fa-check-circle"></i> OK'
                                });
                                that.html(originalBtnText).prop('disabled', false);
                            }
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: "error",
                                title: "Server Error",
                                text: "An error occurred. Please try again.",
                                confirmButtonText: '<i class="fas fa-check-circle"></i> OK'
                            });
                            that.html(originalBtnText).prop('disabled', false);
                        }
                    });
                }
            });
        });

        // Remove member functionality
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
                                    confirmButtonText: '<i class="fas fa-check-circle"></i> OK'
                                }).then(() => {
                                    window.location.reload();
                                });
                            } else {
                                Swal.fire({
                                    icon: "error",
                                    title: "Error",
                                    text: response.message,
                                    confirmButtonText: '<i class="fas fa-check-circle"></i> OK'
                                });
                                that.html(originalBtnText).prop('disabled', false);
                            }
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: "error",
                                title: "Server Error",
                                text: "An error occurred. Please try again.",
                                confirmButtonText: '<i class="fas fa-check-circle"></i> OK'
                            });
                            that.html(originalBtnText).prop('disabled', false);
                        }
                    });
                }
            });
        });
    });
</script>
@endsection