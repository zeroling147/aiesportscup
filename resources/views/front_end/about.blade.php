@extends('front_end.layout.app')

@section('title', 'About Us')

@section('content')
<!-- Hero Section with Background Image -->
<div class="hero-about-section">
    <div class="overlay"></div>
    <div class="hero-content">
        <h1>About Us</h1>
    </div>
</div>

<section class="about-section py-5">
    <div class="container">
        <!-- Main About Section -->
        <div class="row mb-5">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="about-card">
                    <div class="about-image">
                        <img src="{{ asset('assets_front/images/about-image.jpg') }}" alt="About Bractix" class="img-fluid rounded">
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="about-content">
                    <h2>We Are <span class="text-gradient">Bractix</span></h2>
                    <p>Founded in 2020, Bractix is a leading esports tournament platform that enables gamers of all skill levels to compete in a variety of games and formats. Our mission is to create a seamless and enjoyable competitive experience for players around the world.</p>
                    
                    <p>With our advanced tournament management system, players can easily create, join, and manage tournaments across multiple popular games. Our platform offers various tournament formats including single elimination, double elimination, and Swiss system.</p>
                    
                    <p>Whether you're a casual gamer looking for some friendly competition or an aspiring professional seeking to make your mark, Bractix provides the tools and platform you need to showcase your skills and connect with the gaming community.</p>
                    
                    <div class="about-stats mt-4">
                        <div class="row">
                            <div class="col-4">
                                <div class="stat-item">
                                    <h3>10K+</h3>
                                    <p>Active Users</p>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="stat-item">
                                    <h3>5K+</h3>
                                    <p>Tournaments</p>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="stat-item">
                                    <h3>20+</h3>
                                    <p>Games</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Our Values Section -->
        <div class="row mb-5">
            <div class="col-12 text-center mb-4">
                <h2 class="section-title">Our <span class="text-gradient">Values</span></h2>
                <p class="lead">What drives us to deliver the best gaming experience</p>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h4>Community First</h4>
                    <p>We believe in building and nurturing a positive gaming community where everyone feels welcome, respected, and valued.</p>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <h4>Fair Play</h4>
                    <p>We are committed to maintaining the integrity of competitions through fair play, transparent rules, and consistent enforcement.</p>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h4>Innovation</h4>
                    <p>We continuously innovate and improve our platform to provide the best tournament experience for players and organizers.</p>
                </div>
            </div>
        </div>
        
        <!-- Team Section -->
        <div class="row">
            <div class="col-12 text-center mb-4">
                <h2 class="section-title">Meet Our <span class="text-gradient">Team</span></h2>
                <p class="lead">The people behind Bractix</p>
            </div>
            @if (count($teams)>0)
                @foreach ($teams as $team)
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="team-member-card">
                            <div class="team-member-avatar">
                                <img src="{{ getMedia($team->logo) }}" alt="{{$team->name}}" class="img-fluid">
                            </div>
                            <div class="team-member-info">
                                <h4 class="team-member-name">{{$team->captaindata->username}}</h4>
                                <p class="team-member-position">Captain</p>
                                <p class="team-member-bio">{{$team->about}}</p>
                                <div class="team-member-social">
                                    <a href="#"><i class="fab fa-twitter"></i></a>
                                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                    <a href="#"><i class="fab fa-discord"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
            
            
            {{-- <div class="col-lg-3 col-md-6 mb-4">
                <div class="team-member-card">
                    <div class="team-member-avatar">
                        <img src="{{ asset('assets_front/images/team/team-2.jpg') }}" alt="Jane Smith" class="img-fluid">
                    </div>
                    <div class="team-member-info">
                        <h4 class="team-member-name">Jane Smith</h4>
                        <p class="team-member-position">CTO</p>
                        <p class="team-member-bio">Full-stack developer with a passion for creating streamlined gaming experiences.</p>
                        <div class="team-member-social">
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#"><i class="fab fa-github"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="team-member-card">
                    <div class="team-member-avatar">
                        <img src="{{ asset('assets_front/images/team/team-3.jpg') }}" alt="Mike Johnson" class="img-fluid">
                    </div>
                    <div class="team-member-info">
                        <h4 class="team-member-name">Mike Johnson</h4>
                        <p class="team-member-position">Head of Operations</p>
                        <p class="team-member-bio">Former professional gamer with extensive knowledge of tournament logistics.</p>
                        <div class="team-member-social">
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-twitch"></i></a>
                            <a href="#"><i class="fab fa-discord"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="team-member-card">
                    <div class="team-member-avatar">
                        <img src="{{ asset('assets_front/images/team/team-4.jpg') }}" alt="Sarah Brown" class="img-fluid">
                    </div>
                    <div class="team-member-info">
                        <h4 class="team-member-name">Sarah Brown</h4>
                        <p class="team-member-position">Community Manager</p>
                        <p class="team-member-bio">Community builder who bridges the gap between players and platform.</p>
                        <div class="team-member-social">
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-discord"></i></a>
                        </div>
                    </div>
                </div>
            </div> --}}
        </div>
    </div>
</section>
@endsection

