<nav class="navbar navbar-expand-lg fixed-top navbar-dark" style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); backdrop-filter: blur(10px); box-shadow: 0 4px 20px rgba(0,0,0,0.3);">
    <div class="container-fluid px-2">
        <a class="navbar-brand fw-bold" href="/" style="font-size: 1.1rem; text-shadow: 0 2px 4px rgba(0,0,0,0.3);">
            @if(getvalue('site_logo'))
<img src="{{ getMedia(getvalue('site_logo')) }}" alt="{{ getvalue('site_name', 'AI ESPORTS MASTERCUP') }}" style="max-height: 32px; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));">
            @else
<span style="background: linear-gradient(45deg, #ff6b6b, #4ecdc4); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">{{ getvalue('site_name', 'AI ESPORTS MASTERCUP') }}</span>
            @endif
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" style="box-shadow: none;">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav w-100" style="gap: 0.5rem; flex-wrap: nowrap; font-size: 0.8rem; display: flex; align-items: center; justify-content: space-between; padding: 0 0.8rem;">
                <li class="nav-item">
                    <a class="nav-link px-2 py-2 rounded-pill {{ request()->is('/') ? 'active' : '' }}" href="/" style="transition: all 0.3s ease; font-weight: 500; white-space: nowrap;"><i class="fas fa-home me-1"></i> Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-2 py-2 rounded-pill {{ request()->is('tournaments*') ? 'active' : '' }}" href="{{route('tournaments.index')}}" style="transition: all 0.3s ease; font-weight: 500; white-space: nowrap;"><i class="fas fa-trophy me-1"></i> Tournaments</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-2 py-2 rounded-pill {{ request()->is('teams*') ? 'active' : '' }}" href="{{route('teams.index')}}" style="transition: all 0.3s ease; font-weight: 500; white-space: nowrap;"><i class="fas fa-users me-1"></i> Teams</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-2 py-2 rounded-pill {{ request()->is('games*') ? 'active' : '' }}" href="{{route('games.index')}}" style="transition: all 0.3s ease; font-weight: 500; white-space: nowrap;"><i class="fas fa-gamepad me-1"></i> Games</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-2 py-2 rounded-pill {{ request()->is('learning*') ? 'active' : '' }}" href="{{route('learning.index')}}" style="transition: all 0.3s ease; font-weight: 500; white-space: nowrap;"><i class="fas fa-graduation-cap me-1"></i> Learning</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-2 py-2 rounded-pill {{ request()->is('channels*') ? 'active' : '' }}" href="{{route('channels.index')}}" style="transition: all 0.3s ease; font-weight: 500; white-space: nowrap;"><i class="fas fa-tv me-1"></i> Channels</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-2 py-2 rounded-pill {{ request()->is('organizations*') ? 'active' : '' }}" href="{{route('organizations.index')}}" style="transition: all 0.3s ease; font-weight: 500; white-space: nowrap;"><i class="fas fa-building me-1"></i> Organizations</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-2 py-2 rounded-pill {{ request()->is('users*') ? 'active' : '' }}" href="{{route('users.index')}}" style="transition: all 0.3s ease; font-weight: 500; white-space: nowrap;"><i class="fas fa-user me-1"></i> Users</a>
                </li>
                
                <!-- More dropdown menu (remaining items) -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle px-2 py-2 rounded-pill" href="#" id="moreDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="transition: all 0.3s ease; font-weight: 500; white-space: nowrap;">
                        <i class="fas fa-ellipsis-h me-1"></i> More
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="moreDropdown" style="background: rgba(26, 26, 46, 0.95); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; box-shadow: 0 8px 32px rgba(0,0,0,0.3);">
                        <li><a class="dropdown-item {{ request()->is('news*') ? 'active' : '' }}" href="{{route('news.index')}}" style="color: #fff; transition: all 0.3s ease;"><i class="fas fa-newspaper me-2"></i> News</a></li>
                        <li><a class="dropdown-item {{ request()->is('contact*') ? 'active' : '' }}" href="{{route('contact.index')}}" style="color: #fff; transition: all 0.3s ease;"><i class="fas fa-envelope me-2"></i> Contact</a></li>
                        <li><a class="dropdown-item {{ request()->is('about-us*') ? 'active' : '' }}" href="{{route('about')}}" style="color: #fff; transition: all 0.3s ease;"><i class="fas fa-info-circle me-2"></i> About</a></li>
                    </ul>
                </li>
                
                @if (Auth::check())
                {{-- {{Auth::user()}} --}}
                <li class="nav-item ms-1">
                    <a class="btn btn-gradient-primary btn-sm px-2 py-1 rounded-pill fw-bold" href="{{route('dashboard.index')}}" style="background: linear-gradient(45deg, #667eea 0%, #764ba2 100%); border: none; box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4); transition: all 0.3s ease; text-shadow: 0 1px 2px rgba(0,0,0,0.2); font-size: 0.75rem;"><i class="fas fa-tachometer-alt me-1"></i> Dashboard</a>
                </li>
                @else 
                <li class="nav-item ms-1">
                    <a class="btn btn-gradient-primary btn-sm px-2 py-1 rounded-pill fw-bold" href="{{route('login')}}" style="background: linear-gradient(45deg, #667eea 0%, #764ba2 100%); border: none; box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4); transition: all 0.3s ease; text-shadow: 0 1px 2px rgba(0,0,0,0.2); font-size: 0.75rem;"><i class="fas fa-sign-in-alt me-1"></i> Login</a>
                </li>
                @endif
            </ul>
        </div>
    </div>
