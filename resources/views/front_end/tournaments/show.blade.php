@extends('front_end.layout.app')
<link rel="stylesheet" href="{{asset('assets/css/jquery.bracket.min.css')}}">
@section('content')
<!-- Hero Section -->
<div class="hero-tournament-detail">
   
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('tournaments.index') }}">Tournaments</a></li>
                        <li class="breadcrumb-item " aria-current="page">{{ $tournament->name }}</li>
                    </ol>
                    
                </nav>
                <h1 class="tournament-title text-gradient">{{ $tournament->name }}</h1>
                <hr>
                <div class="tournament-status">
                    <span class="status-badge upcoming">Upcoming</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="tournament-detail-wrapper">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-lg-8">
                <ul class="nav nav-tabs" id="tournamentTab" role="tablist">
                    <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="details-tab" data-bs-toggle="tab" data-bs-target="#details"
                        type="button" role="tab">Details <i class="fa-solid fa-circle-info"></i> </button>
                    </li>
                    <li class="nav-item" role="presentation">
                    <button class="nav-link" id="participants-tab" data-bs-toggle="tab" data-bs-target="#participants"
                        type="button" role="tab">Participants <i class="fa-solid fa-users"></i> </button>
                    </li>
                    <li class="nav-item" role="presentation">
                    <button class="nav-link" id="bracket-tab" data-bs-toggle="tab" data-bs-target="#bracket"
                        type="button" role="tab">Bracket <i class="fa-solid fa-grip-vertical"></i></button>
                    </li>
                </ul>

                <div class="tab-content mt-3" id="tournamentTabContent">
                    <div class="tab-pane fade show active" id="details" role="tabpanel">
                        <div class="tournament-detail-banner" data-aos="fade-up">
                            <img src="{{ getMedia($tournament->banner) }}" alt="{{ $tournament->name }}">
                        </div>
                                
                        <div class="content-card mt-4" data-aos="fade-up" data-aos-delay="100">
                            <div class="card-header d-flex align-items-center">
                                <i class="fas fa-info-circle me-2"></i>
                                <h5 class="mb-0">Tournament Details</h5>
                            </div>
                            <div class="card-body">
                                <div class="tournament-meta">
                                    <div class="meta-item">
                                        <i class="fas fa-calendar"></i>
                                        <span>{{ \Carbon\Carbon::parse($tournament->start_datetime)->format('Y-m-d H:i') }} UTC</span>
                                    </div>
                                    <div class="meta-item">
                                        <i class="fas fa-gamepad"></i>
                                        <span>Game: <strong>{{ $tournament->game->game_name ?? 'N/A' }}</strong></span>
                                    </div>
                                    <div class="meta-item">
                                        <i class="fas fa-users"></i>
                                        <span>Participants: <strong>{{ $tournament->enrolled ?? '0' }}/{{ $tournament->no_of_participants }}</strong></span>
                                    </div>
                                    <div class="meta-item">
                                        <i class="fas fa-trophy"></i>
                                        <span>Prize Pool: <strong>${{ number_format($tournament->prize_pool ?? 0) }}</strong></span>
                                    </div>
                                </div>
                                
                                <div class="tournament-description mt-4">
                                    <h5>About this Tournament</h5>
                                    <p>{!! $tournament->description ?? 'No description available.' !!}</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="content-card mt-4" data-aos="fade-up" data-aos-delay="200">
                            <div class="card-header d-flex align-items-center">
                                <i class="fas fa-gavel me-2"></i>
                                <h5 class="mb-0">Rules</h5>
                            </div>
                            <div class="card-body">
                                <div class="rules-content">
                                    {!! $tournament->rules ?? 'No rules specified.' !!}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Participants Tab -->
                    <div class="tab-pane fade" id="participants" role="tabpanel">
                        
                        <h1>{{($tournament->format==1)?'Participants':'Tournament Teams'}}</h1>
                        <div class="row">
                            <div class="col-md-12">
                                @if (count($tournament_users)>0)

                                    <div class="card border-none">
                                        <div class="card-body bg-dark border-none">
                                            <table  class="table table-hover table-dark border-none">
                                                <thead class="">
                                                    <tr>
                                                        <td>Sr</td>
                                                        <td>User Name </td>
                                                        <td>Image </td>
                                                        <td> Role</td>
                                                        <td>Profile</td>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($tournament_users as $user)
                                                        <tr>
                                                            <td>{{ $loop->iteration }}</td>
                                                            <td>{{ $user->username }}</td>
                                                            <td><img src="{{ getMedia($user->image, 'avatar') }}"
                                                                    alt="{{ $user->name }}" class="img-circle"
                                                                    width="50px"></td>
                                                            <td>{{ $user->user_type }}</td>
                                                            <td>
                                                                <a href="{{ route('user.profile',$user->username) }}" class="text-light">View Profile</a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                @endif
                                @if (count($tournament_teams)>0)

                                    <div class="card border-none">
                                        <div class="card-body bg-dark border-none">
                                            <table class="table table-hover table-dark">
                                                <thead>
                                                    <tr>
                                                        <td>Sr</td>
                                                        <td>Team Name </td>
                                                        <td>Logo </td>
                                                        <td> Captain Name</td>

                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($tournament_teams as $team)
                                                        <tr>
                                                            <td>{{ $loop->iteration }}</td>
                                                            <td>{{ $team->name }}</td>
                                                            <td><img src="{{ $team->logo }}"
                                                                    alt="{{ $team->name }}" class="img-circle"
                                                                    width="50px"></td>
                                                            <td>{{ !empty($team->captaindata)?$team->captaindata->username:'Unkonwn' }}</td>


                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <!-- Bracket Tab -->
                    <div class="tab-pane fade" id="bracket" role="tabpanel">
                    <h4>Tournament Bracket</h4>
                     @if(count($matches) > 0)
                        <div id="tournamentBracket" class="demo"></div>
                    @else
                        <p class="text-center">Matches have not been generated yet</p>
                    @endif

                    </div>
                </div>


                
            </div>
            
            <div class="col-lg-4">
                <div class="content-card organizer-card" data-aos="fade-up">
                    <div class="card-header d-flex align-items-center">
                        <i class="fas fa-building me-2"></i>
                        <h5 class="mb-0">Organizer</h5>
                    </div>
                    <div class="card-body text-center">
                        <div class="organizer-logo-large">
                            <img src="{{ getMedia($tournament->organization->logo ?? '') }}" alt="{{ $tournament->organization->name ?? 'Organizer' }}">
                        </div>
                        <h4 class="organizer-name mt-3">{{ $tournament->organization->name ?? 'Organization' }}</h4>
                        <p class="organizer-info">{{ $tournament->organization->description ?? 'No description available.' }}</p>
                    </div>
                </div>
                
                <div class="content-card mt-4 registration-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="card-header d-flex align-items-center">
                        <i class="fas fa-sign-in-alt me-2"></i>
                        <h5 class="mb-0">Registration</h5>
                    </div>
                    <div class="card-body">
                        <div class="registration-info">
                            <div class="info-row">
                                <div class="info-label">Status:</div>
                                <div class="info-value">
                                    <span class="badge bg-success">Open</span>
                                </div>
                            </div>
                            <div class="info-row">
                                <div class="info-label">Fee:</div>
                                <div class="info-value">
                                    <strong>${{ number_format($tournament->registration_fee ?? 0) }}</strong>
                                </div>
                            </div>
                            <div class="info-row">
                                <div class="info-label">Closes:</div>
                                <div class="info-value">
                                    {{ \Carbon\Carbon::parse($tournament->start_datetime)->subDay()->format('Y-m-d H:i') }} UTC
                                </div>
                            </div>
                        </div>
                        
                        @auth
                            <div class="mt-4">
                                @php
                                    $text = (Auth::id()==$tournament->user_id)? 'View Tournament Details':'Register Now';
                                @endphp
                                <a class="btn btn-primary btn-glow w-100" href="{{route('dashboard.tournament.detail',$tournament->id)}}">{{$text}}</a>
                            </div>
                        @else
                            <div class="mt-4">
                                <a href="{{ route('login') }}" class="btn btn-primary btn-glow w-100">Login to Register</a>
                            </div>
                        @endauth
                    </div>
                </div>
                
                <div class="content-card mt-4 share-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="card-header d-flex align-items-center">
                        <i class="fas fa-share-alt me-2"></i>
                        <h5 class="mb-0">Share</h5>
                    </div>
                    <div class="card-body">
                        @php
                            $currentUrl = urlencode(request()->fullUrl());
                            $shareText = urlencode('Check this out: ');
                        @endphp

                        <div class="social-share-buttons">
                            <!-- Facebook -->
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ $currentUrl }}" 
                            target="_blank" class="social-share-btn facebook" title="Share on Facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>

                            <!-- Twitter -->
                            <a href="https://twitter.com/intent/tweet?url={{ $currentUrl }}&text={{ $shareText }}" 
                                target="_blank" class="social-share-btn twitter-x" title="Share on X">
                                <i class="fab fa-x"></i>
                            </a>

                            <!-- Discord (not an open share API, but suggest copying the link) -->
                            <a href="https://discord.com/channels/@me" 
                            target="_blank" class="social-share-btn discord" title="Share on Discord">
                                <i class="fab fa-discord"></i>
                            </a>

                            <!-- WhatsApp -->
                            <a href="https://api.whatsapp.com/send?text={{ $shareText }}{{ $currentUrl }}" 
                            target="_blank" class="social-share-btn whatsapp" title="Share on WhatsApp">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CSS for tournament detail page -->
