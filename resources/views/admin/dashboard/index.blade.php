@extends('layouts.master')

@section('title')
{{ __('Dashboard') }}
@endsection

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}">
@endsection

@section('main_content')
<div class="container-fluid dashboard-container">
    <!-- Welcome Section -->
    <div class="welcome-section mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h2>{{ __('Welcome back') }}, {{ auth()->user()->name ?? 'Admin' }}</h2>
                <p class="text-muted">{{ __('Here\'s an overview of your platform\'s performance') }}</p>
            </div>
            <div class="col-md-4 text-end">
               
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row stats-container">
        <!-- Banners Card -->
        <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 mb-4">
            <div class="stat-card-modern">
                <div class="stat-card-icon bg-primary-soft">
                    <i class="far fa-newspaper"></i>
                </div>
                <div class="stat-card-info">
                    <h3 class="stat-value">{{ number_format($banner_count) }}</h3>
                    <p class="stat-label">{{ __('Banners') }}</p>
                </div>
                <div class="stat-card-progress">
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 65%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tournaments Card -->
        <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 mb-4">
            <div class="stat-card-modern">
                <div class="stat-card-icon bg-success-soft">
                    <i class="fas fa-trophy"></i>
                </div>
                <div class="stat-card-info">
                    <h3 class="stat-value">{{ number_format($tournament_count) }}</h3>
                    <p class="stat-label">{{ __('Tournaments') }}</p>
                </div>
                <div class="stat-card-progress">
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 78%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Organizations Card -->
        <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 mb-4">
            <div class="stat-card-modern">
                <div class="stat-card-icon bg-info-soft">
                    <i class="fas fa-building"></i>
                </div>
                <div class="stat-card-info">
                    <h3 class="stat-value">{{ number_format($org_count) }}</h3>
                    <p class="stat-label">{{ __('Organizations') }}</p>
                </div>
                <div class="stat-card-progress">
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 60%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Withdraw Requests Card -->
        <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 mb-4">
            <div class="stat-card-modern">
                <div class="stat-card-icon bg-warning-soft">
                    <i class="fas fa-credit-card"></i>
                </div>
                <div class="stat-card-info">
                    <h3 class="stat-value">{{ number_format($withdraw_request_count) }}</h3>
                    <p class="stat-label">{{ __('Withdrawals') }}</p>
                </div>
                <div class="stat-card-progress">
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 45%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Games Card -->
        <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 mb-4">
            <div class="stat-card-modern">
                <div class="stat-card-icon bg-danger-soft">
                    <i class="fas fa-gamepad"></i>
                </div>
                <div class="stat-card-info">
                    <h3 class="stat-value">{{ number_format($game_count) }}</h3>
                    <p class="stat-label">{{ __('Games') }}</p>
                </div>
                <div class="stat-card-progress">
                    <div class="progress">
                        <div class="progress-bar bg-danger" style="width: 85%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Users Card -->
        <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 mb-4">
            <div class="stat-card-modern">
                <div class="stat-card-icon bg-purple-soft">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-card-info">
                    <h3 class="stat-value">{{ number_format($users_count ?? 0) }}</h3>
                    <p class="stat-label">{{ __('Users') }}</p>
                </div>
                <div class="stat-card-progress">
                    <div class="progress">
                        <div class="progress-bar bg-purple" style="width: 72%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

  

    <!-- Tables Section -->
    <div class="row">
        <!-- Withdraw Requests Table -->
        <div class="col-lg-6 mb-4">
            <div class="dashboard-card">
                <div class="dashboard-card-header">
                    <h5><i class="fas fa-money-bill-wave me-2"></i>{{ __('Recent Withdraw Requests') }}</h5>
                    <div class="dashboard-card-tools">
                        <a href="{{route('admin.withdrawrequests.index')}}" class="btn btn-sm btn-primary">
                            <i class="fas fa-list me-1"></i> {{ __('View All') }}
                        </a>
                    </div>
                </div>
                <div class="dashboard-card-body">
                    <div class="table-responsive">
                        <table class="table table-hover custom-table">
                            <thead>
                                <tr>
                                    <th>{{ __('User') }}</th>
                                    <th>{{ __('Amount') }}</th>
                                    <th>{{ __('Method') }}</th>
                                    <th>{{ __('Status') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($withdraw_requests as $withdrawrequest)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm me-2 bg-primary-soft text-primary">
                                                {{ substr($withdrawrequest->user->username, 0, 1) }}
                                            </div>
                                            <a href="{{route('admin.users.edit',$withdrawrequest->user_id)}}">
                                                {{ $withdrawrequest->user->username }}
                                            </a>
                                        </div>
                                    </td>
                                    <td>
                                        <strong>{{ number_format($withdrawrequest->amount, 2) }}</strong>
                                    </td>
                                    <td>
                                        <span class="method-badge">{{ $withdrawrequest->type }}</span>
                                    </td>
                                    <td>
                                        @php
                                        $withdrawstatus = [
                                        1 => 'Pending',
                                        2 => 'Approved',
                                        3 => 'Rejected',
                                        ];
                                        $status_color = [
                                        1 => 'warning',
                                        2 => 'success',
                                        3 => 'danger',
                                        ];
                                        $status_icon = [
                                        1 => 'fas fa-clock',
                                        2 => 'fas fa-check-circle',
                                        3 => 'fas fa-times-circle',
                                        ];
                                        @endphp
                                        <span class="status-badge status-{{ $status_color[$withdrawrequest->status] }}">
                                            <i class="{{ $status_icon[$withdrawrequest->status] }}"></i>
                                            {{ $withdrawstatus[$withdrawrequest->status] }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Deposits Table -->
        <div class="col-lg-6 mb-4">
            <div class="dashboard-card">
                <div class="dashboard-card-header">
                    <h5><i class="fas fa-piggy-bank me-2"></i>{{ __('Recent Deposits') }}</h5>
                    <div class="dashboard-card-tools">
                        <a href="{{route('admin.withdrawrequests.index')}}" class="btn btn-sm btn-primary">
                            <i class="fas fa-list me-1"></i> {{ __('View All') }}
                        </a>
                    </div>
                </div>
                <div class="dashboard-card-body">
                    <div class="table-responsive">
                        <table class="table table-hover custom-table">
                            <thead>
                                <tr>
                                    <th>{{ __('User') }}</th>
                                    <th>{{ __('Amount') }}</th>
                                    <th>{{ __('Method') }}</th>
                                    <th>{{ __('Status') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($deposits as $deposit)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm me-2 bg-success-soft text-success">
                                                {{ substr($deposit->user->username, 0, 1) }}
                                            </div>
                                            <a href="{{route('admin.users.edit',$deposit->user_id)}}">
                                                {{ $deposit->user->username }}
                                            </a>
                                        </div>
                                    </td>
                                    <td>
                                        <strong>{{ number_format($deposit->amount, 2) }}</strong>
                                    </td>
                                    <td>
                                        <span class="method-badge">
                                            {{ ($deposit->withdraw_method_id==1) ? 'Paypal' : 'Stripe' }}
                                        </span>
                                    </td>
                                    <td>
                                        @php
                                        $depositStatusArray = [
                                        0 => 'Pending',
                                        1 => 'Approved',
                                        2 => 'Rejected',
                                        ];
                                        $status_color = [
                                        0 => 'warning',
                                        1 => 'success',
                                        2 => 'danger',
                                        ];
                                        $status_icon = [
                                        0 => 'fas fa-clock',
                                        1 => 'fas fa-check-circle',
                                        2 => 'fas fa-times-circle',
                                        ];
                                        @endphp
                                        <span class="status-badge status-{{ $status_color[$deposit->deposit_status] }}">
                                            <i class="{{ $status_icon[$deposit->deposit_status] }}"></i>
                                            {{ $depositStatusArray[$deposit->deposit_status] }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- <input type="hidden" value="{{ route('admin.dashboard.data') }}" id="get-dashboard">
<input type="hidden" value="{{ route('admin.dashboard.plans-overview') }}" id="get-plans-overview">
<input type="hidden" value="{{ route('admin.dashboard.subscriptions') }}" id="yearly-subscriptions-url"> --}}
@endsection

@push('js')
<script>
 
</script>
@endpush

@push('css')
<style>
    /* Dashboard Styles */
    .dashboard-container {
        padding: 1.5rem;
    }

    .welcome-section {
        padding: 1rem 0;
    }

   

    /* Modern Stat Cards */
    .stat-card-modern {
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        padding: 1.25rem;
        position: relative;
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .stat-card-modern:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }

    .stat-card-icon {
        height: 48px;
        width: 48px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
    }

    .stat-card-icon i {
        font-size: 1.5rem;
    }

    .bg-primary-soft {
        background-color: rgba(78, 115, 223, 0.1);
        color: #4E73DF;
    }

    .bg-success-soft {
        background-color: rgba(28, 200, 138, 0.1);
        color: #1CC88A;
    }

    .bg-info-soft {
        background-color: rgba(54, 185, 204, 0.1);
        color: #36B9CC;
    }

    .bg-warning-soft {
        background-color: rgba(246, 194, 62, 0.1);
        color: #F6C23E;
    }

    .bg-danger-soft {
        background-color: rgba(231, 74, 59, 0.1);
        color: #E74A3B;
    }

    .bg-purple-soft {
        background-color: rgba(153, 102, 255, 0.1);
        color: #9966FF;
    }

    .stat-value {
        font-size: 1.75rem;
        font-weight: 700;
        margin-bottom: 0.25rem;
        color: #333;
    }

    .stat-label {
        color: #6c757d;
        font-size: 0.875rem;
        margin-bottom: 0.5rem;
    }

    .stat-card-progress {
        margin-top: auto;
    }

    .stat-card-progress .progress {
        height: 6px;
        border-radius: 3px;
        background-color: rgba(0, 0, 0, 0.05);
    }

    /* Dashboard Cards */
    .dashboard-card {
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        height: 100%;
    }

    .dashboard-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0 1.5rem;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }

    .dashboard-card-header h5 {
        margin-bottom: 0;
        font-weight: 600;
        color: #333;
    }

    .dashboard-card-body {
        padding: 1.5rem;
    }

    /* Tables */
    .custom-table {
        margin-bottom: 0;
    }

    .custom-table thead th {
        background-color: rgba(0, 0, 0, 0.02);
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        color: #6c757d;
        font-weight: 600;
        font-size: 0.875rem;
        padding: 0.75rem 1rem;
    }

    .custom-table td {
        vertical-align: middle;
        padding: 0.75rem 1rem;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }

    /* Status Badges */
    .status-badge {
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
        border-radius: 30px;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        font-weight: 500;
    }

    .status-success {
        background-color: rgba(28, 200, 138, 0.1);
        color: #1CC88A;
    }

    .status-warning {
        background-color: rgba(246, 194, 62, 0.1);
        color: #F6C23E;
    }

    .status-danger {
        background-color: rgba(231, 74, 59, 0.1);
        color: #E74A3B;
    }

    /* Method badge */
    .method-badge {
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        background-color: rgba(0, 0, 0, 0.05);
        color: #6c757d;
    }

    /* Avatar */
    .avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
    }

    /* Activity Timeline */
    .activity-timeline {
        position: relative;
        padding-left: 2rem;
    }

    .activity-timeline::before {
        content: '';
        position: absolute;
        top: 0;
        bottom: 0;
        left: 15px;
        width: 2px;
        background: rgba(0, 0, 0, 0.05);
    }

    .activity-item {
        position: relative;
        padding-bottom: 1.5rem;
    }

    .activity-icon {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        position: absolute;
        left: -2rem;
        color: white;
    }

    .activity-content {
        padding-left: 0.5rem;
    }

    .activity-title {
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .activity-text {
        color: #6c757d;
        margin-bottom: 0.25rem;
    }

    .activity-time {
        font-size: 0.75rem;
        color: #adb5bd;
    }
</style>
@endpush