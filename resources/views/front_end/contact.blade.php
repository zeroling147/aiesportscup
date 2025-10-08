@extends('front_end.layout.app')

@section('title', 'Contact Us')

@section('content')
<!-- Hero Section with Background Image -->
<div class="hero-contact-section">
    <div class="overlay"></div>
    <div class="hero-content">
        <h1>Contact Us</h1>
    </div>
</div>

<section class="contact-section py-5">
    <div class="container">
        <div class="row">
            <!-- Contact Information -->
            <div class="col-md-4 mb-4">
                <div class="contact-info-card h-100">
                    <h3 class="mb-4">Get In Touch</h3>
                    
                    <div class="contact-info-item">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-text">
                            <h5>Our Location</h5>
                            <p>123 Gaming Street<br>Esports City, EC 12345</p>
                        </div>
                    </div>
                    
                    <div class="contact-info-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-text">
                            <h5>Email Us</h5>
                            <p>{{getvalue('site_email')}}</p>
                        </div>
                    </div>
                    
                    <div class="contact-info-item">
                        <div class="contact-icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div class="contact-text">
                            <h5>Call Us</h5>
                            <p>{{getvalue('site_phone')}}</p>
                        </div>
                    </div>
                    
                    <div class="contact-social">
                        @if(getvalue('social_twitter'))
                            <a href="{{ getvalue('social_twitter') }}" target="_blank"><i class="fab fa-x"></i></a>
                        @endif

                        @if(getvalue('social_discord'))
                            <a href="{{ getvalue('social_discord') }}" target="_blank"><i class="fab fa-discord"></i></a>
                        @endif

                        @if(getvalue('social_instagram'))
                            <a href="{{ getvalue('social_instagram') }}" target="_blank"><i class="fab fa-instagram"></i></a>
                        @endif

                        @if(getvalue('social_youtube'))
                            <a href="{{ getvalue('social_youtube') }}" target="_blank"><i class="fab fa-youtube"></i></a>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="col-md-8">
                <div class="contact-form-card">
                    <h3 class="mb-4">Send Us a Message</h3>
                    
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    
                    <form action="{{ route('contact.save') }}" method="POST" class="contact-form">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label for="name">Your Name</label>
                                    <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" >
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label for="email">Email Address</label>
                                    <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" >
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        {{-- <div class="form-group mb-3">
                            <label for="subject">Subject</label>
                            <input type="text" id="subject" name="subject" class="form-control @error('subject') is-invalid @enderror" value="{{ old('subject') }}" required>
                            @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div> --}}
                        
                        <div class="form-group mb-4">
                            <label for="message">Your Message</label>
                            <textarea id="message" name="message" rows="5" class="form-control @error('message') is-invalid @enderror" >{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">Send Message</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


@endsection
@section('scripts')
<script>
    $(document).ready(function () {
        $('.contact-form').on('submit', function (e) {
            let isValid = true;

            // Clear previous errors
            $(this).find('.is-invalid').removeClass('is-invalid');
            $(this).find('.invalid-feedback.js-validation').remove(); // Remove old JS messages

            // Name validation
            const name = $('#name').val().trim();
            if (name.length < 2) {
                $('#name').addClass('is-invalid')
                         .after('<div class="invalid-feedback js-validation">Please enter your name (min 2 characters).</div>');
                isValid = false;
            }

            // Email validation
            const email = $('#email').val().trim();
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(email)) {
                $('#email').addClass('is-invalid')
                          .after('<div class="invalid-feedback js-validation">Enter a valid email address.</div>');
                isValid = false;
            }

            // Message validation
            const message = $('#message').val().trim();
            if (message.length < 5) {
                $('#message').addClass('is-invalid')
                            .after('<div class="invalid-feedback js-validation">Message must be at least 5 characters.</div>');
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault(); // Stop form submission
            }
        });
    });
</script>

@endsection