<style>
    #tournamentBracket {
        width: 100%;           
        height: 400px;        
        overflow: auto;         
    }
    /* Hero section */
    .hero-tournament-detail {
        background: linear-gradient(135deg, var(--darker) 0%, var(--dark) 100%);
        position: relative;
        padding: 80px 0 40px;
        margin-bottom: -30px;
        overflow: hidden;
    }
    
   
    
    
    .tournament-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 20px;
    }
    
    .text-gradient {
        background: linear-gradient(45deg, var(--primary) 0%, #fff 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    
    .tournament-status .status-badge {
        background: linear-gradient(90deg, var(--primary) 0%, var(--secondary) 100%);
        color: white;
        font-weight: 600;
        padding: 7px 15px;
        border-radius: 20px;
        display: inline-block;
        font-size: 0.9rem;
        box-shadow: 0 0 15px rgba(140, 94, 255, 0.5);
    }
    
    /* Tournament detail wrapper */
    .tournament-detail-wrapper {
        background-color: var(--dark);
        position: relative;
        z-index: 2;
    }
    
    /* Cards */
    .content-card {
        background-color: var(--card-bg);
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        border: 1px solid var(--border);
        transition: all 0.3s ease;
    }
    
    .content-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        border-color: rgba(140, 94, 255, 0.2);
    }
    
    .content-card .card-header {
        background: rgba(18, 18, 30, 0.8);
        color: white;
        border-bottom: 1px solid var(--border);
        padding: 15px 20px;
    }
    
    .content-card .card-body {
        padding: 25px;
    }
    
    /* Tournament details */
    .tournament-detail-banner {
        border-radius: 15px;
        overflow: hidden;
        position: relative;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
    }
    
    .tournament-detail-banner img {
        width: 100%;
        height: auto;
        object-fit: cover;
        border-radius: 15px;
    }
    
    .tournament-meta {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 20px;
        padding: 15px;
        background-color: rgba(0, 0, 0, 0.2);
        border-radius: 10px;
    }
    
    .meta-item {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .meta-item i {
        color: var(--primary);
        font-size: 1.2rem;
        width: 25px;
        text-align: center;
    }
    
    .meta-item span {
        color: rgba(255, 255, 255, 0.9);
    }
    
    .meta-item strong {
        color: white;
    }
    
    .tournament-description h5, 
    .rules-content h5 {
        color: white;
        margin-bottom: 15px;
        font-weight: 600;
        position: relative;
        padding-bottom: 10px;
    }
    
    .tournament-description h5:after,
    .rules-content h5:after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 50px;
        height: 3px;
        background: linear-gradient(90deg, var(--primary) 0%, var(--secondary) 100%);
        border-radius: 3px;
    }
    
    .tournament-description p, 
    .rules-content p {
        color: rgba(255, 255, 255, 0.8);
        line-height: 1.7;
    }
    
    /* Organizer card */
    .organizer-logo-large {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        overflow: hidden;
        margin: 0 auto 15px;
        border: 3px solid var(--primary);
        box-shadow: 0 0 20px rgba(140, 94, 255, 0.4);
    }
    
    .organizer-logo-large img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .organizer-name {
        color: white;
        font-weight: 600;
        margin-bottom: 10px;
    }
    
    .organizer-info {
        color: rgba(255, 255, 255, 0.7);
        font-size: 0.9rem;
    }
    
    /* Registration card */
    .registration-info {
        margin-bottom: 25px;
    }
    
    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .info-row:last-child {
        border-bottom: none;
    }
    
    .info-label {
        color: rgba(255, 255, 255, 0.7);
        font-weight: 500;
    }
    
    .info-value {
        color: white;
        font-weight: 600;
    }
    
    .badge.bg-success {
        background: linear-gradient(90deg, #28a745, #20c997) !important;
        padding: 6px 12px;
        font-weight: 500;
    }
    
    .btn-glow {
        position: relative;
        border: none;
        overflow: hidden;
        transition: all 0.3s ease;
        z-index: 1;
    }
    
    .btn-glow:before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 200%;
        height: 100%;
        background: linear-gradient(90deg, var(--primary) 0%, var(--secondary) 50%, var(--primary) 100%);
        transition: all 0.5s ease;
        z-index: -1;
    }
    
    .btn-glow:hover:before {
        transform: translateX(-50%);
    }
    
    .btn-glow:hover {
        box-shadow: 0 0 20px rgba(140, 94, 255, 0.5);
        transform: translateY(-2px);
    }
    
    /* Social share */
    .social-share-buttons {
        display: flex;
        justify-content: space-around;
        align-items: center;
    }
    
    .social-share-btn {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        color: white;
        transition: all 0.3s ease;
    }
    
    .social-share-btn.facebook {
        background: #4267B2;
    }
    
    .social-share-btn.twitter {
        background: #1DA1F2;
    }
    
    .social-share-btn.discord {
        background: #7289DA;
    }
    
    .social-share-btn.whatsapp {
        background: #25D366;
    }
    
    .social-share-btn:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    }
    
    /* Responsive adjustments */
    @media (max-width: 992px) {
        .tournament-title {
            font-size: 2rem;
        }
        
        .hero-tournament-detail {
            padding: 60px 0 30px;
        }
        
        .tournament-meta {
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        }
    }
    
    @media (max-width: 768px) {
        .tournament-title {
            font-size: 1.8rem;
        }
        
        .hero-tournament-detail {
            padding: 50px 0 20px;
        }
    }
