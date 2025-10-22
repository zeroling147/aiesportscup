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
                        <!-- Google Login Button -->
                        <a class="btn btn-google-modern" href="{{ route('auth.google') }}">
                            <div class="google-icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                                </svg>
                            </div>
                            <span class="google-text">{{ __('Continue with Google') }}</span>
                        </a>
                        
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