@extends('layouts.auth.app')

@section('title', __('Reset Password'))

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
                <img src="{{ getMedia(getvalue('login_background_image') ?: 'uploads/photos/home.jpeg') }}" 
                     alt="Login Hero"
                     class="img-fluid">
            </div>
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <h2 class="hero-title neon-text" data-aos="fade-up" data-aos-delay="100">{{ getvalue('login_title') ?: __('Tournament Management') }}</h2>
                <h3 class="hero-tagline" data-aos="fade-up" data-aos-delay="150">{{ getvalue('login_tagline') ?: __('DOMINATE THE COMPETITION') }}</h3>
                <p class="hero-subtitle" data-aos="fade-up" data-aos-delay="200">{{ getvalue('login_subtitle') ?: __('Master your tournaments and elevate your gaming experience') }}</p>
            </div>
        </div>

        <!-- Right Side - Reset Password Form -->
        <div class="auth-content" data-aos="fade-left">
            <div class="auth-card">
                <div class="card-glow"></div>
                <!-- Header Text -->
                <div class="auth-header">
                    <h1 class="auth-title">
                        {{ __('Change Password') }}
                    </h1>
                    <p class="auth-subtitle">
                        {{ __('Create a strong new password for your account') }}
                    </p>
                </div>

                <!-- Password Reset Form -->
                <form method="POST" action="{{ route('password.store') }}" class="auth-form ajaxform_instant_reload">
                    @csrf
                    <input type="hidden" name="token" value="{{ $request->route('token') }}">
                    <input type="hidden" name="email" value="{{ $request->email }}">

                    <!-- New Password Field -->
                    <div class="form-group" data-aos="fade-up" data-aos-delay="100">
                        <label class="form-label">{{ __('New Password') }}</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="far fa-lock-alt"></i>
                            </span>
                            <input type="password" 
                                   name="password" 
                                   id="password-input"
                                   class="form-control @error('password') is-invalid @enderror" 
                                   placeholder="{{ __('Enter your new password') }}">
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
                    </div>

                    <!-- Confirm Password Field -->
                    <div class="form-group" data-aos="fade-up" data-aos-delay="200">
                        <label class="form-label">{{ __('Confirm Password') }}</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="far fa-lock-alt"></i>
                            </span>
                            <input type="password" 
                                   name="password_confirmation" 
                                   id="password-confirmation-input"
                                   class="form-control @error('password_confirmation') is-invalid @enderror" 
                                   placeholder="{{ __('Confirm your new password') }}">
                            <button type="button" 
                                    class="btn btn-link toggle-password" 
                                    data-toggle="tooltip" 
                                    title="{{ __('Toggle Password') }}">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                        @error('password_confirmation')
                            <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-accent btn-lg w-100 neon-btn" data-aos="fade-up" data-aos-delay="300">
                        {{ __('Continue') }}
                        <i class="far fa-arrow-right ms-2"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<input type="hidden" data-model="ResetPassword" id="auth">
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize AOS if available
        if (typeof AOS !== 'undefined') {
            AOS.init({
                duration: 800,
                easing: 'ease-in-out',
                once: true
            });
        }

        // Password toggle functionality
        const togglePassword = document.querySelectorAll('.toggle-password');
        
        togglePassword.forEach(function(button) {
            button.addEventListener('click', function() {
                const passwordInput = this.closest('.input-group').querySelector('input');
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);

                // Toggle icon
                const icon = this.querySelector('i');
                if (icon) {
                    icon.classList.toggle('fa-eye');
                    icon.classList.toggle('fa-eye-slash');
                }
            });
        });
    });
</script>
@endpush
