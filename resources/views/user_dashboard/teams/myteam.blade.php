@extends('layouts.userdashbaord')

@section('title', __('My Teams'))

@section('main_content')
    <!-- Main Container -->
    <div class="container-fluid">
        <!-- Breadcrumb -->
        <div class="row">
            <div class="col-12">
                <div class="card-info shadow-none position-relative overflow-hidden mb-4">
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
                                        <li class="breadcrumb-item text-primary active" aria-current="page">My Teams</li>
                                    </ol>
                                </nav>
                            </div>
                            <div class="col-3">
                                <div class="text-end">
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#largeModal">
                                        <i class="fas fa-plus-circle me-1"></i> Create New Team
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Teams Section -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card shadow-sm">
                    <div class="card-header pb-2 d-flex justify-content-between align-items-center bg-gradient-primary text-white">
                        <h4 class="fs-20 mb-0"><i class="fas fa-users me-2"></i> My Teams</h4>
                    </div>
                    <div class="card-body pt-4">
                        <meta name="csrf-token" content="{{ csrf_token() }}">
                        
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                                    <input type="text" class="form-control" id="team-search" placeholder="Search teams...">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-gamepad"></i></span>
                                    <select class="form-select" id="game-filter">
                                        <option value="">All Games</option>
                                        @foreach ($games as $game)
                                        <option value="{{ $game->id }}">{{ $game->game_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="team-container">
                            @if (!empty($teams) && count($teams) > 0)
                            <div class="row" id="team-cards">
                                @foreach ($teams as $team)
                                <div class="col-xl-4 col-lg-4 col-md-6 mb-4 team-card" data-game="{{ $team->game_id }}">
                                    <div class="card h-100 border-0 shadow-sm hover-shadow">
                                        <div class="team-banner d-flex justify-content-center align-items-center" style="height: 160px;">
                                            <img src="{{ getMedia($team->logo) }}" alt="{{ $team->name }}" class="img-fluid" style="max-height: 140px; max-width: 90%;">
                                        </div>
                                        <div class="card-body">
                                            <h5 class="card-title text-truncate">{{ $team->name }}</h5>
                                            <p class="card-text small text-muted mb-2">
                                                <span class="badge bg-info">
                                                    <i class="fas fa-gamepad me-1"></i> {{ !empty($team->game) ? $team->game->game_name : 'None' }}
                                                </span>
                                                @if ($team->captain == Auth::id())
                                                <span class="badge bg-success">
                                                    <i class="fas fa-crown me-1"></i> Captain
                                                </span>
                                                @else
                                                <span class="badge bg-secondary">
                                                    <i class="fas fa-user me-1"></i> Member
                                                </span>
                                                @endif
                                            </p>
                                            <p class="card-text small">
                                                <i class="fas fa-info-circle text-muted me-1"></i>
                                                {{ Str::limit($team->about, 60) ?: 'No description available' }}
                                            </p>
                                        </div>
                                        <div class="card-footer border-0 ">
                                            <div class="btn-group w-100">
                                                <a href="{{ route('dashboard.teamdetails', $team->id) }}" class="btn btn-sm btn-outline-info">
                                                    <i class="fas fa-eye"></i> Details
                                                </a>
                                                @if ($team->captain == Auth::id())
                                                <a href="{{ route('dashboard.editTeam', $team->id) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <button class="btn btn-sm btn-outline-danger deleteTeam" data-team_id="{{ $team->id }}">
                                                    <i class="fas fa-trash-alt"></i> Delete
                                                </button>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @else
                            <div class="text-center py-5">
                                <i class="fas fa-users text-muted" style="font-size: 4rem;"></i>
                                <h5 class="mt-3">No teams found</h5>
                                <p class="text-muted">Create a new team or join one to get started!</p>
                                <button type="button" class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#largeModal">
                                    <i class="fas fa-plus-circle"></i> Create Your First Team
                                </button>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- Create Team Modal -->
<div class="modal fade" id="largeModal" tabindex="-1" aria-labelledby="largeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content shadow">
            <div class="modal-header bg-gradient-primary text-white">
                <h5 class="modal-title" id="exampleModalLabel">
                    <i class="fas fa-users me-2"></i> Create New Team
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="post" enctype="multipart/form-data" id="createTeam">
                <div class="modal-body p-4">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <!-- Game Selection -->
                            <div class="form-group mb-4">
                                <label for="game_id" class="form-label fw-bold text-white">
                                    <i class="fas fa-gamepad me-1"></i> Game <span class="text-danger">*</span>
                                </label>
                                <select name="game_id" id="game_id" class="form-control shadow-sm bg-dark text-white">
                                    <option value="">Select Game</option>
                                    @foreach ($games as $game)
                                        <option value="{{ $game->id }}">{{ $game->game_name }}</option>
                                    @endforeach
                                </select>
                                {{-- <div class="form-text text-white">
                                    <i class="fas fa-info-circle me-1"></i> Choose the game your team will participate in
                                </div> --}}
                            </div>

                            <!-- Team Name -->
                            <div class="form-group mb-4">
                                <label for="team_name" class="form-label fw-bold text-white">
                                    <i class="fas fa-tag me-1"></i> Team Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="name" id="team_name" class="form-control form-control-lg shadow-sm bg-dark text-white" placeholder="Enter Team name">
                                {{-- <div class="form-text text-white">
                                    <i class="fas fa-info-circle me-1"></i> Choose a unique and memorable name
                                </div> --}}
                            </div>

                            <!-- About Team -->
                            <div class="form-group mb-4">
                                <label for="team_about" class="form-label fw-bold text-white">
                                    <i class="fas fa-file-alt me-1"></i> About Team
                                </label>
                                <textarea name="about" id="team_about" class="form-control shadow-sm bg-dark text-white" rows="5" placeholder="Tell us about your team..."></textarea>
                                {{-- <div class="form-text text-white">
                                    <i class="fas fa-info-circle me-1"></i> Describe your team's goals and playing style
                                </div> --}}
                            </div>
                        </div>
                        <div class="col-md-6">
                            <!-- Team Logo Upload -->
                            <div class="form-group mb-3">
                                <label for="team_logo" class="form-label fw-bold text-white">
                                    <i class="fas fa-image me-1"></i> Team Logo
                                </label>
                                <input type="file" name="logo" id="team_logo" class="form-control shadow-sm bg-dark text-white" accept="image/*">
                                {{-- <div class="form-text text-white">
                                    <i class="fas fa-info-circle me-1"></i> Recommended size: 500x500 pixels
                                </div> --}}
                            </div>

                            <!-- Logo Preview -->
                            <div class="mt-3 text-center">
                                <div class="logo-preview-container rounded shadow-sm d-flex align-items-center justify-content-center mx-auto" style="height: 220px; width: 220px;">
                                    <img id="logo-preview" src="{{ asset('assets/images/placeholder.png') }}" class="img-fluid" style="max-height: 200px; max-width: 200px;">
                                </div>
                                <div class="form-text mt-2 text-white">
                                    <i class="fas fa-eye me-1"></i> Preview of your team logo
                                </div>
                            </div>

                            <!-- Important Info -->
                            <div class="team-create-info mt-4">
                                <div class="alert alert-info">
                                    <h6 class="alert-heading">
                                        <i class="fas fa-info-circle me-1"></i> Important Information
                                    </h6>
                                    <ul class="mb-0 ps-3 small">
                                        <li>You will be automatically assigned as team captain</li>
                                        <li>You can invite other players after creating the team</li>
                                        <li>Team names must be at least 5 characters long</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Create Team
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('extraJs')
<script src="{{ asset('assets/jquery.validate.min.js') }}"></script>
<script>
    $(document).ready(function() {
        // Logo preview
        $("#team_logo").change(function() {
            if (this.files && this.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#logo-preview').attr('src', e.target.result);
                }
                reader.readAsDataURL(this.files[0]);
            }
        });
        
        // Team search functionality
        $("#team-search").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $(".team-card").filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });
        
        // Game filter
        $("#game-filter").on("change", function() {
            var selectedGame = $(this).val();
            if (selectedGame === "") {
                $(".team-card").show();
            } else {
                $(".team-card").hide();
                $(".team-card[data-game='" + selectedGame + "']").show();
            }
        });

        // Form validation
        var form = $('#createTeam');
        form.validate({
            rules: {
                name: {
                    required: true,
                    minlength: 5,
                    maxlength: 50
                },
                game_id: {
                    required: true
                }
            },
            errorElement: 'div',
            errorClass: 'invalid-feedback',
            highlight: function(element) {
                $(element).closest('.form-control, .form-select').addClass('is-invalid');
            },
            unhighlight: function(element) {
                $(element).closest('.form-control, .form-select').removeClass('is-invalid');
            },
            messages: {
                name: {
                    required: "Please enter a team name",
                    minlength: "Team name must be at least 5 characters long",
                    maxlength: "Team name must be less than 50 characters long"
                },
                game_id: {
                    required: "Please select a game"
                }
            },
            submitHandler: function(form) {
                var formData = new FormData(form);
                
                // Show loading state
                $("#createTeam button[type='submit']").html('<i class="fas fa-spinner fa-spin"></i> Creating...').prop('disabled', true);

                $.ajax({
                    type: 'POST',
                    url: "{{ route('webapi.addTeam') }}",
                    data: formData,
                    contentType: false,
                    processData: false,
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
                                title: "Error while creating Team",
                                text: response.message,
                                showConfirmButton: true,
                                timer: 3000
                            });
                            // Reset button
                            $("#createTeam button[type='submit']").html('<i class="fas fa-save"></i> Create Team').prop('disabled', false);
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire({
                            icon: "error",
                            title: "Server Error",
                            text: "An error occurred. Please try again.",
                            showConfirmButton: true
                        });
                        // Reset button
                        $("#createTeam button[type='submit']").html('<i class="fas fa-save"></i> Create Team').prop('disabled', false);
                    }
                });
            }
        });

        $(".deleteTeam").click(function() {
            var that = $(this);
            var team_id = that.data('team_id');
            Swal.fire({
                title: 'Delete Team?',
                text: "Are you sure you want to delete this team? This action cannot be undone.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: '<i class="fas fa-trash-alt"></i> Yes, delete it!',
                cancelButtonText: '<i class="fas fa-times-circle"></i> Cancel',
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading state
                    that.html('<i class="fas fa-spinner fa-spin"></i>').prop('disabled', true);
                    
                    $.ajax({
                        type: "POST",
                        url: '{{ route("webapi.deleteTeam") }}',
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
                                    window.location.reload();
                                });
                            } else {
                                Swal.fire({
                                    icon: "error",
                                    title: "Error while deleting team",
                                    text: response.message,
                                    showConfirmButton: true,
                                    timer: 3000
                                });
                                // Reset button
                                that.html('<i class="fas fa-trash-alt"></i> Delete').prop('disabled', false);
                            }
                        },
                        error: function(xhr, status, error) {
                            Swal.fire({
                                icon: "error",
                                title: "Server Error",
                                text: "An error occurred. Please try again.",
                                showConfirmButton: true
                            });
                            // Reset button
                            that.html('<i class="fas fa-trash-alt"></i> Delete').prop('disabled', false);
                        }
                    });
                }
            });
        });
    });
</script>
@endsection