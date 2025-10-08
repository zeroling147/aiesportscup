@extends('layouts.auth.app')

@section('title', __('Register'))


@section('main_content')
<div class="auth-wrapper">
    <!-- Animated Background -->
    <div class="animated-bg">
        <div class="cube"></div>
        <div class="cube"></div>
        <div class="cube"></div>
        <div class="cube"></div>
        <div class="cube"></div>
    </div>

    <!-- Brand Logo -->
    <div class="auth-brand">
       <a href="/">
       <img src="{{ getMedia(getvalue('site_logo')) }}" 
             alt="{{ env('APP_NAME') }}" 
             class="brand-logo">
       </a>
    </div>

    <!-- Main Content -->
    <div class="auth-container">
        <!-- Left Side - Image -->
        <div class="auth-hero" data-aos="fade-right">
            <div class="hero-image">
                <img src="{{ getMedia(getvalue('register_background_image') ?: 'uploads/photos/home.jpeg') }}" 
                     alt="Register Hero"
                     class="img-fluid">
            </div>
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <h2 class="hero-title neon-text" data-aos="fade-up" data-aos-delay="100">{{ getvalue('register_title') ?: __('Join the Arena') }}</h2>
                <h3 class="hero-tagline" data-aos="fade-up" data-aos-delay="150">{{ getvalue('register_tagline') ?: __('CREATE YOUR LEGEND') }}</h3>
                <p class="hero-subtitle" data-aos="fade-up" data-aos-delay="200">{{ getvalue('register_subtitle') ?: __('Begin your journey to tournament glory today') }}</p>
                
                <!-- Gaming-themed decorative elements -->
                <div class="gaming-elements">
                    <div class="hex-grid">
                        <div class="hex hex1"></div>
                        <div class="hex hex2"></div>
                        <div class="hex hex3"></div>
                    </div>
                    <div class="floating-icon floating-icon-1">
                        <i class="fas fa-gamepad"></i>
                    </div>
                    <div class="floating-icon floating-icon-2">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <div class="floating-icon floating-icon-3">
                        <i class="fas fa-headset"></i>
                    </div>
                    <div class="floating-icon floating-icon-4">
                        <i class="fas fa-medal"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side - Registration Form -->
        <div class="auth-content" data-aos="fade-left">
            <div class="auth-card">
                <div class="card-glow"></div>
                <!-- Welcome Text -->
                <div class="auth-header">
                    <h1 class="auth-title">
                        {{ __('Create Account') }}
                    </h1>
                    <p class="auth-subtitle">
                        {{ __('Join') }} <span class="text-accent">{{ __(env('APP_NAME')) }}</span> {{ __('today') }}
                    </p>
                </div>

                <!-- Registration Form -->
                <form method="POST" action="{{ route('register') }}" class="auth-form" id="register-form">
                    @csrf
                    
                    <!-- Name Fields -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group" data-aos="fade-up" data-aos-delay="100">
                                <label class="form-label">{{ __('First Name') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="far fa-user"></i>
                                    </span>
                                    <input type="text" 
                                           name="first_name" 
                                           id="first-name-input"
                                           class="ps-0 form-control @error('first_name') is-invalid @enderror" 
                                           placeholder="{{ __('First Name') }}"
                                           value="{{ old('first_name') }}"
                                           minlength="2"
                                           maxlength="30"
                                           autofocus>
                                </div>
                                @error('first_name')
                                    <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group" data-aos="fade-up" data-aos-delay="100">
                                <label class="form-label">{{ __('Last Name') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="far fa-user"></i>
                                    </span>
                                    <input type="text" 
                                           name="last_name" 
                                           id="last-name-input"
                                           class="ps-0 form-control @error('last_name') is-invalid @enderror" 
                                           placeholder="{{ __('Last Name') }}"
                                           value="{{ old('last_name') }}"
                                           minlength="2"
                                           maxlength="30">
                                </div>
                                @error('last_name')
                                    <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Username Field -->
                    <div class="form-group" data-aos="fade-up" data-aos-delay="200">
                        <label class="form-label">{{ __('Username') }}</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="far fa-user-circle"></i>
                            </span>
                            <input type="text" 
                                   name="username" 
                                   id="username-input"
                                   class="ps-0 form-control @error('username') is-invalid @enderror" 
                                   placeholder="{{ __('Choose a username') }}"
                                   value="{{ old('username') }}"
                                   minlength="3"
                                   maxlength="20"
                                   pattern="^[a-zA-Z0-9]+$">
                        </div>
                        @error('username')
                            <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email Field -->
                    <div class="form-group" data-aos="fade-up" data-aos-delay="300">
                        <label class="form-label">{{ __('Email Address') }}</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="far fa-envelope"></i>
                            </span>
                            <input type="email" 
                                   name="email" 
                                   id="email-input"
                                   class="ps-0 form-control @error('email') is-invalid @enderror" 
                                   placeholder="{{ __('Enter your Email') }}"
                                   value="{{ old('email') }}">
                        </div>
                        @error('email')
                            <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password Field -->
                    <div class="form-group" data-aos="fade-up" data-aos-delay="400">
                        <label class="form-label">{{ __('Password') }}</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="far fa-lock-alt"></i>
                            </span>
                            <input type="password" 
                                   name="password" 
                                   id="password-input"
                                   class="ps-0 form-control @error('password') is-invalid @enderror" 
                                   placeholder="{{ __('Create a password') }}">
                            <button type="button" 
                                    class="btn btn-link toggle-password" 
                                    data-toggle="tooltip" 
                                    title="{{ __('Toggle Password') }}">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                        @enderror
                        <!-- Password Requirements -->
                        <div class="password-requirements mt-2">
                            <small class="text-muted">{{ __('Password must contain:') }}</small>
                            <ul class="requirements-list">
                                <li data-requirement="length"><i class="far fa-times-circle"></i> {{ __('At least 8 characters') }}</li>
                                <li data-requirement="uppercase"><i class="far fa-times-circle"></i> {{ __('One uppercase letter') }}</li>
                                <li data-requirement="lowercase"><i class="far fa-times-circle"></i> {{ __('One lowercase letter') }}</li>
                                <li data-requirement="number"><i class="far fa-times-circle"></i> {{ __('One number') }}</li>
                                <li data-requirement="special"><i class="far fa-times-circle"></i> {{ __('One special character') }}</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Confirm Password Field -->
                    <div class="form-group" data-aos="fade-up" data-aos-delay="500">
                        <label class="form-label">{{ __('Confirm Password') }}</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="far fa-lock-alt"></i>
                            </span>
                            <input type="password" 
                                   name="password_confirmation" 
                                   id="password-confirm-input"
                                   class="ps-0 form-control" 
                                   placeholder="{{ __('Confirm your password') }}">
                            <button type="button" 
                                    class="btn btn-link toggle-password" 
                                    data-toggle="tooltip" 
                                    title="{{ __('Toggle Password') }}">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Terms and Conditions -->
                    <div class="form-group" data-aos="fade-up" data-aos-delay="600">
                        <div class="form-check">
                            <input type="checkbox" 
                                   name="terms" 
                                   class="form-check-input @error('terms') is-invalid @enderror" 
                                   id="terms">
                            <label class="form-check-label" for="terms">
                                {{ __('I agree to the') }} <a href="{{ url('page/terms-conditions') }}" class="text-accent">{{ __('Terms of Service') }}</a> {{ __('and') }} <a href="{{ url('page/privacy-policy') }}" class="text-accent">{{ __('Privacy Policy') }}</a>
                            </label>
                            @error('terms')
                                <div class="invalid-feedback terms-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-accent btn-lg w-100 neon-btn" data-aos="fade-up" data-aos-delay="700">
                        {{ __('Create Account') }}
                        <i class="far fa-arrow-right ms-2"></i>
                    </button>
                </form>

                <!-- Additional Options -->
                <div class="auth-footer" data-aos="fade-up" data-aos-delay="800">
                    <div class="divider">
                        <span>{{ __('or sign up with') }}</span>
                    </div>
                    <div class="social-login">
                        <a class="btn btn-social btn-google" href="{{route('social_login')}}">
                            <i class="fab fa-google"></i>
                        </a>
                        {{-- <button class="btn btn-social btn-facebook">
                            <i class="fab fa-facebook-f"></i>
                        </button> --}}
                        {{-- <button class="btn btn-social btn-twitter">
                            <i class="fab fa-twitter"></i>
                        </button> --}}
                        {{-- <button class="btn btn-social btn-github">
                            <i class="fab fa-github"></i>
                        </button> --}}
                    </div>
                    <div class="text-center mt-4">
                        <p class="mb-0">{{ __('Already have an account?') }} <a href="{{ route('login') }}" class="text-accent font-weight-bold">{{ __('Sign In') }}</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection

@push('scripts')
<script src="{{ asset('assets/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script>
    $(document).ready(function() {
        // Initialize AOS
        if (typeof AOS !== 'undefined') {
            AOS.init({
                duration: 800,
                easing: 'ease-in-out',
                once: true
            });
        }

        // Add custom validation method for password requirements
        $.validator.addMethod("passwordPattern", function(value) {
            return /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*(),.?":{}|<>])[A-Za-z\d!@#$%^&*(),.?":{}|<>]{8,}$/.test(value);
        }, "{{ __('Password must meet all requirements') }}");

        // Add custom validation method for username pattern
        $.validator.addMethod("usernamePattern", function(value) {
            return /^[a-zA-Z0-9]+$/.test(value);
        }, "{{ __('Username can only contain letters and numbers') }}");

        // Add custom validation method for name pattern
        $.validator.addMethod("namePattern", function(value) {
            return /^[a-zA-Z\s-']+$/.test(value);
        }, "{{ __('Only letters, spaces, hyphens and apostrophes are allowed') }}");

        // Initialize form validation
        $("#register-form").validate({
            errorElement: 'div',
            errorClass: 'invalid-feedback',
            errorPlacement: function(error, element) {
                if (element.parent('.input-group').length) {
                    error.insertAfter(element.parent());
                } else {
                    error.insertAfter(element);
                }
            },
            highlight: function(element) {
                var $element = $(element);
                $element.addClass('is-invalid');
                if ($element.parent('.input-group').length) {
                    $element.parent('.input-group').addClass('is-invalid');
                }
            },
            unhighlight: function(element) {
                var $element = $(element);
                $element.removeClass('is-invalid');
                if ($element.parent('.input-group').length) {
                    $element.parent('.input-group').removeClass('is-invalid');
                }
            },
            rules: {
                first_name: {
                    required: true,
                    minlength: 2,
                    maxlength: 30,
                    namePattern: true
                },
                last_name: {
                    required: true,
                    minlength: 2,
                    maxlength: 30,
                    namePattern: true
                },
                username: {
                    required: true,
                    minlength: 3,
                    maxlength: 20,
                    usernamePattern: true
                },
                email: {
                    required: true,
                    email: true
                },
                password: {
                    required: true,
                    minlength: 8,
                    passwordPattern: true
                },
                password_confirmation: {
                    required: true,
                    equalTo: "#password-input"
                },
                terms: {
                    required: true
                }
            },
            messages: {
                first_name: {
                    required: "{{ __('First name is required') }}",
                    minlength: "{{ __('First name must be at least 2 characters') }}",
                    maxlength: "{{ __('First name cannot exceed 30 characters') }}"
                },
                last_name: {
                    required: "{{ __('Last name is required') }}",
                    minlength: "{{ __('Last name must be at least 2 characters') }}",
                    maxlength: "{{ __('Last name cannot exceed 30 characters') }}"
                },
                username: {
                    required: "{{ __('Username is required') }}",
                    minlength: "{{ __('Username must be at least 3 characters') }}",
                    maxlength: "{{ __('Username cannot exceed 20 characters') }}",
                    usernamePattern: "{{ __('Username can only contain letters and numbers') }}"
                },
                email: {
                    required: "{{ __('Email address is required') }}",
                    email: "{{ __('Please enter a valid email address') }}"
                },
                password: {
                    required: "{{ __('Password is required') }}",
                    minlength: "{{ __('Password must be at least 8 characters') }}"
                },
                password_confirmation: {
                    required: "{{ __('Please confirm your password') }}",
                    equalTo: "{{ __('Passwords do not match') }}"
                },
                terms: {
                    required: "{{ __('You must agree to the Terms of Service and Privacy Policy') }}"
                }
            },
            submitHandler: function(form) {
                const submitButton = $(form).find('button[type="submit"]');
                submitButton.prop('disabled', true)
                    .html(`<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                        {{ __('Creating Account...') }}`);
                form.submit();
            }
        });

        // Password requirements visual feedback
        $('#password-input').on('input', function() {
            const password = $(this).val();
            const requirements = {
                length: /.{8,}/,
                uppercase: /[A-Z]/,
                lowercase: /[a-z]/,
                number: /[0-9]/,
                special: /[!@#$%^&*(),.?":{}|<>]/
            };

            // Update requirement list icons
            $('.requirements-list li').each(function() {
                const requirement = $(this).data('requirement');
                const icon = $(this).find('i');
                
                if (requirements[requirement].test(password)) {
                    icon.removeClass('fa-times-circle').addClass('fa-check-circle text-success');
                    $(this).addClass('requirement-met');
                } else {
                    icon.removeClass('fa-check-circle text-success').addClass('fa-times-circle');
                    $(this).removeClass('requirement-met');
                }
            });
        });

        // Password toggle functionality
        $('.toggle-password').click(function() {
            const input = $(this).closest('.input-group').find('input');
            const type = input.attr('type') === 'password' ? 'text' : 'password';
            input.attr('type', type);
            
            const icon = $(this).find('i');
            icon.toggleClass('fa-eye fa-eye-slash');
        });

        // Add tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endpush

<style>
.password-requirements {
    font-size: 0.85rem;
    color: var(--text-color-muted);
}

.requirements-list {
    list-style: none;
    padding-left: 0;
    margin-top: 0.5rem;
}

.requirements-list li {
    margin-bottom: 0.25rem;
    display: flex;
    align-items: center;
    transition: all 0.3s ease;
}

.requirements-list li i {
    margin-right: 0.5rem;
    font-size: 0.9rem;
}

.requirements-list li.requirement-met {
    color: var(--accent-color);
}

.requirements-list li.requirement-met i {
    color: #00cc44;
}

.text-success {
    color: #00cc44 !important;
}

/* New styles for error handling */
.form-group {
    position: relative;
    margin-bottom: 1.5rem;
}

.input-group {
    position: relative;
    border-radius: 0.375rem;
    background: #242738;
    border: 1px solid #2f3446;
    transition: all 0.3s ease;
}

.input-group:focus-within {
    border-color: #0dcaf0;
    box-shadow: 0 0 0 0.2rem rgba(13, 202, 240, 0.25);
}

.input-group .form-control {
    background: transparent;
    border: none;
    padding-right: 2.5rem;
}

.input-group .form-control:focus {
    box-shadow: none;
}

.input-group-text {
    background: transparent;
    border: none;
    color: #6c757d;
}

.toggle-password {
    position: absolute !important;
    right: 0 !important;
    top: 50% !important;
    transform: translateY(-50%) !important;
    z-index: 4 !important;
    border: none !important;
    background: transparent !important;
    color: #6c757d !important;
    padding: 0.375rem 0.75rem !important;
    margin-right: 0 !important;
    transition: color 0.3s ease;
}

.toggle-password:hover {
    color: #0dcaf0 !important;
}

.toggle-password:focus {
    outline: none;
    box-shadow: none;
}

.invalid-feedback {
    display: block;
    width: 100%;
    margin-top: 0.25rem;
    font-size: 0.875rem;
    color: #ff3366;
}

.form-control.is-invalid {
    border-color: #ff3366;
    background-image: none;
}

.input-group.is-invalid {
    border-color: #ff3366;
}

.input-group.is-invalid .input-group-text {
    border-color: #ff3366;
    background-color: transparent;
}

.form-control.is-invalid:focus {
    border-color: #ff3366;
    box-shadow: 0 0 0 0.2rem rgba(255, 51, 102, 0.25);
}

/* Checkbox specific styles */
.form-check {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
}

.form-check-input {
    position: absolute;
    margin-top: 0.25rem;
    margin-left: -2rem;
    width: 1.25rem;
    height: 1.25rem;
    background-color: #242738;
    border: 1px solid #2f3446;
    border-radius: 0.25rem;
    cursor: pointer;
}

.form-check-label {
    color: #fff;
    cursor: pointer;
    font-size: 0.9rem;
    margin-bottom: 0;
    display: block;
}

.terms-error {
    margin-left: 0;
    margin-top: 0.5rem;
    display: block;
    color: #ff3366;
    font-size: 0.85rem;
}

.form-check-input.is-invalid {
    border-color: #ff3366;
}

.form-check-input.is-invalid:focus {
    box-shadow: 0 0 0 0.2rem rgba(255, 51, 102, 0.25);
}

.form-check-input:checked {
    background-color: #0dcaf0;
    border-color: #0dcaf0;
}

.form-check-input:focus {
    border-color: #0dcaf0;
    box-shadow: 0 0 0 0.2rem rgba(13, 202, 240, 0.25);
}

.form-check-label a {
    color: #0dcaf0;
    text-decoration: none;
    transition: color 0.2s ease;
}

.form-check-label a:hover {
    color: #3dd5f3;
    text-decoration: underline;
}

/* Rest of the dark theme styles */
.form-control {
    background-color: #242738;
    border: 1px solid #2f3446;
    color: #fff;
}

.form-control:focus {
    background-color: #242738;
    border-color: #0dcaf0;
    color: #fff;
}

.input-group-text {
    background-color: #242738;
    border: 1px solid #2f3446;
    color: #6c757d;
}

.invalid-feedback {
    color: #ff3366;
    font-size: 0.85rem;
    margin-top: 0.5rem;
}
</style>