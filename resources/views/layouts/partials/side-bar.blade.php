<aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-brand">
        <a href="{{ route('dashboard.index') }}" class="d-flex align-items-center">
            @if(getvalue('admin_logo'))
                <div class="sidebar-brand-icon">
                    <img src="{{ getMedia(getvalue('admin_logo')) }}" alt="{{ getvalue('site_name', 'Admin Panel') }}" style="max-height: 30px; max-width: 100%;">
                </div>
            @else
                <div class="sidebar-brand-icon">
                    <i class="fas fa-gamepad"></i>
                </div>
            @endif
        </a>
    </div>
    
    <div class="sidebar-user d-flex align-items-center px-3 py-4">
        <div class="sidebar-user-img">
            <img src="{{ getMedia(Auth::user()->image)}}" alt="User Avatar">
        </div>
        <div class="sidebar-user-info ms-3">
            <div class="sidebar-user-name">{{ auth()->user()->username ?? 'Admin User' }}</div>
            <div class="sidebar-user-role">Administrator</div>
        </div>
    </div>
    
    <hr class="sidebar-divider my-1">
    
    <div class="sidebar-menu admin-sidebar-menu">
        <ul class="nav flex-column">
            
            <!-- OVERVIEW SECTION -->
            {{-- <li class="nav-header">
                <span>OVERVIEW</span>
            </li> --}}
            
            @can('view-dashboard')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard.index') ? 'active' : '' }}" href="{{ route('admin.dashboard.index') }}">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
            @endcan

            <!-- GAMING SECTION -->
            {{-- <li class="nav-header">
                <span>GAMING</span>
            </li> --}}
            
            @can('view-tournament')
                <li class="nav-item has-dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('admin.tournaments*') ? 'active' : '' }}" 
                       href="#" 
                       data-bs-toggle="collapse" 
                       data-bs-target="#tournamentCollapse" 
                       aria-expanded="{{ request()->routeIs('admin.tournaments*') ? 'true' : 'false' }}" 
                       aria-controls="tournamentCollapse">
                        <i class="fas fa-trophy"></i>
                        <span>Tournaments</span>
                    </a>
                    <div class="collapse {{ request()->routeIs('admin.tournaments*') ? 'show' : '' }}" id="tournamentCollapse">
                        <ul class="nav flex-column subnav">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.tournaments.index') ? 'active' : '' }}" href="{{ route('admin.tournaments.index') }}">
                                    <i class="fas fa-list"></i>
                                    <span>All Tournaments</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            @endcan

            @can('view-games')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.games*') ? 'active' : '' }}" href="{{ route('admin.games.index') }}">
                        <i class="fas fa-gamepad"></i>
                        <span>Games</span>
                    </a>
                </li>
            @endcan

            @can('view-organization')
                <li class="nav-item has-dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('admin.organizations*') ? 'active' : '' }}" 
                       href="#" 
                       data-bs-toggle="collapse" 
                       data-bs-target="#organizationCollapse" 
                       aria-expanded="{{ request()->routeIs('admin.organizations*') ? 'true' : 'false' }}" 
                       aria-controls="organizationCollapse">
                        <i class="fas fa-building"></i>
                        <span>Organizations</span>
                    </a>
                    <div class="collapse {{ request()->routeIs('admin.organizations*') ? 'show' : '' }}" id="organizationCollapse">
                        <ul class="nav flex-column subnav">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.organizations.index') ? 'active' : '' }}" href="{{ route('admin.organizations.index') }}">
                                    <i class="fas fa-list"></i>
                                    <span>All Organizations</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            @endcan

            @can('view-teams')
                <li class="nav-item has-dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('admin.teams*') ? 'active' : '' }}" 
                       href="#" 
                       data-bs-toggle="collapse" 
                       data-bs-target="#teamCollapse" 
                       aria-expanded="{{ request()->routeIs('admin.teams*') ? 'true' : 'false' }}" 
                       aria-controls="teamCollapse">
                        <i class="fas fa-users"></i>
                        <span>Teams</span>
                    </a>
                    <div class="collapse {{ request()->routeIs('admin.teams*') ? 'show' : '' }}" id="teamCollapse">
                        <ul class="nav flex-column subnav">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.teams.index') ? 'active' : '' }}" href="{{ route('admin.teams.index') }}">
                                    <i class="fas fa-list"></i>
                                    <span>All Teams</span>
                                </a>
                            </li>
                            @can('add-team')
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.teams.create') ? 'active' : '' }}" href="{{ route('admin.teams.create') }}">
                                        <i class="fas fa-plus"></i>
                                        <span>Create Team</span>
                                    </a>
                                </li>
                            @endcan
                        </ul>
                    </div>
                </li>
            @endcan

            <!-- USER MANAGEMENT SECTION -->
            {{-- <li class="nav-header">
                <span>USER MANAGEMENT</span>
            </li> --}}

            @canany(['view-users', 'view-roles'])
                <li class="nav-item has-dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('admin.users*') || request()->routeIs('admin.roles*') ? 'active' : '' }}" 
                       href="#" 
                       data-bs-toggle="collapse" 
                       data-bs-target="#userCollapse" 
                       aria-expanded="{{ request()->routeIs('admin.users*') || request()->routeIs('admin.roles*') ? 'true' : 'false' }}" 
                       aria-controls="userCollapse">
                        <i class="fas fa-users"></i>
                        <span>Users & Roles</span>
                    </a>
                    <div class="collapse {{ request()->routeIs('admin.users*') || request()->routeIs('admin.roles*') ? 'show' : '' }}" id="userCollapse">
                        <ul class="nav flex-column subnav">
                            @can('view-users')
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                                        <i class="fas fa-user"></i>
                                        <span>All Users</span>
                                    </a>
                                </li>
                            @endcan
                            @can('view-roles')
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.roles*') ? 'active' : '' }}" href="{{ route('admin.roles.index') }}">
                                        <i class="fa fa-shield-alt"></i>
                                        <span>Roles & Permissions</span>
                                    </a>
                                </li>
                            @endcan
                        </ul>
                    </div>
                </li>
            @endcanany

            <!-- FINANCIAL SECTION -->
            @canany(['view-withdraw-requests', 'view-deposits', 'view-packages'])
                {{-- <li class="nav-header">
                    <span>FINANCIAL</span>
                </li> --}}

                @can('view-deposits')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.deposits*') ? 'active' : '' }}" href="{{ route('admin.deposits.index') }}">
                            <i class="fas fa-arrow-down"></i>
                            <span>Deposits</span>
                        </a>
                    </li>
                @endcan

                @can('view-withdraw-requests')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.withdrawrequests*') ? 'active' : '' }}" href="{{ route('admin.withdrawrequests.index') }}">
                            <i class="fas fa-arrow-up"></i>
                            <span>Withdraw Requests</span>
                        </a>
                    </li>
                @endcan

                @can('view-packages')    
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.packages*') ? 'active' : '' }}" href="{{ route('admin.packages.index') }}">
                            <i class="fas fa-cube"></i>
                            <span>Packages</span>
                        </a>
                    </li>
                @endcan
            @endcanany

            <!-- CONTENT MANAGEMENT SECTION -->
            @canany(['view-banners', 'view-blogs', 'view-content-pages', 'view-channels','view-livestream', 'view-courses'])
                {{-- <li class="nav-header">
                    <span>CONTENT</span>
                </li> --}}

                @can('view-banners')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.banners*') ? 'active' : '' }}" href="{{ route('admin.banners.index') }}">
                            <i class="fas fa-image"></i>
                            <span>Banners</span>
                        </a>
                    </li>
                @endcan

                @can('view-blogs')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.blogs*') ? 'active' : '' }}" href="{{ route('admin.blogs.index') }}">
                            <i class="fas fa-newspaper"></i>
                            <span>Blog Posts</span>
                        </a>
                    </li>
                @endcan

                @can('view-courses')
                    <li class="nav-item has-dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('admin.courses*') ? 'active' : '' }}" 
                           href="#" 
                           data-bs-toggle="collapse" 
                           data-bs-target="#courseCollapse" 
                           aria-expanded="{{ request()->routeIs('admin.courses*') ? 'true' : 'false' }}" 
                           aria-controls="courseCollapse">
                            <i class="fas fa-graduation-cap"></i>
                            <span>Learning Management</span>
                        </a>
                        <div class="collapse {{ request()->routeIs('admin.courses*') ? 'show' : '' }}" id="courseCollapse">
                            <ul class="nav flex-column subnav">
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.courses.index') ? 'active' : '' }}" href="{{ route('admin.courses.index') }}">
                                        <i class="fas fa-list"></i>
                                        <span>All Courses</span>
                                    </a>
                                </li>
                                @can('add-course')
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('admin.courses.create') ? 'active' : '' }}" href="{{ route('admin.courses.create') }}">
                                            <i class="fas fa-plus"></i>
                                            <span>Add Course</span>
                                        </a>
                                    </li>
                                @endcan
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.courses.enrollments') ? 'active' : '' }}" href="{{ route('admin.courses.enrollments') }}">
                                        <i class="fas fa-users"></i>
                                        <span>Student Enrollments</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endcan

                @can('view-content-pages')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.pages*') && !request()->has('category') ? 'active' : '' }}" href="{{ route('admin.pages.index') }}">
                            <i class="fas fa-file-alt"></i>
                            <span>Pages</span>
                        </a>
                    </li>
                @endcan
            @endcanany

            <!-- MEDIA SECTION -->
            @canany(['view-channels','view-livestream'])
                {{-- <li class="nav-header">
                    <span>MEDIA</span>
                </li> --}}

                @can('view-channels')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.channels*') ? 'active' : '' }}" href="{{ route('admin.channels.index') }}">
                            <i class="fas fa-tv"></i>
                            <span>Channels</span>
                        </a>
                    </li>
                @endcan

                @can('view-livestreams')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.live-stream*') ? 'active' : '' }}" href="{{ route('admin.livestreams.index') }}">
                            <i class="fas fa-video"></i>
                            <span>Live Streams</span>
                        </a>
                    </li>
                @endcan
            @endcanany

            <!-- COMMUNICATION SECTION -->
            @can('view-subscription')
                {{-- <li class="nav-header">
                    <span>COMMUNICATION</span>
                </li> --}}

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.subscription') ? 'active' : '' }}" href="{{ route('admin.subscription') }}">
                        <i class="fas fa-envelope"></i>
                        <span>Subscriptions</span>
                    </a>
                </li>
            @endcan
            
            <!-- LEGAL & SETTINGS SECTION -->
            {{-- <li class="nav-header">
                <span>SYSTEM</span>
            </li> --}}

            @can('view-pages')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.pages*') && (request()->route('category') === 'policy' || request()->has('category')) ? 'active' : '' }}" 
                       href="{{ route('admin.pages.index') }}?category=policy">
                        <i class="fas fa-gavel"></i>
                        <span>Legal & Policies</span>
                    </a>
                </li>
            @endcan
            
            @can('view-setting')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.generalSetting') ? 'active' : '' }}" href="{{ route('admin.generalSetting') }}">
                        <i class="fas fa-cog"></i>
                        <span>Settings</span>
                    </a>
                </li>
            @endcan
        </ul>
    </div>
    
    <div class="sidebar-footer">
        <a href="{{ route('admin.profiles.index') }}" class="sidebar-footer-item" title="Profile">
            <i class="fas fa-user"></i>
        </a>
        @can('view-setting')
            <a href="{{ route('admin.generalSetting') }}" class="sidebar-footer-item" title="Settings">
                <i class="fas fa-cog"></i>
            </a>    
        @endcan
        <a href="#" data-bs-toggle="modal" data-bs-target="#logoutModal" class="sidebar-footer-item" title="Logout">
            <i class="fas fa-sign-out-alt"></i>
        </a>
    </div>