</style>
@endsection 
@section('scripts')
<script src="{{asset('assets/js/jquery-3.7.1.min.js')}}"></script>
<script src="{{asset('assets/js/jquery.bracket.min.js')}}"></script>
<script>
     var tournamentData = @json($tournamentData);


    function onclick(data) {
        $('#matchCallback').text("onclick(data: '" + data + "')")

        try {
            Print.postMessage(data);
        } catch (error) {
            var url = "{{ route('dashboard.matchDetails', ':data') }}";

            var data = data.replace(/Match /, "");
            url = url.replace(':data', data);

            window.location.href = url;
        }
    }

    function onhover(data, hover) {
        $('#matchCallback').text("onhover(data: '" + data + "', hover: " + hover + ")")
    }
     $(function() {
        $('#tournamentBracket').bracket({
            init: tournamentData,
            teamWidth: 90,
           // onMatchClick: onclick,
            onMatchHover: onhover
        });
        $(".team").on("click", function(e) {
            var data = $(this).data("teamid");
            $('#matchCallback').text("onclick(data: '" + data + "')");

            try {
                Print.postMessage(data);
            } catch (error) {
                var url = "{{ route('dashboard.matchDetails', ':data') }}";

                // Clean up the data by removing "Match " if it exists
                data = data.replace(/Match /, "");
                url = url.replace(':data', data);

                window.location.href = url;
            }
        });
    });

</script>
@endsection