</nav>

<style>
/* Enhanced Navigation Styles */
.navbar-nav .nav-link {
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(8px);
    color: rgba(255, 255, 255, 0.9) !important;
    font-size: 0.75rem;
    padding: 0.3rem 0.6rem !important;
}

.navbar-nav .nav-link i {
    font-size: 0.75rem !important;
    width: 0.75rem !important;
    height: 0.75rem !important;
    display: inline-block !important;
    text-align: center !important;
    line-height: 0.75rem !important;
    margin-right: 0.4rem !important;
}

.dropdown-item i {
    font-size: 0.75rem !important;
    width: 0.75rem !important;
    height: 0.75rem !important;
    display: inline-block !important;
    text-align: center !important;
    line-height: 0.75rem !important;
    margin-right: 0.4rem !important;
}

.btn-gradient-primary i {
    font-size: 0.65rem !important;
    width: 0.65rem !important;
    height: 0.65rem !important;
    display: inline-block !important;
    text-align: center !important;
    line-height: 0.65rem !important;
    margin-right: 0.3rem !important;
}

.navbar-nav .nav-link:hover {
    background: rgba(255, 255, 255, 0.2);
    border: 1px solid rgba(255, 255, 255, 0.3);
    color: #fff !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 15px rgba(255, 255, 255, 0.1);
}

.navbar-nav .nav-link.active {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.9), rgba(118, 75, 162, 0.9));
    border: 1px solid rgba(102, 126, 234, 0.5);
    color: white !important;
    box-shadow: 0 4px 20px rgba(102, 126, 234, 0.4);
    transform: translateY(-1px);
}

.btn-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    border: 1px solid rgba(102, 126, 234, 0.3) !important;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3) !important;
    font-size: 0.65rem !important;
    padding: 0.3rem 0.6rem !important;
}

.btn-gradient-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 25px rgba(102, 126, 234, 0.5) !important;
    background: linear-gradient(135deg, #764ba2 0%, #667eea 100%) !important;
    border: 1px solid rgba(102, 126, 234, 0.5) !important;
}

.navbar-brand:hover {
    transform: scale(1.02);
    transition: all 0.3s ease;
}

/* Dropdown menu styles */
.dropdown-menu {
    min-width: 220px;
    padding: 0.75rem 0;
    border-radius: 15px;
    background: rgba(26, 26, 46, 0.95) !important;
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255,255,255,0.15) !important;
}

.dropdown-item {
    padding: 0.6rem 1.2rem;
    border-radius: 10px;
    margin: 0.15rem 0.75rem;
    font-weight: 500;
    color: rgba(255, 255, 255, 0.9) !important;
    background: transparent;
    border: 1px solid transparent;
}

.dropdown-item:hover {
    background: rgba(255, 255, 255, 0.15) !important;
    color: #fff !important;
    border: 1px solid rgba(255, 255, 255, 0.2);
    transform: translateX(5px);
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
}

