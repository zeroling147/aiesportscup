<div class="card">
    <div class="card-header">
        <h4>{{ __('Settings Navigation') }}</h4>
    </div>
    <div class="card-body p-0">
        <ul class="nav nav-pills flex-column settings-nav">
            <li class="nav-item">
                <a href="{{ route('admin.generalSetting') }}" class="nav-link {{ request()->routeIs('admin.generalSetting') ? 'active' : '' }}">
                    <i class="fas fa-cog mr-2"></i> {{ __('General Settings') }}
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.logoSetting') }}" class="nav-link {{ request()->routeIs('admin.logoSetting') ? 'active' : '' }}">
                    <i class="fas fa-image mr-2"></i> {{ __('Logo & Favicon') }}
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.emailSetting') }}" class="nav-link {{ request()->routeIs('admin.emailSetting') ? 'active' : '' }}">
                    <i class="fas fa-envelope mr-2"></i> {{ __('Email Settings') }}
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.socialSetting') }}" class="nav-link {{ request()->routeIs('admin.socialSetting') ? 'active' : '' }}">
                    <i class="fas fa-share-alt mr-2"></i> {{ __('Social Media') }}
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.paymentSetting') }}" class="nav-link {{ request()->routeIs('admin.paymentSetting') ? 'active' : '' }}">
                    <i class="fas fa-credit-card mr-2"></i> {{ __('Payment Gateways') }}
                </a>
            </li>
         
         
            <li class="nav-item">
                <a href="{{ route('admin.actionSetting') }}" class="nav-link {{ request()->routeIs('admin.actionSetting') ? 'active' : '' }}">
                    <i class="fas fa-mobile-alt mr-2"></i> {{ __('App Action Section') }}
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.followSetting') }}" class="nav-link {{ request()->routeIs('admin.followSetting') ? 'active' : '' }}">
                    <i class="fas fa-share-alt mr-2"></i> {{ __('Follow Us Section') }}
                </a>
            </li>
        </ul>
    </div>
</div>
<style>
    .settings-nav .nav-link {
        color: #6c757d;
        border-radius: 0;
        padding: 12px 20px;
        border-bottom: 1px solid #f8f9fa;
    }
    
    .settings-nav .nav-link.active {
        background-color: #4e73df;
        color: white;
        border-left: 4px solid #2e59d9;
    }
    
    .settings-nav .nav-link:hover:not(.active) {
        background-color: #f8f9fa;
    }
</style> 