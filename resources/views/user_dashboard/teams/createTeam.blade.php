@extends('layouts.userdashbaord')
@section('title', __('Create New Team'))

@section('main_content')
<!-- Breadcrumb Section -->
<div class="page-breadcrumb bg-white mb-4">
    <div class="row">
        <div class="col-lg-5 align-self-center">
            <h4 class="page-title text-truncate text-dark font-weight-medium mb-1">Create New Team</h4>
            <div class="d-flex align-items-center">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb m-0 p-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-muted">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('dashboard.myteams') }}" class="text-muted">My Teams</a></li>
                        <li class="breadcrumb-item text-muted active" aria-current="page">Create Team</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-sm-12">
            <div class="card shadow-sm">
                <div class="card-header pb-2 d-flex justify-content-between align-items-center bg-gradient-primary text-white">
                    <h4 class="fs-20 mb-0"><i class="fas fa-plus-circle me-2"></i> Create New Team</h4>
                </div>
                <div class="card-body pt-4">
                    <div class="row">
                        <div class="col-lg-4 mb-4">
                            <div class="team-info-card bg-light rounded shadow-sm p-4 mb-4">
                                <h5 class="mb-3"><i class="fas fa-info-circle me-2 text-primary"></i> Team Creation Guide</h5>
                                <div class="team-guide-steps">
                                    <div class="guide-step mb-3 d-flex">
                                        <div class="step-number bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 30px; height: 30px; flex-shrink: 0;">1</div>
                                        <div>
                                            <h6 class="mb-1">Choose a Game</h6>
                                        </div>
                                    </div>
                                    <div class="guide-step mb-3 d-flex">
                                        <div class="step-number bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 30px; height: 30px; flex-shrink: 0;">2</div>
                                        <div>
                                            <h6 class="mb-1">Name Your Team</h6>
                                            <p class="text-muted mb-0 small">Create a memorable and unique team name</p>
                                        </div>
                                    </div>
                                    <div class="guide-step mb-3 d-flex">
                                        <div class="step-number bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 30px; height: 30px; flex-shrink: 0;">3</div>
                                        <div>
                                            <h6 class="mb-1">Add Team Description</h6>
                                        </div>
                                    </div>
                                    <div class="guide-step d-flex">
                                        <div class="step-number bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 30px; height: 30px; flex-shrink: 0;">4</div>
                                        <div>
                                            <h6 class="mb-1">Upload Team Logo</h6>
                                            <p class="text-muted mb-0 small">Add a visual identity to your team</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="team-benefits-card bg-light rounded shadow-sm p-4">
                                <h5 class="mb-3"><i class="fas fa-star me-2 text-warning"></i> Benefits of Creating a Team</h5>
                                <ul class="benefits-list ps-3">
                                    <li class="mb-2">
                                        <div class="d-flex">
                                            <i class="fas fa-trophy text-success mt-1 me-2"></i>
                                            <span>Participate in tournaments together</span>
                                        </div>
                                    </li>
                                    <li class="mb-2">
                                        <div class="d-flex">
                                            <i class="fas fa-users text-primary mt-1 me-2"></i>
                                            <span>Build a community of like-minded players</span>
                                        </div>
                                    </li>
                                    <li class="mb-2">
                                        <div class="d-flex">
                                            <i class="fas fa-chart-line text-info mt-1 me-2"></i>
                                            <span>Track team performance and growth</span>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="d-flex">
                                            <i class="fas fa-comment-dots text-warning mt-1 me-2"></i>
                                            <span>Team communication and coordination</span>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                            
                            <div class="logo-preview mt-4 bg-light rounded shadow-sm p-4 text-center d-none d-lg-block">
                                <h5 class="mb-3"><i class="fas fa-image me-2 text-primary"></i> Logo Preview</h5>
                                <div class="preview-container bg-white rounded d-flex align-items-center justify-content-center mx-auto" style="height: 200px; width: 200px;">
                                    <img id="logo-preview" src="{{ asset('assets/images/placeholder-image.png') }}" class="img-fluid" style="max-height: 180px; max-width: 180px;">
                                </div>
                                <div class="small text-muted mt-2">
                                    <i class="fas fa-info-circle me-1"></i> Upload a square image for best results
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-8">
                            <form id="createTeamForm" method="post" enctype="multipart/form-data">
                                @csrf
                                <meta name="csrf-token" content="{{ csrf_token() }}">
                                
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="teamname" class="form-label fw-bold">
                                                <i class="fas fa-flag me-1 text-primary"></i> Team Name <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" class="form-control" id="teamname" name="teamname" required placeholder="Enter team name">
                                            <div class="form-text">
                                                <i class="fas fa-info-circle me-1"></i> Choose a name that represents your team's identity
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="game_id" class="form-label fw-bold">
                                                <i class="fas fa-gamepad me-1 text-primary"></i> Team Game <span class="text-danger">*</span>
                                            </label>
                                            <select class="form-select" id="game_id" name="game_id" required>
                                                <option value="">Select Game</option>
                                                @foreach($games as $game)
                                                <option value="{{ $game->id }}">{{ $game->game_name }}</option>
                                                @endforeach
                                            </select>
                                            <div class="form-text">
                                                <i class="fas fa-info-circle me-1"></i> Select the main game your team competes in
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-group mb-4">
                                    <label for="about" class="form-label fw-bold">
                                        <i class="fas fa-info-circle me-1 text-primary"></i> Team Description
                                    </label>
                                    <textarea class="form-control" id="about" name="about" rows="4" placeholder="Tell us about your team..."></textarea>
                                    <div class="form-text">
                                        <i class="fas fa-info-circle me-1"></i> Describe your team's goals, playstyle, and recruitment needs
                                    </div>
                                </div>
                                
                                <div class="form-group mb-4">
                                    <label for="teamlogo" class="form-label fw-bold">
                                        <i class="fas fa-image me-1 text-primary"></i> Team Logo
                                    </label>
                                    <input type="file" class="form-control" id="teamlogo" name="teamlogo" accept="image/*">
                                    <div class="form-text">
                                        <i class="fas fa-info-circle me-1"></i> Upload a square image for best results (PNG or JPG)
                                    </div>
                                    
                                    <div class="logo-preview mt-3 d-block d-lg-none text-center">
                                        <div class="preview-container bg-light rounded d-flex align-items-center justify-content-center mx-auto" style="height: 150px; width: 150px;">
                                            <img id="mobile-logo-preview" src="{{ asset('assets/images/placeholder-image.png') }}" class="img-fluid" style="max-height: 130px; max-width: 130px;">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="rules-agreement mb-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="agreeRules" required>
                                        <label class="form-check-label" for="agreeRules">
                                            I agree to follow the <a href="#" data-bs-toggle="modal" data-bs-target="#teamRulesModal">team creation rules</a> and community guidelines
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('dashboard.myteams') }}" class="btn btn-light">
                                        <i class="fas fa-arrow-left me-1"></i> Back to Teams
                                    </a>
                                    <button type="submit" class="btn btn-primary" id="createTeamBtn">
                                        <i class="fas fa-plus-circle me-1"></i> Create Team
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Team Rules Modal -->
<div class="modal fade" id="teamRulesModal" tabindex="-1" aria-labelledby="teamRulesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="teamRulesModalLabel"><i class="fas fa-book me-2"></i> Team Creation Rules</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="rules-list">
                    <div class="rule-item mb-3">
                        <h6><i class="fas fa-check-circle text-success me-2"></i> Team Names</h6>
                        <p class="small text-muted mb-0">Team names must not contain offensive language, hate speech, or inappropriate content.</p>
                    </div>
                    <div class="rule-item mb-3">
                        <h6><i class="fas fa-check-circle text-success me-2"></i> Team Logos</h6>
                        <p class="small text-muted mb-0">Logos must be appropriate and not infringe on copyrighted material without permission.</p>
                    </div>
                    <div class="rule-item mb-3">
                        <h6><i class="fas fa-check-circle text-success me-2"></i> Team Communication</h6>
                        <p class="small text-muted mb-0">Team communication must follow community guidelines and maintain a respectful environment.</p>
                    </div>
                    <div class="rule-item">
                        <h6><i class="fas fa-check-circle text-success me-2"></i> Team Management</h6>
                        <p class="small text-muted mb-0">Team captains are responsible for managing their team members and ensuring compliance with platform rules.</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">
                    <i class="fas fa-thumbs-up me-1"></i> Understood
                </button>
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
                    $("#mobile-logo-preview").attr("src", event.target.result);
                };
                reader.readAsDataURL(file);
            }
        });

        // Create team form submission
        $("#createTeamForm").submit(function(e) {
            e.preventDefault();
            
            // Validate form
            if (!$("#teamname").val().trim()) {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: "Please enter a team name",
                    confirmButtonText: '<i class="fas fa-check-circle"></i> OK'
                });
                return false;
            }
            
            if (!$("#game_id").val()) {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: "Please select a game for your team",
                    confirmButtonText: '<i class="fas fa-check-circle"></i> OK'
                });
                return false;
            }
            
            if (!$("#agreeRules").prop('checked')) {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: "Please agree to the team creation rules",
                    confirmButtonText: '<i class="fas fa-check-circle"></i> OK'
                });
                return false;
            }
            
            // Show loading state
            var createBtn = $("#createTeamBtn");
            var originalBtnText = createBtn.html();
            createBtn.html('<i class="fas fa-spinner fa-spin"></i> Creating...').prop('disabled', true);
            
            var formData = new FormData(this);
            
            $.ajax({
                url: "{{ route('webapi.createTeam') }}",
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
                            window.location.href = "{{ route('dashboard.myteams') }}";
                        });
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: response.message,
                            confirmButtonText: '<i class="fas fa-check-circle"></i> OK'
                        });
                        createBtn.html(originalBtnText).prop('disabled', false);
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
                    createBtn.html(originalBtnText).prop('disabled', false);
                }
            });
        });
    });
</script>
@endsection 