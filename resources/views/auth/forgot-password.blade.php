@extends('layouts.auth.app')

@section('title', __('Forgot Password'))

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css/login.css') }}">
@endsection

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
                <img src="{{ getMedia(getvalue('forgot_background_image') ?: 'uploads/photos/home.jpeg') }}" 
                     alt="Password Reset Hero"
                     class="img-fluid">
            </div>
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <h2 class="hero-title neon-text" data-aos="fade-up" data-aos-delay="100">{{ getvalue('forgot_title') ?: __('Account Recovery') }}</h2>
                <h3 class="hero-tagline" data-aos="fade-up" data-aos-delay="150">{{ getvalue('forgot_tagline') ?: __('RESET YOUR ACCESS') }}</h3>
                <p class="hero-subtitle" data-aos="fade-up" data-aos-delay="200">{{ getvalue('forgot_subtitle') ?: __('Quickly recover your account and get back to your tournaments') }}</p>
                
                <!-- Gaming-themed decorative elements -->
                <div class="gaming-elements">
                    <div class="hex-grid">
                        <div class="hex hex1"></div>
                        <div class="hex hex2"></div>
                        <div class="hex hex3"></div>
                    </div>
                    <div class="floating-icon floating-icon-1">
                        <i class="fas fa-key"></i>
                    </div>
                    <div class="floating-icon floating-icon-2">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side - Forgot Password Form -->
        <div class="auth-content" data-aos="fade-left">
            <div class="auth-card">
                <div class="card-glow"></div>
                <!-- Header Text -->
                <div class="auth-header">
                    <h1 class="auth-title">
                        {{ __('Password Reset') }}
                    </h1>
                    <p class="auth-subtitle">
                        {{ __('Enter your email to receive a reset link') }}
                    </p>
                </div>

                <!-- Forgot Password Form -->
                <form method="POST" action="{{ route('password.email') }}" class="auth-form ajaxform">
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
                                   class="form-control @error('email') is-invalid @enderror" 
                                   placeholder="{{ __('Enter your Email') }}"
                                   value="{{ old('email') }}"
                                   autofocus>
                        </div>
                        @error('email')
                            <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-accent btn-lg w-100 neon-btn submit-btn" data-aos="fade-up" data-aos-delay="200">
                        {{ __('Send Reset Link') }}
                        <i class="far fa-paper-plane ms-2"></i>
                    </button>
                </form>

                <!-- Back to Login -->
                <div class="auth-footer" data-aos="fade-up" data-aos-delay="300">
                    <div class="text-center mt-4">
                        <a href="{{ route('login') }}" class="back-link">
                            <i class="far fa-arrow-left me-2"></i>
                            {{ __('Back to Login') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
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
    });
</script>
@endpush