</aside>

@push('css')
<style>
    /* Enhanced Sidebar Styles */
    .admin-sidebar {
        background: linear-gradient(180deg, #2c3e50 0%, #34495e 100%);
        box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        width: 260px;
        height: 100vh;
        overflow-y: auto;
    }

    .sidebar-brand {
        padding: 1.5rem 1rem;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }

    .sidebar-brand a {
        text-decoration: none;
        color: #fff;
        font-weight: 600;
        font-size: 1.1rem;
    }

    .sidebar-user {
        background: rgba(255,255,255,0.05);
        margin: 0 0.5rem;
        border-radius: 8px;
        backdrop-filter: blur(10px);
    }

    .sidebar-user-img img {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: 2px solid rgba(255,255,255,0.2);
    }

    .sidebar-user-name {
        color: #fff;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .sidebar-user-role {
        color: rgba(255,255,255,0.7);
        font-size: 0.75rem;
    }

    /* Menu Headers */
    .nav-header {
        padding: 1rem 1rem 0.5rem 1rem;
        margin-top: 1rem;
    }

    .nav-header:first-child {
        margin-top: 0.5rem;
    }

    .nav-header span {
        color: rgba(255,255,255,0.5);
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    /* Menu Items */
    .sidebar-menu {
        padding: 0.5rem;
    }

    .nav-item {
        margin-bottom: 0.2rem;
    }

    .nav-link {
        display: flex;
        align-items: center;
        padding: 0.7rem 1rem;
        color: rgba(255,255,255,0.8);
        text-decoration: none;
        border-radius: 6px;
        transition: all 0.3s ease;
        position: relative;
        font-weight: 500;
        font-size: 0.875rem;
    }

    .nav-link:hover {
        background: rgba(255,255,255,0.1);
        color: #fff;
        transform: translateX(2px);
    }

    .nav-link.active {
        background: linear-gradient(135deg, #3498db, #2980b9);
        color: #fff;
        box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
    }

    .nav-link i {
        width: 18px;
        margin-right: 0.75rem;
        text-align: center;
        font-size: 0.9rem;
        flex-shrink: 0;
    }

    /* Dropdown Styles - Fixed Arrow Issue */
    .has-dropdown .nav-link {
        position: relative;
    }

    .has-dropdown .nav-link::after {
        content: '\f107'; /* Font Awesome angle-down */
        font-family: 'Font Awesome 5 Free';
        font-weight: 900;
        position: absolute;
        right: 1rem;
        font-size: 0.75rem;
        transition: transform 0.3s ease;
    }

    .has-dropdown .nav-link[aria-expanded="true"]::after {
        transform: rotate(180deg);
    }

    /* Remove the dropdown-toggle class styling conflicts */
    .nav-link.dropdown-toggle {
        background-image: none !important;
        border: none !important;
    }

    .nav-link.dropdown-toggle:hover {
        background-image: none !important;
    }

    .nav-link.dropdown-toggle:focus {
        box-shadow: none !important;
    }

    .collapse {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .subnav {
        margin: 0.3rem 0 0 0;
        padding: 0;
        background: rgba(0,0,0,0.15);
        border-radius: 4px;
        overflow: hidden;
    }

    .subnav .nav-link {
        padding: 0.6rem 1rem 0.6rem 2.5rem;
        font-size: 0.8rem;
        border-radius: 0;
        margin-bottom: 0;
    }

    .subnav .nav-link:hover {
        background: rgba(255,255,255,0.08);
        transform: none;
    }

    .subnav .nav-link.active {
        background: rgba(52, 152, 219, 0.2);
        border-left: 3px solid #3498db;
    }

    .subnav .nav-link i {
        font-size: 0.75rem;
        width: 14px;
        margin-right: 0.5rem;
    }

    /* Footer */
    .sidebar-footer {
        display: flex;
        justify-content: center;
        gap: 0.5rem;
        padding: 1rem;
        border-top: 1px solid rgba(255,255,255,0.1);
        margin-top: auto;
    }

    .sidebar-footer-item {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        background: rgba(255,255,255,0.1);
        color: rgba(255,255,255,0.8);
        text-decoration: none;
        border-radius: 6px;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }

    .sidebar-footer-item:hover {
        background: rgba(255,255,255,0.2);
        color: #fff;
        transform: translateY(-2px);
    }

    /* Scrollbar */
    .admin-sidebar::-webkit-scrollbar {
        width: 4px;
    }

    .admin-sidebar::-webkit-scrollbar-track {
        background: rgba(255,255,255,0.1);
        border-radius: 2px;
    }

    .admin-sidebar::-webkit-scrollbar-thumb {
        background: rgba(255,255,255,0.3);
        border-radius: 2px;
    }

    .admin-sidebar::-webkit-scrollbar-thumb:hover {
        background: rgba(255,255,255,0.5);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .admin-sidebar {
            width: 280px;
        }
        
        .sidebar-user-info {
            display: block;
        }
        
        .nav-link span {
            display: inline;
        }
    }

    @media (max-width: 576px) {
        .admin-sidebar {
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }
        
        .admin-sidebar.show {
            transform: translateX(0);
        }
    }
</style>
@endpush

@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Enhanced dropdown functionality
        const dropdownToggles = document.querySelectorAll('.nav-link.dropdown-toggle');
        
        dropdownToggles.forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('data-bs-target');
                const target = document.querySelector(targetId);
                const isExpanded = this.getAttribute('aria-expanded') === 'true';
                
                // Close all other dropdowns
                dropdownToggles.forEach(otherToggle => {
                    if (otherToggle !== toggle) {
                        const otherTargetId = otherToggle.getAttribute('data-bs-target');
                        const otherTarget = document.querySelector(otherTargetId);
                        
                        otherToggle.setAttribute('aria-expanded', 'false');
                        otherTarget.classList.remove('show');
                    }
                });
                
                // Toggle current dropdown
                if (isExpanded) {
                    this.setAttribute('aria-expanded', 'false');
                    target.classList.remove('show');
                } else {
                    this.setAttribute('aria-expanded', 'true');
                    target.classList.add('show');
                }
            });
        });

        // Smooth scroll for menu items
        const menuLinks = document.querySelectorAll('.nav-link:not(.dropdown-toggle)');
        menuLinks.forEach(link => {
            link.addEventListener('click', function() {
                // Add loading state
                this.style.opacity = '0.7';
                setTimeout(() => {
                    this.style.opacity = '1';
                }, 200);
            });
        });

        // Auto-expand active dropdown on page load
        const activeDropdowns = document.querySelectorAll('.collapse.show');
        activeDropdowns.forEach(collapse => {
            const toggleId = collapse.id;
            const toggle = document.querySelector(`[data-bs-target="#${toggleId}"]`);
            if (toggle) {
                toggle.setAttribute('aria-expanded', 'true');
            }
        });
    });
</script>
@endpush