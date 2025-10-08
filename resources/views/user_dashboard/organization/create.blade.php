@extends('layouts.userdashbaord')

@section('title', __('Add New Organization'))
@section('extracsslibrary')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets_dashboard/css/summernote.min.css') }}">
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/vanillajs-datepicker@1.3.4/dist/css/datepicker.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
    <style>
        .step-wizard {
            width: 100%;
            margin: 20px auto;
        }
        .step-wizard-list {
            display: flex;
            padding: 20px 10px;
            position: relative;
            z-index: 10;
        }
        .step-wizard-item {
            padding: 0 20px;
            flex-basis: 0;
            flex-grow: 1;
            max-width: 100%;
            display: flex;
            flex-direction: column;
            text-align: center;
            position: relative;
            min-width: 170px;
        }
        .step-wizard-item + .step-wizard-item:after {
            content: "";
            position: absolute;
            left: 0;
            top: 19px;
            width: 100%;
            height: 2px;
            background: #474D56;
            transform: translateX(-50%);
            z-index: -10;
        }
        .progress-count {
            height: 40px;
            width: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-weight: 600;
            margin: 0 auto;
            position: relative;
            z-index: 10;
            color: #ffffff;
            font-size: 16px;
        }
        .progress-count:after {
            content: "";
            height: 40px;
            width: 40px;
            background: #1c1f2c;
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            border-radius: 50%;
            z-index: -10;
            border: 2px solid #474D56;
            transition: all 0.3s ease;
        }

        .progress-label {
            font-size: 14px;
            font-weight: 600;
            margin-top: 10px;
            color: #474D56;
            transition: all 0.3s ease;
        }

        /* Active state */
        .current-item .progress-count:after {
            border-color: #6366f1;
            background: #1c1f2c;
        }
        .current-item .progress-label {
            color: #6366f1;
        }

        /* Completed state */
        .completed-item .progress-count {
            color: transparent;
        }
        .completed-item .progress-count:before {
            content: "✅";
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            color: #ffffff;
            font-size: 20px;
        }
        .completed-item .progress-count:after {
            background: #00c61b;
            border-color: #00c61b;
        }
        .completed-item .progress-label {
            color: #00c61b;
        }
        .completed-item + .step-wizard-item:after {
            background: #00c61b;
        }

        /* Upcoming/inactive state */
        .step-wizard-item:not(.current-item):not(.completed-item) .progress-count:after {
            background: #1c1f2c;
            border-color: #474D56;
        }
        .form-section {
            display: none;
        }
        .form-section.current {
            display: block;
        }
        .card-selected {
            border: 2px solid #6366f1 !important;
        }
        .datepicker-input {
            background-color: #fff;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            padding: 0.375rem 0.75rem;
        }
        .datepicker-dropdown {
            z-index: 9999 !important;
        }
        .ui-timepicker-container {
            z-index: 9999 !important;
        }
        /* Additional Summernote Dark Theme Styles */
        .note-editor.note-frame {
            border-color: #3a3f48;
            border-radius: 8px;
        }
        .note-editor.note-frame .note-editing-area {
            background-color: #2a2d35;
        }
        .note-editor.note-frame .note-statusbar {
            background-color: #1a1d21;
        }
        .note-editor.note-frame .note-editable {
            background-color: #2a2d35;
            color: #fff;
        }
        .note-editor.note-frame .note-toolbar {
            background-color: #1a1d21;
            border-color: #3a3f48;
        }
        .note-editor.note-frame .note-btn {
            background-color: #2a2d35;
            color: #fff;
            border-color: #3a3f48;
        }
        .note-editor.note-frame .note-btn:hover {
            background-color: #3a3f48;
            color: #fff;
        }
        .note-editor.note-frame .note-dropdown-menu {
            background-color: #2a2d35;
            border-color: #3a3f48;
        }
        .note-editor.note-frame .note-dropdown-item {
            color: #fff;
        }
        .note-editor.note-frame .note-dropdown-item:hover {
            background-color: #3a3f48;
        }
        /* Updated Social Media Section Styles */
        .social-media-section {
            border-radius: 15px;
            padding: 15px 5px;
            margin-bottom: 20px;
        }

        .social-media-card {
            background: transparent;
            padding: 15px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }

        .social-icon {
            font-size: 20px;
            margin-right: 10px;
            vertical-align: middle;
            opacity: 0.9;
        }

        .social-input {
           
            border: 2px solid #2f3337 !important;
            color: var(--bs-body-color, #ffffff) !important;
            border-radius: 6px !important;
            padding: 12px 15px !important;
            transition: all 0.2s ease-in-out !important;
            width: 100% !important;
            font-size: 0.95rem !important;
            height: 45px !important;
            line-height: 1.3 !important;
        }

        .social-input:hover {
            border-color: #3f444a !important;
        }

        .social-input:focus {
            border-color: var(--bs-primary, #6366f1) !important;
            box-shadow: 0 0 0 1px rgba(99, 102, 241, 0.1) !important;
            outline: none !important;
            background: var(--bs-body-bg, #151824) !important;
        }

        .social-input::placeholder {
            color: #6c757d !important;
            font-size: 0.9rem;
            opacity: 0.7;
        }

        .social-label {
            font-weight: 500;
            /* color: var(--bs-body-color, #ffffff); */
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            font-size: 0.95rem;
            opacity: 0.95;
            letter-spacing: 0.3px;
        }

        /* Updated brand colors */
        .discord { color: #7289da; }
        .twitch { color: #9146ff; }
        .youtube { color: #ff0000; }
        .facebook { color: #1877f2; }
        .instagram { color: #e4405f; }
        .website { color: #6366f1; }
        .email { color: #00b4d8; }
        .smashcast { color: #00ff00; }

        /* Section title styles */
        .section-title {
            font-size: 1.25rem;
            margin-bottom: 2rem;
            /* color: var(--bs-body-color, #ffffff); */
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        .section-description {
            color: var(--bs-text-muted, rgba(255, 255, 255, 0.6));
            font-size: 0.9rem;
        }

        /* Form group spacing */
        .form-group {
            margin-bottom: 1.5rem;
        }

        /* Button styles */
        .btn {
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 500;
            letter-spacing: 0.3px;
        }

        .btn i {
            margin-right: 8px;
        }
    </style>
@endsection
@section('main_content')
<div class="container-fluid content-inner pb-0">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header border-bottom pb-3">
                    <h4 class="card-title text-white">Creating a new tournament</h4>
                </div>

                <div class="card-body">
                    <div class="container">
                        <div class="step-wizard">
                            <ul class="step-wizard-list">
                                <li class="step-wizard-item current-item">
                                    <span class="progress-count">1</span>
                                    <span class="progress-label">Basic Information</span>
                                </li>
                                <li class="step-wizard-item">
                                    <span class="progress-count">2</span>
                                    <span class="progress-label">Social Links</span>
                                </li>
                            </ul>
                        </div>

                        <form id="create_org" class="my-2 py-2" method="post" enctype="multipart/form-data">
                            @csrf

                            <!-- Step 1: Select Organization -->
                            <div class="form-section current" id="step-1">
                               
                                <div class="row">
                                    <h5 class="mb-3">Basic Information</h5>
                                    <hr />
                                </div>

                                <div class="form-group mb-3">
                                    <label class="form-label" for="name">Organization Name</label>
                                    <input type="text" name="name" id="name" class="form-control" required minlength="5">
                                    <div class="invalid-feedback">Please enter an organization name.</div>
                                </div>

                                <div class="form-group mb-3">
                                    <label>Organization Type</label><br>
                                    <div class="form-check form-check-inline">
                                        <input type="radio" class="form-check-input" id="personal" name="type" value="1" required>
                                        <label class="form-check-label" for="personal">Personal</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input type="radio" class="form-check-input" id="business" name="type" value="2" required>
                                        <label class="form-check-label" for="business">Business</label>
                                    </div>
                                    <div class="invalid-feedback d-block" id="type-error"></div>
                                </div>

                                <div class="form-group mb-3">
                                    <label class="form-label" for="logo">Organization Logo</label>
                                    <input type="file" name="logo" id="logo" class="form-control" accept="image/*" required>
                                    <div class="invalid-feedback">Please upload an organization logo.</div>
                                </div>

                                <div class="form-group mb-3">
                                    <label class="form-label" for="description">Description</label>
                                    <textarea name="description" id="description" class="form-control" rows="4" required></textarea>
                                    <div class="invalid-feedback">Please provide a description.</div>
                                </div>
                              
                                <button type="button" class="btn w-100 btn-primary next-btn">Next</button>
                            </div>

                            <!-- Step 2: Social Links -->
                            <div class="form-section" id="step-2">
                                <div class="row mb-4">
                                    <div class="col-12">
                                        <h5 class="section-title">Social Media & Contact Information</h5>
                                        <p class="section-description">Connect your organization with your community across different platforms</p>
                                    </div>
                                </div>

                                <div class="social-media-section">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="social-media-card">
                                                <label class="social-label">
                                                    <i class="bi bi-discord social-icon discord"></i>
                                                    Discord Server
                                                </label>
                                                <input type="url" name="discord_invite_link" id="discord_invite_link" 
                                                       class="form-control " 
                                                       placeholder="https://discord.gg/your-server">
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="social-media-card">
                                                <label class="social-label">
                                                    <i class="bi bi-twitch social-icon twitch"></i>
                                                    Twitch Channel
                                                </label>
                                                <input type="text" name="twitch_username" id="twitch_username" 
                                                       class="form-control " 
                                                       placeholder="your_twitch_username">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="social-media-card">
                                                <label class="social-label">
                                                    <i class="bi bi-youtube social-icon youtube"></i>
                                                    YouTube Channel
                                                </label>
                                                <input type="url" name="youtube" id="youtube" 
                                                       class="form-control " 
                                                       placeholder="https://youtube.com/c/your-channel">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="social-media-card">
                                                <label class="social-label">
                                                    <i class="bi bi-facebook social-icon facebook"></i>
                                                    Facebook Page
                                                </label>
                                                <input type="url" name="facebook" id="facebook" 
                                                       class="form-control " 
                                                       placeholder="https://facebook.com/your-page">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="social-media-card">
                                                <label class="social-label">
                                                    <i class="bi bi-instagram social-icon instagram"></i>
                                                    Instagram Profile
                                                </label>
                                                <input type="url" name="instagram" id="instagram" 
                                                       class="form-control " 
                                                       placeholder="https://instagram.com/your-profile">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="social-media-card">
                                                <label class="social-label">
                                                    <i class="bi bi-globe social-icon website"></i>
                                                    Website
                                                </label>
                                                <input type="url" name="website" id="website" 
                                                       class="form-control " 
                                                       placeholder="https://your-website.com">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="social-media-card">
                                                <label class="social-label">
                                                    <i class="bi bi-envelope social-icon email"></i>
                                                    Contact Email
                                                </label>
                                                <input type="email" name="email" id="email" 
                                                       class="form-control " 
                                                       placeholder="contact@your-org.com">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="social-media-card">
                                                <label class="social-label">
                                                    <i class="bi bi-broadcast social-icon smashcast"></i>
                                                    Smashcast
                                                </label>
                                                <input type="text" name="smashcast" id="smashcast" 
                                                       class="form-control " 
                                                       placeholder="your_smashcast_username">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-4">
                                    <div class="col-md-6">
                                        <button type="button" class="btn btn-secondary w-100 prev-btn">
                                            <i class="bi bi-arrow-left"></i> Previous
                                        </button>
                                    </div>
                                    <div class="col-md-6">
                                        <button type="submit" class="btn btn-primary w-100" id="submit-btn">
                                            <i class="bi bi-check2-circle"></i> Create Organization
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('extraJs')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    let currentStep = 1;
    const totalSteps = 2;
    
    function updateStepStates(step) {
        $('.step-wizard-item').removeClass('current-item completed-item');
        
        // Mark all previous steps as completed
        for(let i = 1; i < step; i++) {
            $(`.step-wizard-item:nth-child(${i})`).addClass('completed-item');
        }
        
        // Mark current step as active
        $(`.step-wizard-item:nth-child(${step})`).addClass('current-item');
    }
    
    // Next button click
    $('.next-btn').on('click', function() {
        if (validateStep(currentStep)) {
            if (currentStep < totalSteps) {
                currentStep++;
                showStep(currentStep);
                updateStepStates(currentStep);
            }
        }
    });
    
    // Previous button click
    $('.prev-btn').on('click', function() {
        if (currentStep > 1) {
            currentStep--;
            showStep(currentStep);
            updateStepStates(currentStep);
        }
    });

    // Initialize first step
    updateStepStates(currentStep);

    // Validation for each step
    function validateStep(step) {
        if (step === 1) {
            var orgName = $('#name').val();
            if (!orgName || orgName.length < 5) {
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    text: 'Organization name must be at least 5 characters long.',
                });
                $('#name').focus();
                return false;
            }
            else if (!$('input[name="type"]:checked').val()) {
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    text: 'Please select an organization type',
                });
                $('#personal').focus();
                return false;
            }
            else if ($('#logo')[0].files.length === 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    text: 'Please upload the organization profile.',
                });
                $('#logo').focus();  // Focus the file input field
                return false;
            }
            return true;
        } else if (step === 2) {
            // if (!$('input[name="game_id"]:checked').val()) {
            //     Swal.fire({
            //         icon: 'error',
            //         title: 'Validation Error',
            //         text: 'Please select a game',
            //     });
            //     return false;
            // }
            // return true;
        } return true;
    }
    $('#create_org').submit(function (e) {
            e.preventDefault();
            
            // Show loading state
            $('button[type="submit"]').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Creating...');
            
            // Clear previous validation errors
            $('input, textarea').removeClass('is-invalid');
            $('.form-check').removeClass('is-invalid');
            $('#type-error').text('');
            
            // Validate Step 1 fields
            if (!validateStep()) {
                showStep(1);
                // $('button[type="submit"]').prop('disabled', false).text('Create Organization');
                return false;
            }
            
            // Validate Step 2 fields
            // if (!validateStep2()) {
            //     $('button[type="submit"]').prop('disabled', false).text('Create Organization');
            //     return false;
            // }

            var formData = new FormData(this);
            $.ajax({
                type: 'POST',
                url: "{{ route('webapi.addorganization') }}",
                data: formData,
                contentType: false,
                processData: false,
                success: function (response) {
                    alert(response.message);
                    window.location.href = "{{ route('dashboard.my-organizations') }}";
                },
                error: function (xhr) {
                    console.error(xhr.responseText);
                    $('button[type="submit"]').prop('disabled', false).text('Create Organization');
                    
                    // Try to parse error response
                    try {
                        var errorResponse = JSON.parse(xhr.responseText);
                        if (errorResponse.errors) {
                            // Display first error message
                            alert(Object.values(errorResponse.errors)[0][0]);
                        } else if (errorResponse.message) {
                            alert(errorResponse.message);
                        } else {
                            alert('An error occurred. Please try again.');
                        }
                    } catch (e) {
                        alert('An error occurred. Please try again.');
                    }
                }
            });
        });
    showStep(1);
});

function showStep(step) {
    $('.form-section').removeClass('current');
    $('#step-' + step).addClass('current');
    currentStep = step;
}
</script>
@endsection

