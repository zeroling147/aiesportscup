<nav class="side-bar user-sidebar">
    <div class="side-bar-logo">
        <a href="{{ route('dashboard.index') }}">
            <img src="{{ getMedia(getvalue('admin_logo')) }}" alt="Logo">
        </a>
        <button class="close-btn"><i class="fas fa-times"></i></button>
    </div>
    
    <!-- User Profile Section -->
    <div class="side-bar-manu">
        
        
        <div class="menu-category">
            
            <ul class="menu-items">
                <li class="{{ Request::routeIs('dashboard.index') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.index') }}">
                        <span class="sidebar-icon">
                            <i class="fas fa-home"></i>
                        </span>
                        <span class="menu-title">{{ __('Dashboard') }}</span>
                    </a>
                </li>
            </ul>
        </div>
        
        <div class="menu-category">
            
            <ul class="menu-items">
                <li class="{{ Request::routeIs('dashboard.myteams') || Request::routeIs('dashboard.team.*') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.myteams') }}">
                        <span class="sidebar-icon">
                            <i class="fas fa-users"></i>
                        </span>
                        <span class="menu-title">{{ __('My Teams') }}</span>
                        @if(isset($my_teams_count) && $my_teams_count > 0)
                        <span class="menu-badge">{{ $my_teams_count }}</span>
                        @endif
                    </a>
                </li>
                
                <li class="{{ Request::routeIs('dashboard.channels') || Request::routeIs('dashboard.channel.*') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.channels') }}">
                        <span class="sidebar-icon">
                            <i class="fas fa-tv"></i>
                        </span>
                        <span class="menu-title">{{ __('Channels Management') }}</span>
                    </a>
                </li>
                
                <li class="{{ Request::routeIs('dashboard.tournaments') || Request::routeIs('dashboard.tournament.*') ? 'active' : '' }}">
                    <a href="#tournamentsSubmenu" data-bs-toggle="collapse" aria-expanded="{{ Request::routeIs('dashboard.tournaments') || Request::routeIs('dashboard.tournament.*') ? 'true' : 'false' }}">
                        <span class="sidebar-icon">
                            <i class="fas fa-trophy"></i>
                        </span>
                        <span class="menu-title">{{ __('Tournaments') }}</span>
                        <span class="submenu-arrow">
                            <i class="fas fa-chevron-{{ Request::routeIs('dashboard.tournaments') || Request::routeIs('dashboard.tournament.*') ? 'down' : 'right' }}"></i>
                        </span>
                    </a>
                    <ul class="collapse submenu {{ Request::routeIs('dashboard.tournaments') || Request::routeIs('dashboard.tournament.*')|| Request::routeIs('dashboard.my-tournaments.*') ? 'show' : '' }}" id="tournamentsSubmenu">
                        <li>
                            <a href="{{ route('dashboard.tournaments') }}" class="{{ Request::routeIs('dashboard.tournaments') ? 'active' : '' }}">
                                <span class="sidebar-icon"><i class="fas fa-list"></i></span>
                                <span class="menu-title">{{ __('All Tournaments') }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('dashboard.createTournament') }}" class="{{ Request::routeIs('dashboard.createTournament') ? 'active' : '' }}">
                                <span class="sidebar-icon"><i class="fas fa-plus"></i></span>
                                <span class="menu-title">{{ __('Create New') }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('dashboard.tournaments', ['filter' => 'registered']) }}" class="{{ Request::is('*/dashboard/tournaments?filter=registered') ? 'active' : '' }}">
                                <span class="sidebar-icon"><i class="fas fa-clipboard"></i></span>
                                <span class="menu-title">{{ __('Upcoming ') }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('dashboard.myTournaments', ) }}" class="{{ Request::is('*/dashboard/my-tournaments') ? 'active' : '' }}">
                                <span class="sidebar-icon"><i class="fas fa-clipboard"></i></span>
                                <span class="menu-title">{{ __('My Tournaments') }}</span>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
        
        <div class="menu-category">
            
            <ul class="menu-items">
                <li class="{{ Request::routeIs('dashboard.wallet') || 
                               Request::routeIs('dashboard.deposit') || 
                               Request::routeIs('dashboard.transferAmount') || 
                               Request::routeIs('dashboard.depositlist') || 
                               Request::routeIs('dashboard.withdraw') || 
                               Request::routeIs('dashboard.withdraw_list') ? 'active' : '' }}">
                    <a href="#walletSubMenu" data-bs-toggle="collapse" aria-expanded="{{ Request::routeIs('dashboard.wallet') || 
                                                                                         Request::routeIs('dashboard.deposit') || 
                                                                                         Request::routeIs('dashboard.transferAmount') || 
                                                                                         Request::routeIs('dashboard.depositlist') || 
                                                                                         Request::routeIs('dashboard.withdraw') || 
                                                                                         Request::routeIs('dashboard.withdraw_list') ? 'true' : 'false' }}">
                        <span class="sidebar-icon">
                            <i class="fas fa-credit-card"></i>
                        </span>
                        <span class="menu-title">{{ __('Wallet') }}</span>
                        <span class="submenu-arrow">
                            <i class="fas fa-chevron-{{ Request::routeIs('dashboard.wallet') || Request::routeIs('dashboard.deposit') || Request::routeIs('dashboard.transferAmount') || Request::routeIs('dashboard.depositlist') || Request::routeIs('dashboard.withdraw') || Request::routeIs('dashboard.withdraw_list') ? 'down' : 'right' }}"></i>
                        </span>
                    </a>
                    <ul class="collapse submenu {{ Request::routeIs('dashboard.wallet') || 
                                        Request::routeIs('dashboard.deposit') || 
                                        Request::routeIs('dashboard.transferAmount') || 
                                        Request::routeIs('dashboard.depositlist') || 
                                        Request::routeIs('dashboard.withdraw') || 
                                        Request::routeIs('dashboard.withdraw_list') ? 'show' : '' }}" id="walletSubMenu">
                        <li>
                            <a href="{{ route('dashboard.wallet') }}" class="{{ Request::routeIs('dashboard.wallet') ? 'active' : '' }}">
                                <span class="sidebar-icon"><i class="fas fa-tachometer-alt"></i></span>
                                <span class="menu-title">{{ __('Overview') }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('dashboard.deposit') }}" class="{{ Request::routeIs('dashboard.deposit') ? 'active' : '' }}">
                                <span class="sidebar-icon"><i class="fas fa-arrow-down"></i></span>
                                <span class="menu-title">{{ __('Deposit') }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('dashboard.withdraw') }}" class="{{ Request::routeIs('dashboard.withdraw') ? 'active' : '' }}">
                                <span class="sidebar-icon"><i class="fas fa-arrow-up"></i></span>
                                <span class="menu-title">{{ __('Withdraw') }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('dashboard.transferAmount') }}" class="{{ Request::routeIs('dashboard.transferAmount') ? 'active' : '' }}">
                                <span class="sidebar-icon"><i class="fas fa-exchange-alt"></i></span>
                                <span class="menu-title">{{ __('Transfer') }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('dashboard.depositlist') }}" class="{{ Request::routeIs('dashboard.depositlist') ? 'active' : '' }}">
                                <span class="sidebar-icon"><i class="fas fa-history"></i></span>
                                <span class="menu-title">{{ __('Deposits History') }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('dashboard.withdraw_list') }}" class="{{ Request::routeIs('dashboard.withdraw_list') ? 'active' : '' }}">
                                <span class="sidebar-icon"><i class="fas fa-history"></i></span>
                                <span class="menu-title">{{ __('Withdrawals History') }}</span>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
        
        <div class="menu-category">
            
            <ul class="menu-items">
                <li class="{{ Request::routeIs('dashboard.my-organizations') || Request::routeIs('dashboard.organizations.*') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.my-organizations') }}">
                        <span class="sidebar-icon">
                            <i class="fas fa-building"></i>
                        </span>
                        <span class="menu-title">{{ __('Organizations') }}</span>
                    </a>
                </li>
                
                <li class="{{ Request::routeIs('dashboard.portfolios') || Request::routeIs('dashboard.portfolio.*') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.portfolios') }}">
                        <span class="sidebar-icon">
                            <i class="fas fa-folder-open"></i>
                        </span>
                        <span class="menu-title">{{ __('Portfolio') }}</span>
                    </a>
                </li>
                
                <li class="{{ Request::routeIs('dashboard.courses.*') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.courses.index') }}">
                        <span class="sidebar-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </span>
                        <span class="menu-title">{{ __('My Courses') }}</span>
                    </a>
                </li>
            </ul>
        </div>
        
        <div class="menu-category">
            
            <ul class="menu-items">
                <li class="{{ Request::routeIs('dashboard.setting') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.setting') }}">
                        <span class="sidebar-icon">
                            <i class="fas fa-user"></i>
                        </span>
                        <span class="menu-title">{{ __('Profile Settings') }}</span>
                    </a>
                </li>
                
             
            </ul>
        </div>
        <div class="menu-category">
            
            <ul class="menu-items">
                <li class="{{ Request::routeIs('dashboard.plans') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.plans') }}">
                        <span class="sidebar-icon">
                            <i class="fas fa-user"></i>
                        </span>
                        <span class="menu-title">{{ __('Subscription Plans') }}</span>
                    </a>
                </li>
                
             
            </ul>
        </div>
         <div class="menu-category">
            
            <ul class="menu-items">
                <li class="{{ Request::routeIs('dashboard.notifications') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.notifications') }}">
                        <span class="sidebar-icon">
                            <i class="fas fa-bell"></i>
                        </span>
                        <span class="menu-title">{{ __('Notifications') }}</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
    
    {{-- <div class="sidebar-footer">
        <div class="balance-indicator">
            <i class="fas fa-credit-card balance-icon"></i>
            <div class="balance-info">
                <span class="balance-label">{{ __('Balance') }}</span>
                <span class="balance-amount">{{ isset($wallet_balance) ? number_format($wallet_balance, 2) : '0.00' }}</span>
            </div>
        </div>
    </div> --}}
</nav>