@extends('layouts.auth.app')

@section('title', __('Login'))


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
                </div>
            </div>
        </div>

        <!-- Right Side - Login Form -->
        <div class="auth-content" data-aos="fade-left">
            <div class="auth-card">
                <div class="card-glow"></div>
                <!-- Welcome Text -->
                <div class="auth-header">
                    <h1 class="auth-title">
                        {{ __('Welcome Back') }}
                    </h1>
                    <p class="auth-subtitle">
                        {{ __('Access your') }} <span class="text-accent">{{ __(env('APP_NAME')) }}</span> {{ __('account') }}
                    </p>
                </div>

                <!-- Login Form -->
                <form method="POST" action="{{ route('login') }}" class="auth-form">
                    @csrf
                    
                    <!-- Email Field -->
                    <div class="form-group" data-aos="fade-up" data-aos-delay="100">
                        <label class="form-label">{{ __('Email Address') }}</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="far fa-envelope"></i>
                            </span>
                            <input type="email" 
                                   name="email" 
                                   id="email-input"
                                   class="form-control @error('email') is-invalid @enderror" 
                                   placeholder="{{ __('Enter your Email') }}"
                                   value="{{ old('email') }}"
                                   autofocus>
                        </div>
                        @error('email')
                            <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password Field -->
                    <div class="form-group" data-aos="fade-up" data-aos-delay="200">
                        <label class="form-label">{{ __('Password') }}</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="far fa-lock-alt"></i>
                            </span>
                            <input type="password" 
                                   name="password" 
                                   id="password-input"
                                   class="form-control @error('password') is-invalid @enderror" 
                                   placeholder="{{ __('Enter your password') }}">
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

                    <!-- Demo Mode Credentials -->
                    @if(env('DEMO_MODE', false))
                    <div class="form-group demo-credentials-container" data-aos="fade-up" data-aos-delay="300">
                        <div class="alert alert-info demo-alert" role="alert">
                            <h6 class="alert-heading mb-1"><i class="fas fa-info-circle me-1"></i> {{ __('Demo Credentials') }}</h6>
                            <p class="mb-0 small">{{ __('Click to auto-fill login form') }}</p>
                            <button type="button" id="demo-login-btn" class="btn btn-sm btn-outline-accent mt-2">
                                <i class="fas fa-user-shield me-1"></i> {{ __('Login as Admin') }}
                            </button>
                        </div>
                    </div> 
                    @endif

                    <!-- Remember Me & Forgot Password -->
                    <div class="form-group d-flex justify-content-between align-items-center" data-aos="fade-up" data-aos-delay="300">
                        <div class="form-check">
                            <input type="checkbox" 
                                   name="remember" 
                                   class="form-check-input" 
                                   id="remember">
                            <label class="form-check-label" for="remember">
                                {{ __('Remember me') }}
                            </label>
                        </div>
                        <a href="{{ route('password.request') }}" 
                           class="forgot-password">
                            {{ __('Forgot Password?') }}
                        </a>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-accent btn-lg w-100 neon-btn" data-aos="fade-up" data-aos-delay="400">
                        {{ __('Log In') }}
                        <i class="far fa-arrow-right ms-2"></i>
                    </button>
                </form>

                <!-- Additional Options -->
                <div class="auth-footer" data-aos="fade-up" data-aos-delay="500">
                    <div class="divider">
                        <span>{{ __('or continue with') }}</span>
                    </div>
                    <div class="social-login">
                        @if (getvalue('enable_google_login')==1)
                            <a class="btn btn-social btn-google" href="{{route('social_login')}}">
                                <i class="fab fa-google"></i>
                            </a>
                        @endif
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
                        <p class="mb-0">{{ __('Don\'t have an account?') }} <a href="{{ route('register') }}" class="text-accent font-weight-bold">{{ __('Sign Up') }}</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<input type="hidden" data-model="Login" id="auth">
@endsection

@push('scripts')
<script>
    // AOS initialization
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
        const togglePassword = document.querySelector('.toggle-password');
        const passwordInput = document.querySelector('#password-input');
        
        if (togglePassword && passwordInput) {
            togglePassword.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                
                // Toggle icon
                const icon = this.querySelector('i');
                if (icon) {
                    icon.classList.toggle('fa-eye');
                    icon.classList.toggle('fa-eye-slash');
                }
            });
        }
        
        // Demo mode functionality
        const demoLoginBtn = document.getElementById('demo-login-btn');
        if (demoLoginBtn) {
            demoLoginBtn.addEventListener('click', function() {
                const emailInput = document.getElementById('email-input');
                const passwordInput = document.getElementById('password-input');
                
                // Set demo credentials
                emailInput.value = 'superadmin@superadmin.com';
                passwordInput.value = '12345678';
                
                // Add animation effect
                emailInput.classList.add('highlight-input');
                passwordInput.classList.add('highlight-input');
                
                // Remove animation class after animation completes
                setTimeout(() => {
                    emailInput.classList.remove('highlight-input');
                    passwordInput.classList.remove('highlight-input');
                }, 1000);
            });
        }
    });
</script>
@endpush