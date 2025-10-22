<nav class="admin-topbar navbar navbar-expand navbar-dark admin-header-bg shadow-sm" id="adminTopbar">
    <!-- Sidebar Toggle (Topbar) -->
    <button id="sidebarToggleTop" class="sidebar-toggle me-3">
        <i class="fas fa-bars"></i>
    </button>
    
    <!-- Topbar Branding (Mobile Only) -->
    <div class="d-sm-none d-flex align-items-center">
        @if(getvalue('mobile_logo'))
            <a href="{{ route('dashboard.index') }}" class="navbar-brand p-0">
                <img src="{{ getMedia(getvalue('mobile_logo')) }}" alt="{{ getvalue('site_name', 'Admin Panel') }}" style="height: 30px; max-width: 100%;">
            </a>
        @else
            <i class="fas fa-gamepad text-primary me-2"></i>
            <h6 class="mb-0 font-weight-bold">{{ getvalue('site_name', 'Admin Panel') }}</h6>
        @endif
    </div>
    
    <!-- Topbar Search -->
    <div class="d-none d-md-flex ms-3 me-auto w-100">
        <a href="{{ url('/') }}" class="btn btn-primary me-2" target="_blank">
            <i class="fas fa-globe me-1"></i>
            Visit Website
        </a>
        <a href="{{ route('dashboard.index') }}" class="btn btn-secondary" target="_blank">
            <i class="fas fa-user me-1"></i>
            Visit User Dashboard
        </a>
    </div>

    <!-- Topbar Navbar -->
    <ul class="navbar-nav ms-auto">
        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
        <li class="nav-item dropdown no-arrow d-sm-none">
            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-search fa-fw"></i>
            </a>
            <!-- Dropdown - Search -->
            <div class="dropdown-menu dropdown-menu-end p-3 shadow animated--grow-in" aria-labelledby="searchDropdown">
                <form class="form-inline w-100 navbar-search">
                    <div class="input-group">
                        <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..." aria-label="Search">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="button">
                                <i class="fas fa-search fa-sm"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </li>

        <!-- Language Selector -->
      

        <div class="topbar-divider d-none d-sm-block"></div>

        <!-- User Dropdown -->
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle user-dropdown-link" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="d-none d-lg-inline text-gray-600 small me-2">{{ auth()->user()->name ?? 'Admin User' }}</span>
                <div class="topbar-user-avatar">
                    <img class="img-profile rounded-circle" src="{{ getMedia(Auth::user()->image)}}" alt="User Avatar">
                </div>
            </a>
            <!-- Dropdown - User Information -->
            <div class="dropdown-menu dropdown-menu-end shadow animated--grow-in" aria-labelledby="userDropdown">
                <div class="dropdown-user-info">
                    <div class="user-card d-flex align-items-center">
                        <div class="user-avatar me-3">
                            <img src="{{ getMedia(Auth::user()->image)}}" class="dropdown-user-img" alt="User">
                        </div>
                        <div class="user-info">
                            <h6 class="mb-0 text-dark">{{ auth()->user()->username ?? 'Admin User' }}</h6>
                            <p class="small text-muted mb-0">Administrator</p>
                            <span class="badge bg-success badge-sm mt-1">Online</span>
                        </div>
                    </div>
                </div>
                
                <div class="dropdown-divider"></div>
                
                <div class="dropdown-menu-links">
                    <a class="dropdown-item d-flex align-items-center py-2" href="{{ route('admin.profiles.index') }}">
                        <div class="dropdown-item-icon me-3 text-center">
                            <i class="fas fa-user fa-sm fa-fw text-gray-400"></i>
                        </div>
                        <div>
                            <span>My Profile</span>
                            <p class="small text-muted mb-0">Account settings and more</p>
                        </div>
                    </a>
                    {{-- <a class="dropdown-item d-flex align-items-center py-2" href="#">
                        <div class="dropdown-item-icon me-3 text-center">
                            <i class="fas fa-cogs fa-sm fa-fw text-gray-400"></i>
                        </div>
                        <div>
                            <span>Settings</span>
                            <p class="small text-muted mb-0">Manage system configuration</p>
                        </div>
                    </a> --}}
                    {{-- <a class="dropdown-item d-flex align-items-center py-2" href="{{ url('admin.activity') }}">
                        <div class="dropdown-item-icon me-3 text-center">
                            <i class="fas fa-list fa-sm fa-fw text-gray-400"></i>
                        </div>
                        <div>
                            <span>Activity Log</span>
                            <p class="small text-muted mb-0">View your recent activity</p>
                        </div>
                    </a> --}}
                </div>
                
                <div class="dropdown-divider"></div>
                
                <a class="dropdown-item d-flex align-items-center py-2" href="#" data-bs-toggle="modal" data-bs-target="#logoutModal">
                    <div class="dropdown-item-icon me-3 text-center">
                        <i class="fas fa-sign-out-alt fa-sm fa-fw text-danger"></i>
                    </div>
                    <div>
                        <span class="text-danger">Logout</span>
                        <p class="small text-muted mb-0">Securely sign out of your account</p>
                    </div>
                </a>
            </div>
        </li>
    </ul>
</nav>

<style>
/* Profile image styling fix */
.topbar-user-avatar {
    position: relative;
    width: 32px;
    height: 32px;
    overflow: hidden;
    border-radius: 50%;
}

.topbar-user-avatar .img-profile {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.user-status-indicator {
    position: absolute;
    bottom: 0;
    right: 0;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    border: 1px solid #fff;
}

/* Dropdown styling */
.user-dropdown-link {
    display: flex;
    align-items: center;
}

.dropdown-user-img {
    width: 50px;
    height: 50px;
    object-fit: cover;
    border-radius: 50%;
}

.dropdown-user-info {
    padding: 1rem;
    background-color: #f8f9fc;
    border-radius: 0.35rem 0.35rem 0 0;
}

.dropdown-menu-links .dropdown-item {
    white-space: normal;
    color:#000;
}

.dropdown-item-icon {
    width: 24px;
}
</style>