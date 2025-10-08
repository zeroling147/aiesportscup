<nav class="navbar navbar-expand-lg fixed-top navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/">
            @if(getvalue('site_logo'))
                <img src="{{ getMedia(getvalue('site_logo')) }}" alt="{{ getvalue('site_name', 'Bractix') }}" style="max-height: 40px;">
            @else
                <span>{{ getvalue('site_name', 'Bractix') }}</span>
            @endif
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/"><i class="fas fa-home"></i> Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('tournaments*') ? 'active' : '' }}" href="{{route('tournaments.index')}}"><i class="fas fa-trophy"></i> Tournaments</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('teams*') ? 'active' : '' }}" href="{{route('teams.index')}}"><i class="fas fa-users"></i> Teams</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('channels*') ? 'active' : '' }}" href="{{route('channels.index')}}"><i class="fas fa-tv"></i> Channels</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('organizations*') ? 'active' : '' }}" href="{{route('organizations.index')}}"><i class="fas fa-building"></i> Organizations</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('users*') ? 'active' : '' }}" href="{{route('users.index')}}"><i class="fas fa-user"></i> Users</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('games*') ? 'active' : '' }}" href="{{route('games.index')}}"><i class="fas fa-gamepad"></i> Games</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('news*') ? 'active' : '' }}" href="{{route('news.index')}}"><i class="fas fa-newspaper"></i> News</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('contact*') ? 'active' : '' }}" href="{{route('contact.index')}}"><i class="fas fa-envelope"></i> Contact</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('about-us*') ? 'active' : '' }}" href="{{route('about')}}}"><i class="fas fa-info-circle"></i> About</a>
                </li>
                @if (Auth::check())
                {{-- {{Auth::user()}} --}}
                <li class="nav-item">
                    <a class="btn btn-primary ms-2" href="{{route('dashboard.index')}}"><i class="fas fa-sign-in-alt"></i> Dashboard</a>
                </li>
                @else 
                <li class="nav-item">
                    <a class="btn btn-primary ms-2" href="{{route('login')}}"><i class="fas fa-sign-in-alt"></i> Login</a>
                </li>
                @endif
            </ul>
        </div>
    </div>
</nav>