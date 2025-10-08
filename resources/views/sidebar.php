<nav class="side-bar">
    <div class="side-bar-logo">
        <a href="javascript:void(0)"><img
                src="{{ getMedia(getvalue('site_logo'))}}"
                alt="Logo"></a>
        <button class="close-btn"><i class="fal fa-times"></i></button>
    </div>
    <div class="side-bar-manu">
        <ul>
            @canany(['dashboard-read'])
                <li class="{{ Request::routeIs('admin.dashboard.index') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard.index') }}">
                        <span class="sidebar-icon">
                            <i class="fa fa-home"></i>
                        </span>
                        {{ __('Dashboard') }}
                    </a>
                </li>
            @endcanany


            <li class="{{ Request::routeIs('admin.banners.index', 'admin.banners.create', 'admin.banners.edit') ? 'active' : '' }}">
                <a href="{{ route('admin.banners.index') }}" class="active">
                    <span class="sidebar-icon">
                        <i class="fas fa-bullhorn"></i>
                    </span>
                    {{ __('Banners') }}
                </a>
            </li>
            <li class="{{ Request::routeIs('admin.games.index', 'admin.games.create', 'admin.games.edit') ? 'active' : '' }}">
                <a href="{{ route('admin.games.index') }}" class="active">
                    <span class="sidebar-icon">
                        <i class="fa fa-gamepad"></i>
                    </span>
                    {{ __('Games') }}
                </a>
            </li>
            <li class="{{ Request::routeIs('admin.tournaments.index') ? 'active' : '' }}">
                <a href="{{ route('admin.tournaments.index') }}" class="active">
                    <span class="sidebar-icon">
                        <i class="fas fa-trophy"></i>
                    </span>
                    {{ __('Tournament') }}
                </a>
            </li>
            <li class="{{ Request::routeIs('admin.organizations.index') ? 'active' : '' }}">
                <a href="{{ route('admin.organizations.index') }}" class="active">
                    <span class="sidebar-icon">
                        <i class="fas fa-sitemap"></i>
                    </span>
                    {{ __('Organization') }}
                </a>
            </li>
            <li class="{{ Request::routeIs('admin.users.index') ? 'active' : '' }}">
                <a href="{{ route('admin.users.index') }}" class="active">
                    <span class="sidebar-icon">
                        <i class="fas fa-users"></i>
                    </span>
                    {{ __('Users') }}
                </a>
            </li>

            <li class="{{ Request::routeIs('admin.packages.index') ? 'active' : '' }}">
                <a href="{{ route('admin.packages.index') }}" class="active">
                    <span class="sidebar-icon">
                        <i class="far fa-money-bill-alt"></i>
                    </span>
                    {{ __('Packages') }}
                </a>
            </li>
            <li class="{{ Request::routeIs('admin.withdrawrequests.index') ? 'active' : '' }}">
                <a href="{{ route('admin.withdrawrequests.index') }}" class="active">
                    <span class="sidebar-icon">
                        <i class="fas fa-money-bill-alt"></i>
                    </span>
                    {{ __('Withdraw Requests') }}
                </a>
            </li>
            <li class="{{ Request::routeIs('admin.channels.index') ? 'active' : '' }}">
                <a href="{{ route('admin.channels.index') }}" class="active">
                    <span class="sidebar-icon">
                        <i class="fas fa-video"></i>
                    </span>
                    {{ __('Channels') }}
                </a>
            </li>
            <li class="{{ Request::routeIs('admin.deposits.index') ? 'active' : '' }}">
                <a href="{{ route('admin.deposits.index') }}" class="active">
                    <span class="sidebar-icon">
                        <i class="fas fa-money-bill-alt"></i>
                    </span>
                    {{ __('Deposit Requests') }}
                </a>
            </li>
            
            <li class="dropdown {{ Request::routeIs('admin.termconditions','admin.privaypolicy','admin.about','admin.cookiepolicy' ) ? 'active' : '' }}">
                <a href="#">
                    <span class="sidebar-icon">
                        <i class="fas fa-cogs"></i>
                    </span>
                    {{ __('Custom Pages') }}
                </a>
                <ul>
                    <li class="{{ Request::routeIs('admin.termconditions') ? 'active' : '' }}">
                        <a href="{{ route('admin.termconditions') }}" class="{{ Request::routeIs('admin.termconditions') ? 'active' : '' }}">
                            <span class="sidebar-icon">
                                <i class="fas fa-file-contract"></i>
                            </span>
                            {{ __('Terms conditions') }}
                        </a>
                    </li>
                    <li >
                        <a href="{{ route('admin.privaypolicy') }}" class="{{ Request::routeIs('admin.privaypolicy') ? 'active' : '' }}">
                            <span class="sidebar-icon">
                                <i class="fas fa-user-shield"></i>
                            </span>
                            {{ __('Privacy Policy') }}
                        </a>
                    </li>
                    <li >
                        <a class="{{ Request::routeIs('admin.about') ? 'active' : '' }}" href="{{ route('admin.about') }}" class="active">
                            <span class="sidebar-icon">
                                <i class="fas fa-info-circle"></i>
                            </span>
                            {{ __('About Us') }}
                        </a>
                    </li>
                    <li class="{{ Request::routeIs('admin.cookiepolicy') ? 'active' : '' }}">
                        <a href="{{ route('admin.cookiepolicy') }}" >
                            <span class="sidebar-icon">
                                <i class="fas fa-cookie"></i>
                            </span>
                            {{ __('Cookies Policy') }}
                        </a>
                    </li>
                    <li class="{{ Request::routeIs('admin.dataDeletion') ? 'active' : '' }}">
                        <a href="{{ route('admin.dataDeletion') }}" >
                            <span class="sidebar-icon">
                                <i class="fas fa-trash-alt"></i>
                            </span>
                            {{ __('Data Deletion') }}
                        </a>
                    </li>
                </ul>
            </li>
        
            <li class="dropdown {{ Request::routeIs('admin.settings.index','admin.system-settings.index','admin.gateways.index' ) ? 'active' : '' }}">
                <a href="#">
                    <span class="sidebar-icon">
                        <i class="fas fa-cogs"></i>
                    </span>
                    {{ __('Settings') }}
                </a>
                <ul>
                    <li>
                        {{-- <a class="{{ Request::routeIs('admin.gateways.index') ? 'active' : '' }}" href="{{ route('admin.gateways.index') }}">
                            {{ __('Payment Gateway') }}
                        </a> --}}
                    </li>
                    <li>
                        {{-- <a class="{{ Request::routeIs('admin.system-settings.index') ? 'active' : '' }}" href="{{ route('admin.system-settings.index') }}">{{ __('System Settings') }}</a> --}}
                    </li>
                    <li>
                        <a class="{{ Request::routeIs('admin.generalSetting') ? 'active' : '' }}" href="{{ route('admin.generalSetting') }}">{{ __('General Settings') }}</a>
                    </li>
                    <li>
                        <a class="{{ Request::routeIs('admin.tournamentSetting') ? 'active' : '' }}" href="{{ route('admin.tournamentSetting') }}">{{ __('Tournament Settings') }}</a>
                    </li>
                    <li>
                        <a class="{{ Request::routeIs('admin.actionSetting') ? 'active' : '' }}" href="{{ route('admin.actionSetting') }}">{{ __('Action Section') }}</a>
                    </li>
                    <li>
                        <a class="{{ Request::routeIs('admin.followSetting') ? 'active' : '' }}" href="{{ route('admin.followSetting') }}">{{ __('Follow Us Section') }}</a>
                    </li>
                </ul>
            </li>
       
        </ul>
    </div>
</nav>