.dropdown-item.active {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.9), rgba(118, 75, 162, 0.9)) !important;
    color: white !important;
    border: 1px solid rgba(102, 126, 234, 0.5);
    box-shadow: 0 2px 15px rgba(102, 126, 234, 0.3);
}

/* Enhanced responsive design */
@media (min-width: 992px) {
    .navbar-nav {
        font-size: 0.85rem !important;
        gap: 0.8rem !important;
    }
    
    .navbar-nav .nav-link {
        padding: 0.5rem 0.8rem !important;
    }
    
    .navbar-nav .nav-link i {
        font-size: 0.8rem !important;
        width: 0.8rem !important;
        height: 0.8rem !important;
        line-height: 0.8rem !important;
        margin-right: 0.4rem !important;
    }
    
    .dropdown-item i {
        font-size: 0.8rem !important;
        width: 0.8rem !important;
        height: 0.8rem !important;
        line-height: 0.8rem !important;
        margin-right: 0.4rem !important;
    }
    
    .btn-gradient-primary i {
        font-size: 0.7rem !important;
        width: 0.7rem !important;
        height: 0.7rem !important;
        line-height: 0.7rem !important;
        margin-right: 0.3rem !important;
    }
}

/* Responsive adjustments */
@media (max-width: 1400px) {
    .navbar-nav {
        gap: 0.5rem !important;
        font-size: 0.8rem !important;
        padding: 0 0.8rem !important;
    }
    
    .navbar-nav .nav-link {
        padding: 0.4rem 0.6rem !important;
    }
    
    .navbar-nav .nav-link i {
        font-size: 0.75rem !important;
        width: 0.75rem !important;
        height: 0.75rem !important;
        line-height: 0.75rem !important;
        margin-right: 0.35rem !important;
    }
    
    .dropdown-item i {
        font-size: 0.75rem !important;
        width: 0.75rem !important;
        height: 0.75rem !important;
        line-height: 0.75rem !important;
        margin-right: 0.35rem !important;
    }
    
    .btn-gradient-primary {
        font-size: 0.7rem !important;
        padding: 0.3rem 0.6rem !important;
    }
    
    .btn-gradient-primary i {
        font-size: 0.65rem !important;
        width: 0.65rem !important;
        height: 0.65rem !important;
        line-height: 0.65rem !important;
        margin-right: 0.3rem !important;
    }
}

@media (max-width: 1400px) {
    .navbar-nav {
        gap: 0.4rem !important;
        font-size: 0.75rem !important;
        padding: 0 0.6rem !important;
    }
    
    .navbar-nav .nav-link {
        padding: 0.3rem 0.5rem !important;
        font-size: 0.7rem;
    }
    
    .navbar-nav .nav-link i {
        font-size: 0.7rem !important;
        width: 0.7rem !important;
        height: 0.7rem !important;
        line-height: 0.7rem !important;
        margin-right: 0.3rem !important;
    }
    
    .dropdown-item i {
        font-size: 0.7rem !important;
        width: 0.7rem !important;
        height: 0.7rem !important;
        line-height: 0.7rem !important;
        margin-right: 0.3rem !important;
    }
    
    .navbar-brand {
        font-size: 0.9rem !important;
    }
    
    .navbar-brand img {
        max-height: 26px !important;
    }
    
    .btn-gradient-primary i {
        font-size: 0.6rem !important;
        width: 0.6rem !important;
        height: 0.6rem !important;
        line-height: 0.6rem !important;
        margin-right: 0.25rem !important;
    }
}

@media (max-width: 1200px) {
    .navbar-nav {
        gap: 0.3rem !important;
        font-size: 0.7rem !important;
        padding: 0 0.4rem !important;
    }
    
    .navbar-nav .nav-link {
        padding: 0.25rem 0.4rem !important;
        font-size: 0.65rem;
    }
    
    .navbar-nav .nav-link i {
        font-size: 0.65rem !important;
        width: 0.65rem !important;
        height: 0.65rem !important;
        line-height: 0.65rem !important;
        margin-right: 0.25rem !important;
    }
    
    .dropdown-item i {
        font-size: 0.65rem !important;
        width: 0.65rem !important;
        height: 0.65rem !important;
        line-height: 0.65rem !important;
        margin-right: 0.25rem !important;
    }
    
    .navbar-brand {
        font-size: 0.85rem !important;
    }
    
    .navbar-brand img {
        max-height: 24px !important;
    }
    
    .btn-gradient-primary {
        font-size: 0.65rem !important;
        padding: 0.25rem 0.4rem !important;
    }
    
    .btn-gradient-primary i {
        font-size: 0.55rem !important;
        width: 0.55rem !important;
        height: 0.55rem !important;
        line-height: 0.55rem !important;
        margin-right: 0.2rem !important;
    }
}

@media (max-width: 991px) {
    .navbar-nav {
        gap: 0.5rem !important;
        margin-top: 1rem;
        font-size: 0.9rem !important;
        padding: 0 !important;
        flex-direction: column !important;
        justify-content: flex-start !important;
    }
    
    .navbar-nav .nav-item {
        width: 100%;
    }
    
    .navbar-nav .nav-link {
        padding: 0.6rem 1rem !important;
        margin: 0.2rem 0;
        border-radius: 12px !important;
        width: 100%;
        text-align: center;
        font-size: 0.85rem;
    }
    
    .btn-gradient-primary {
        margin-top: 0.5rem;
        width: 100%;
        text-align: center;
        font-size: 0.85rem !important;
        padding: 0.6rem 1rem !important;
    }
    
    .dropdown-menu {
        position: static !important;
        transform: none !important;
        background: rgba(255, 255, 255, 0.1) !important;
        border: none !important;
        box-shadow: none !important;
        margin-top: 0.5rem;
        width: 100%;
    }
}

@media (max-width: 768px) {
    .navbar-nav {
        flex-wrap: wrap !important;
        gap: 0.2rem !important;
        font-size: 0.65rem !important;
        padding: 0 0.2rem !important;
    }
    
    .navbar-nav .nav-link {
        padding: 0.2rem 0.3rem !important;
        font-size: 0.6rem;
    }
    
    .navbar-nav .nav-link i {
        font-size: 0.6rem !important;
        width: 0.6rem !important;
        height: 0.6rem !important;
        line-height: 0.6rem !important;
        margin-right: 0.2rem !important;
    }
    
    .dropdown-item i {
        font-size: 0.6rem !important;
        width: 0.6rem !important;
        height: 0.6rem !important;
        line-height: 0.6rem !important;
        margin-right: 0.2rem !important;
    }
    
    .navbar-brand {
        font-size: 0.8rem !important;
    }
    
    .navbar-brand img {
        max-height: 22px !important;
    }
    
    .btn-gradient-primary {
        font-size: 0.6rem !important;
        padding: 0.2rem 0.3rem !important;
    }
    
    .btn-gradient-primary i {
        font-size: 0.5rem !important;
        width: 0.5rem !important;
        height: 0.5rem !important;
        line-height: 0.5rem !important;
        margin-right: 0.15rem !important;
    }
}

@media (max-width: 576px) {
    .navbar-nav {
        gap: 0.1rem !important;
        font-size: 0.6rem !important;
        padding: 0 0.1rem !important;
    }
    
    .navbar-nav .nav-link {
        padding: 0.15rem 0.25rem !important;
        font-size: 0.55rem;
    }
    
    .navbar-nav .nav-link i {
        font-size: 0.55rem !important;
        width: 0.55rem !important;
        height: 0.55rem !important;
        line-height: 0.55rem !important;
        margin-right: 0.15rem !important;
    }
    
    .dropdown-item i {
        font-size: 0.55rem !important;
        width: 0.55rem !important;
        height: 0.55rem !important;
        line-height: 0.55rem !important;
        margin-right: 0.15rem !important;
    }
    
    .navbar-brand {
        font-size: 0.75rem !important;
    }
    
    .navbar-brand img {
        max-height: 20px !important;
    }
    
    .btn-gradient-primary {
        font-size: 0.55rem !important;
        padding: 0.15rem 0.25rem !important;
    }
    
    .btn-gradient-primary i {
        font-size: 0.45rem !important;
        width: 0.45rem !important;
        height: 0.45rem !important;
        line-height: 0.45rem !important;
        margin-right: 0.1rem !important;
    }
}
</style>