@extends('layouts.userdashbaord')

@section('title', __('User Profile'))

@section('main_content')
<div class="container-fluid">
    <!-- Breadcrumb -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-none position-relative overflow-hidden mb-4">
                <div class="card-body px-4 py-3">
                    <div class="row align-items-center">
                        <div class="col-9">
                            <h4 class="card-title fw-semibold mb-1">Profile Settings</h4>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0 pb-0">
                                    <li class="breadcrumb-item">
                                        <a href="{{ route('dashboard.index') }}" class="text-muted">
                                            <i class="fas fa-home me-1"></i>Dashboard
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item text-primary active" aria-current="page">Profile Settings</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow-sm">
                <div class="card-header pb-2 d-flex justify-content-between align-items-center bg-gradient-primary text-white">
                    <h4 class="fs-20 mb-0"><i class="fas fa-user-cog me-2"></i> Profile Settings</h4>
                </div>
                <div class="card-body">
                    @if (session('swal_message'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i> {{ session('swal_message') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Navigation Tabs -->
                    <ul class="nav nav-tabs nav-fill mb-4" id="settingsTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="personal-tab" data-bs-toggle="tab" data-bs-target="#personal" type="button" role="tab" aria-controls="personal" aria-selected="true">
                                <i class="fas fa-user me-2"></i>Personal Details
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="payment-tab" data-bs-toggle="tab" data-bs-target="#payment" type="button" role="tab" aria-controls="payment" aria-selected="false">
                                <i class="fas fa-credit-card me-2"></i>Payment Settings
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="security-tab" data-bs-toggle="tab" data-bs-target="#security" type="button" role="tab" aria-controls="security" aria-selected="false">
                                <i class="fas fa-shield-alt me-2"></i>Security
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="settingsTabContent">
                        <!-- Personal Details Tab -->
                        <div class="tab-pane fade show active" id="personal" role="tabpanel" aria-labelledby="personal-tab">
                            <div class="row">
                                <div class="col-lg-8">
                                    <!-- Personal Details Section -->
                                    <div class="card mb-4">
                                        <div class="card-header">
                                            <h5 class="mb-0"><i class="fas fa-user me-2"></i> Personal Details</h5>
                                        </div>
                                <div class="card-body">
                                    <form id="updateprofile" class="row g-3">
                                        @csrf
                                        @php
                                            $user = Auth::user();
                                        @endphp
                                        
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">
                                                <i class="fas fa-user me-1"></i> First Name <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" class="form-control form-control-lg shadow-sm" name="first_name" value="{{ $user->first_name }}" placeholder="Enter First Name" required>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">
                                                <i class="fas fa-user me-1"></i> Last Name <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" class="form-control form-control-lg shadow-sm" name="last_name" value="{{ $user->last_name }}" placeholder="Enter Last Name" required>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">
                                                <i class="fas fa-phone me-1"></i> Phone Number
                                            </label>
                                            <input type="text" class="form-control form-control-lg shadow-sm" name="phone" value="{{ $user->phone }}" placeholder="Enter Phone Number">
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">
                                                <i class="fas fa-calendar me-1"></i> Birthday
                                            </label>
                                            <input type="date" class="form-control form-control-lg shadow-sm flatpickr" name="dob" value="{{ $user->dob }}">
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">
                                                <i class="fas fa-globe me-1"></i> Region <span class="text-danger">*</span>
                                            </label>
                                            <select name="region_id" class="form-control shadow-sm" required>
                                                <option value="">Select Your Region</option>
                                                @foreach ($regions as $region)
                                                    <option value="{{ $region->id }}" {{ (Auth::user()->region_id==$region->id)?'selected':'' }}>{{ $region->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">
                                                <i class="fas fa-user-tag me-1"></i> Username <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" class="form-control form-control-lg shadow-sm" name="username" value="{{ Auth::user()->username }}" placeholder="Username" required>
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label fw-bold">
                                                <i class="fas fa-user-shield me-1"></i> User Roles
                                            </label>
                                            @php
                                                $dropdownOptions = [
                                                    0 => 'None',
                                                    1 => 'Streamer',
                                                    2 => 'Caster (Commentator)',
                                                    3 => 'Tournament Organiser',
                                                    4 => 'Tournament Moderator',
                                                    5 => 'Content creator',
                                                    6 => 'Influencer',
                                                    7 => 'Brand/Company',
                                                    8 => "Gamer",
                                                    9 => "Coach"
                                                ];
                                                $numberArray = explode(",", $user->user_type);
                                            @endphp
                                            <select id="user_roles" class="form-select form-select-lg shadow-sm">
                                                @foreach ($dropdownOptions as $key => $item)
                                                    <option value="{{ $key}}" {{ (in_array($key, $numberArray))?'selected':'' }}>{{ $item }}</option>
                                                @endforeach
                                            </select>
                                            <input type="hidden" id="user_type" name="user_type" value="{{$user->user_type}}">
                                        </div>

                                        <input type="hidden" id="timezone_offset" name="timezone">

                                        <div class="col-12 mt-4">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-save me-1"></i> Save Changes
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <!-- Change Password Section -->
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-key me-2"></i> Change Password</h5>
                                </div>
                                <div class="card-body">
                                    <form id="changepassword" class="row g-3">
                                        @csrf
                                        <div class="col-12">
                                            <label class="form-label fw-bold">
                                                <i class="fas fa-lock me-1"></i> Current Password <span class="text-danger">*</span>
                                            </label>
                                            <input type="password" class="form-control form-control-lg shadow-sm" name="old_password" placeholder="Enter Current Password" required>
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label fw-bold">
                                                <i class="fas fa-lock me-1"></i> New Password <span class="text-danger">*</span>
                                            </label>
                                            <input type="password" class="form-control form-control-lg shadow-sm" name="password" placeholder="Enter New Password" required>
                                            <div class="form-text">
                                                <i class="fas fa-info-circle me-1"></i> Password must be at least 8 characters long
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label fw-bold">
                                                <i class="fas fa-lock me-1"></i> Confirm New Password <span class="text-danger">*</span>
                                            </label>
                                            <input type="password" class="form-control form-control-lg shadow-sm" name="c_password" placeholder="Confirm New Password" required>
                                        </div>

                                        <div class="col-12 mt-4">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-key me-1"></i> Change Password
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Profile Preview Section -->
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-eye me-2"></i> Profile Preview</h5>
                                </div>
                                <div class="card-body text-center">
                                    <div class="mb-4">
                                        <div class="position-relative d-inline-block">
                                            <img src="{{ getMedia($user->image) }}" alt="Profile Image" class="rounded-circle shadow-sm" style="width: 150px; height: 150px; object-fit: cover;" id="profile-preview">
                                            <input type="file" id="profile-image" name="image" accept="image/*" style="display: none;">
                                            <button type="button" class="btn btn-sm btn-primary position-absolute bottom-0 end-0 rounded-circle" style="width: 40px; height: 40px;" id="trigger-upload">
                                                <i class="fas fa-camera"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <h4 class="mb-1">{{ $user->first_name }} {{ $user->last_name }}</h4>
                                    <p class="text-muted mb-3">{{ $user->username }}</p>
                                    <div class="d-flex flex-wrap justify-content-center gap-2">
                                        @foreach ($numberArray as $role)
                                            @if (isset($dropdownOptions[$role]))
                                                <span class="badge bg-info">
                                                    <i class="fas fa-{{ $role == 1 ? 'video' : 'user' }} me-1"></i>
                                                    {{ $dropdownOptions[$role] }}
                                                </span>
                                            @endif
                                        @endforeach
                                    </div>
                                    <hr class="my-4">
                                    <div class="text-start">
                                        <p class="mb-2">
                                            <i class="fas fa-phone text-primary me-2"></i>
                                            <span class="text-muted">{{ $user->phone ?: 'Not set' }}</span>
                                        </p>
                                        <p class="mb-2">
                                            <i class="fas fa-calendar text-primary me-2"></i>
                                            <span class="text-muted">{{ $user->dob ? date('F j, Y', strtotime($user->dob)) : 'Not set' }}</span>
                                        </p>
                                        <p class="mb-2">
                                            <i class="fas fa-globe text-primary me-2"></i>
                                            <span class="text-muted">{{ $user->region ? $user->region->name : 'Not set' }}</span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Settings Tab -->
                <div class="tab-pane fade" id="payment" role="tabpanel" aria-labelledby="payment-tab">
                    <div class="row">
                        <!-- Payment Methods Section -->
                        <div class="col-lg-8">
                            <!-- Current Balance Card -->
                            <div class="card mb-4">
                                <div class="card-header bg-success text-white">
                                    <h5 class="mb-0"><i class="fas fa-wallet me-2"></i> Wallet Balance</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center">
                                        <div class="col-md-4">
                                            <div class="p-3">
                                                <h3 class="text-success mb-1">{{ getUserWallet(Auth::id()) }}</h3>
                                                <p class="text-muted mb-0">Current Balance</p>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="p-3 border-start">
                                                <h3 class="text-info mb-1">{{ \App\Models\Deposit::where('user_id', Auth::id())->where('deposit_status', 1)->sum('amount') }}</h3>
                                                <p class="text-muted mb-0">Total Deposits</p>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="p-3 border-start">
                                                <h3 class="text-warning mb-1">{{ \App\Models\Transaction::where('user_id', Auth::id())->where('flag', 'D')->where('description', 'like', '%withdraw%')->sum('amount') }}</h3>
                                                <p class="text-muted mb-0">Total Withdrawals</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Payment Methods Configuration -->
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-credit-card me-2"></i> Payment Methods</h5>
                                </div>
                                <div class="card-body">
                                    <form id="paymentMethodsForm">
                                        @csrf
                                        <!-- PayPal Configuration -->
                                        <div class="mb-4">
                                            <div class="d-flex align-items-center mb-3">
                                                <div class="avatar avatar-md bg-light-primary me-3 rounded">
                                                    <i class="fab fa-paypal fs-4 text-primary"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0 fw-medium">PayPal Account</h6>
                                                    <small class="text-muted">Configure your PayPal account for deposits and withdrawals</small>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold">PayPal Email</label>
                                                    <input type="email" class="form-control" name="paypal_email" placeholder="Enter your PayPal email" value="{{ Auth::user()->paypal_email ?? '' }}">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold">Status</label>
                                                    <div class="form-control-plaintext">
                                                        @if(Auth::user()->paypal_email)
                                                            <span class="badge bg-success"><i class="fas fa-check me-1"></i>Connected</span>
                                                        @else
                                                            <span class="badge bg-warning"><i class="fas fa-exclamation-triangle me-1"></i>Not Connected</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Stripe Configuration -->
                                        <div class="mb-4">
                                            <div class="d-flex align-items-center mb-3">
                                                <div class="avatar avatar-md bg-light-info me-3 rounded">
                                                    <i class="fab fa-stripe-s fs-4 text-info"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0 fw-medium">Stripe Account</h6>
                                                    <small class="text-muted">Configure your Stripe account for card payments</small>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold">Card Holder Name</label>
                                                    <input type="text" class="form-control" name="stripe_card_name" placeholder="Enter card holder name" value="{{ Auth::user()->stripe_card_name ?? '' }}">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold">Status</label>
                                                    <div class="form-control-plaintext">
                                                        @if(Auth::user()->stripe_card_name)
                                                            <span class="badge bg-success"><i class="fas fa-check me-1"></i>Connected</span>
                                                        @else
                                                            <span class="badge bg-warning"><i class="fas fa-exclamation-triangle me-1"></i>Not Connected</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-flex gap-2">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-save me-1"></i> Save Payment Methods
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <!-- Quick Actions -->
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-bolt me-2"></i> Quick Actions</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="d-grid">
                                                <button type="button" class="btn btn-success btn-lg" onclick="openDepositModal()">
                                                    <i class="fas fa-plus-circle me-2"></i>
                                                    <div>
                                                        <div class="fw-bold">Add Funds</div>
                                                        <small>Deposit money to your wallet</small>
                                                    </div>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="d-grid">
                                                <button type="button" class="btn btn-warning btn-lg" onclick="openWithdrawModal()">
                                                    <i class="fas fa-minus-circle me-2"></i>
                                                    <div>
                                                        <div class="fw-bold">Withdraw Funds</div>
                                                        <small>Transfer money from your wallet</small>
                                                    </div>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Payment History Sidebar -->
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-history me-2"></i> Recent Transactions</h5>
                                </div>
                                <div class="card-body">
                                    @php
                                        $recentTransactions = \App\Models\Transaction::where('user_id', Auth::id())
                                            ->orderBy('created_at', 'desc')
                                            ->limit(5)
                                            ->get();
                                    @endphp
                                    
                                    @if($recentTransactions->count() > 0)
                                        @foreach($recentTransactions as $transaction)
                                            <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                                                <div class="avatar avatar-sm bg-light-{{ $transaction->flag == 'C' ? 'success' : 'danger' }} me-3 rounded-circle">
                                                    <i class="fas fa-{{ $transaction->flag == 'C' ? 'plus' : 'minus' }} text-{{ $transaction->flag == 'C' ? 'success' : 'danger' }}"></i>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <h6 class="mb-0 small">{{ $transaction->description }}</h6>
                                                    <small class="text-muted">{{ $transaction->created_at->format('M d, Y') }}</small>
                                                </div>
                                                <div class="text-{{ $transaction->flag == 'C' ? 'success' : 'danger' }} fw-bold">
                                                    {{ $transaction->flag == 'C' ? '+' : '-' }}{{ $transaction->amount }}
                                                </div>
                                            </div>
                                        @endforeach
                                        <div class="text-center">
                                            <a href="{{ route('dashboard.wallet') }}" class="btn btn-outline-primary btn-sm">
                                                <i class="fas fa-eye me-1"></i> View All Transactions
                                            </a>
                                        </div>
                                    @else
                                        <div class="text-center py-4">
                                            <i class="fas fa-receipt text-muted fs-1 mb-3"></i>
                                            <p class="text-muted">No transactions yet</p>
                                            <small class="text-muted">Your transaction history will appear here</small>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Security Tab -->
                <div class="tab-pane fade" id="security" role="tabpanel" aria-labelledby="security-tab">
                    <div class="row">
                        <div class="col-lg-8">
                            <!-- Change Password Section -->
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-key me-2"></i> Change Password</h5>
                                </div>
                                <div class="card-body">
                                    <form id="changepassword" class="row g-3">
                                        @csrf
                                        <div class="col-12">
                                            <label class="form-label fw-bold">
                                                <i class="fas fa-lock me-1"></i> Current Password <span class="text-danger">*</span>
                                            </label>
                                            <input type="password" class="form-control form-control-lg shadow-sm" name="old_password" placeholder="Enter Current Password" required>
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label fw-bold">
                                                <i class="fas fa-lock me-1"></i> New Password <span class="text-danger">*</span>
                                            </label>
                                            <input type="password" class="form-control form-control-lg shadow-sm" name="password" placeholder="Enter New Password" required>
                                            <div class="form-text">
                                                <i class="fas fa-info-circle me-1"></i> Password must be at least 8 characters long
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label fw-bold">
                                                <i class="fas fa-lock me-1"></i> Confirm New Password <span class="text-danger">*</span>
                                            </label>
                                            <input type="password" class="form-control form-control-lg shadow-sm" name="c_password" placeholder="Confirm New Password" required>
                                        </div>

                                        <div class="col-12 mt-4">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-key me-1"></i> Change Password
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Deposit Modal -->
<div class="modal fade" id="depositModal" tabindex="-1" aria-labelledby="depositModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="depositModalLabel">
                    <i class="fas fa-plus-circle me-2"></i> Add Funds to Wallet
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="depositForm">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Deposit Amount <span class="text-danger">*</span></label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control" name="amount" id="depositAmount" placeholder="0.00" min="1" step="0.01" required>
                            </div>
                            <div class="form-text">Minimum deposit: $1.00</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Payment Method <span class="text-danger">*</span></label>
                            <select class="form-select form-select-lg" name="payment_method" id="paymentMethod" required>
                                <option value="">Select Payment Method</option>
                                <option value="stripe">Credit/Debit Card (Stripe)</option>
                                <option value="paypal">PayPal</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title">Transaction Summary</h6>
                                <div class="d-flex justify-content-between">
                                    <span>Deposit Amount:</span>
                                    <span id="summaryAmount">$0.00</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>Processing Fee:</span>
                                    <span id="summaryFee">$0.00</span>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between fw-bold">
                                    <span>Total:</span>
                                    <span id="summaryTotal">$0.00</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" onclick="processDeposit()">
                    <i class="fas fa-credit-card me-1"></i> Proceed to Payment
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Withdraw Modal -->
<div class="modal fade" id="withdrawModal" tabindex="-1" aria-labelledby="withdrawModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="withdrawModalLabel">
                    <i class="fas fa-minus-circle me-2"></i> Withdraw Funds
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Available Balance:</strong> {{ getUserWallet(Auth::id()) }}
                </div>
                
                <form id="withdrawForm">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Withdrawal Amount <span class="text-danger">*</span></label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control" name="amount" id="withdrawAmount" placeholder="0.00" min="1" step="0.01" required>
                            </div>
                            <div class="form-text">Minimum withdrawal: $10.00</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Withdrawal Method <span class="text-danger">*</span></label>
                            <select class="form-select form-select-lg" name="withdraw_method" id="withdrawMethod" required>
                                <option value="">Select Withdrawal Method</option>
                                <option value="paypal">PayPal</option>
                                <option value="bank_transfer">Bank Transfer</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- PayPal Details -->
                    <div id="paypalDetails" class="mt-3" style="display: none;">
                        <label class="form-label fw-bold">PayPal Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" name="paypal_email" placeholder="Enter your PayPal email" value="{{ Auth::user()->paypal_email ?? '' }}">
                    </div>
                    
                    <!-- Bank Transfer Details -->
                    <div id="bankDetails" class="mt-3" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Bank Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="bank_name" placeholder="Enter bank name">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Account Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="account_number" placeholder="Enter account number">
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Routing Number</label>
                                <input type="text" class="form-control" name="routing_number" placeholder="Enter routing number">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Account Holder Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="account_holder" placeholder="Enter account holder name">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title">Withdrawal Summary</h6>
                                <div class="d-flex justify-content-between">
                                    <span>Withdrawal Amount:</span>
                                    <span id="withdrawSummaryAmount">$0.00</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>Processing Fee:</span>
                                    <span id="withdrawSummaryFee">$0.00</span>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between fw-bold">
                                    <span>You'll Receive:</span>
                                    <span id="withdrawSummaryTotal">$0.00</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-warning" onclick="processWithdraw()">
                    <i class="fas fa-paper-plane me-1"></i> Submit Withdrawal Request
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Tab switching functionality
document.addEventListener('DOMContentLoaded', function() {
    // Handle tab switching
    const tabButtons = document.querySelectorAll('[data-bs-toggle="tab"]');
    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            const targetTab = this.getAttribute('data-bs-target');
            // Update URL hash without scrolling
            history.replaceState(null, null, targetTab);
        });
    });

    // Load tab from URL hash
    const hash = window.location.hash;
    if (hash) {
        const tabButton = document.querySelector(`[data-bs-target="${hash}"]`);
        if (tabButton) {
            const tab = new bootstrap.Tab(tabButton);
            tab.show();
        }
    }
});

// Profile image upload functionality
document.getElementById('trigger-upload').addEventListener('click', function() {
    document.getElementById('profile-image').click();
});

document.getElementById('profile-image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('profile-preview').src = e.target.result;
        };
        reader.readAsDataURL(file);
        
        // Upload the image
        const formData = new FormData();
        formData.append('image', file);
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
        
        fetch('{{ route("dashboard.setting") }}', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                toastr.success('Profile image updated successfully!');
            } else {
                toastr.error('Failed to update profile image');
            }
        })
        .catch(error => {
            toastr.error('An error occurred while uploading the image');
        });
    }
});

// Personal details form submission
document.getElementById('personalDetailsForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('{{ route("dashboard.setting") }}', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            toastr.success('Personal details updated successfully!');
        } else {
            toastr.error(data.message || 'Failed to update personal details');
        }
    })
    .catch(error => {
        toastr.error('An error occurred while updating personal details');
    });
});

// Payment methods form submission
document.getElementById('paymentMethodsForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('{{ route("dashboard.updatePaymentSettings") }}', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            toastr.success('Payment settings updated successfully!');
            // Refresh the page to show updated status
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        } else {
            toastr.error(data.message || 'Failed to update payment settings');
        }
    })
    .catch(error => {
        toastr.error('Error occurred while updating payment settings');
    });
});

// Change password form submission
document.getElementById('changepassword').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('{{ route("dashboard.changePassword") }}', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            toastr.success('Password changed successfully!');
            this.reset();
        } else {
            toastr.error(data.message || 'Failed to change password');
        }
    })
    .catch(error => {
        toastr.error('An error occurred while changing password');
    });
});

// Modal functions
function openDepositModal() {
    const modal = new bootstrap.Modal(document.getElementById('depositModal'));
    modal.show();
}

function openWithdrawModal() {
    const modal = new bootstrap.Modal(document.getElementById('withdrawModal'));
    modal.show();
}

// Deposit amount calculation
document.getElementById('depositAmount').addEventListener('input', function() {
    const amount = parseFloat(this.value) || 0;
    const fee = amount * 0.029; // 2.9% processing fee
    const total = amount + fee;
    
    document.getElementById('summaryAmount').textContent = '$' + amount.toFixed(2);
    document.getElementById('summaryFee').textContent = '$' + fee.toFixed(2);
    document.getElementById('summaryTotal').textContent = '$' + total.toFixed(2);
});

// Withdraw amount calculation
document.getElementById('withdrawAmount').addEventListener('input', function() {
    const amount = parseFloat(this.value) || 0;
    const fee = Math.max(amount * 0.02, 2); // 2% fee, minimum $2
    const total = amount - fee;
    
    document.getElementById('withdrawSummaryAmount').textContent = '$' + amount.toFixed(2);
    document.getElementById('withdrawSummaryFee').textContent = '$' + fee.toFixed(2);
    document.getElementById('withdrawSummaryTotal').textContent = '$' + Math.max(total, 0).toFixed(2);
});

// Withdraw method change handler
document.getElementById('withdrawMethod').addEventListener('change', function() {
    const paypalDetails = document.getElementById('paypalDetails');
    const bankDetails = document.getElementById('bankDetails');
    
    if (this.value === 'paypal') {
        paypalDetails.style.display = 'block';
        bankDetails.style.display = 'none';
    } else if (this.value === 'bank_transfer') {
        paypalDetails.style.display = 'none';
        bankDetails.style.display = 'block';
    } else {
        paypalDetails.style.display = 'none';
        bankDetails.style.display = 'none';
    }
});

// Process deposit
function processDeposit() {
    const form = document.getElementById('depositForm');
    const formData = new FormData(form);
    
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }
    
    fetch('{{ route("dashboard.depositFromProfile") }}', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (data.redirect_url) {
                // Redirect to Stripe checkout
                window.location.href = data.redirect_url;
            } else {
                toastr.success(data.message);
                const modal = bootstrap.Modal.getInstance(document.getElementById('depositModal'));
                modal.hide();
                form.reset();
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            }
        } else {
            toastr.error(data.message || 'Deposit failed');
        }
    })
    .catch(error => {
        toastr.error('Error occurred during deposit');
    });
}

// Process withdraw
function processWithdraw() {
    const form = document.getElementById('withdrawForm');
    const formData = new FormData(form);
    
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }
    
    fetch('{{ route("dashboard.withdrawFromProfile") }}', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            toastr.success(data.message);
            const modal = bootstrap.Modal.getInstance(document.getElementById('withdrawModal'));
            modal.hide();
            form.reset();
            // Refresh the page to show updated balance
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        } else {
            toastr.error(data.message || 'Withdrawal failed');
        }
    })
    .catch(error => {
        toastr.error('Error occurred during withdrawal');
    });
}
</script>
@endsection

@section('extraJs')
<script src="{{asset('assets/js/form-validation.js')}}"></script>
<script>
    document.getElementById('timezone_offset').value = Intl.DateTimeFormat().resolvedOptions().timeZone;

    $(document).ready(function() {
        // Profile Image Upload Handling
        $('#trigger-upload').on('click', function() {
            $('#profile-image').click();
        });

        $('#profile-image').on('change', function(e) {
            if (this.files && this.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#profile-preview').attr('src', e.target.result);
                }
                reader.readAsDataURL(this.files[0]);
            }
        });

        // Profile Update Form Validation
        $('#updateprofile').validate({
            rules: {
                first_name: {
                    required: true,
                    minlength: 2
                },
                phone:{
                    minlength:7,
                    maxlength:15
                },
                last_name: {
                    required: true,
                    minlength: 2
                },
                username: {
                    required: true,
                    minlength: 3
                },
                region_id: {
                    required: true
                }
            },
            messages: {
                first_name: {
                    required: "Please enter your first name",
                    minlength: "First name must be at least 2 characters"
                },
                last_name: {
                    required: "Please enter your last name",
                    minlength: "Last name must be at least 2 characters"
                },
                username: {
                    required: "Please enter a username",
                    minlength: "Username must be at least 3 characters"
                },
                region_id: {
                    required: "Please select your region"
                }
            },
            errorElement: 'div',
            errorClass: 'invalid-feedback',
            highlight: function(element) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function(element) {
                $(element).removeClass('is-invalid');
            },
            submitHandler: function(form) {
                var formData = new FormData(form);
                
                // Add profile image if selected
                var profileImage = $('#profile-image')[0].files[0];
                if (profileImage) {
                    formData.append('image', profileImage);
                }
                
                $.ajax({
                    type: 'POST',
                    url: "{{ route('webapi.updateprofile') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        Swal.fire({
                            title: 'Updating...',
                            text: 'Please wait while we update your profile',
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });
                    },
                    success: function(response) {
                        if(response.status == 200) {
                            Swal.fire({
                                icon: "success",
                                title: "Success!",
                                text: response.message,
                                showConfirmButton: false,
                                timer: 3000
                            });
                            setTimeout(function() {
                                window.location.reload();
                            }, 3000);
                        } else {
                            Swal.fire({
                                icon: "error",
                                title: "Error",
                                text: response.message || "Something went wrong!",
                            });
                        }
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: "An error occurred while updating your profile. Please try again.",
                        });
                    }
                });
            }
        });

        // Password Change Form Validation
        $('#changepassword').validate({
            rules: {
                old_password: {
                    required: true
                },
                password: {
                    required: true,
                    minlength: 8
                },
                c_password: {
                    required: true,
                    equalTo: "[name='password']"
                }
            },
            messages: {
                old_password: {
                    required: "Please enter your current password"
                },
                password: {
                    required: "Please enter a new password",
                    minlength: "Password must be at least 8 characters long"
                },
                c_password: {
                    required: "Please confirm your new password",
                    equalTo: "Passwords do not match"
                }
            },
            errorElement: 'div',
            errorClass: 'invalid-feedback',
            highlight: function(element) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function(element) {
                $(element).removeClass('is-invalid');
            },
            submitHandler: function(form) {
                var formData = $(form).serialize();

                $.ajax({
                    type: 'POST',
                    url: "{{ route('webapi.changepassword') }}",
                    data: formData,
                    beforeSend: function() {
                        Swal.fire({
                            title: 'Updating...',
                            text: 'Please wait while we update your password',
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });
                    },
                    success: function(response) {
                        if (response.status == 200) {
                            Swal.fire({
                                icon: "success",
                                title: "Success!",
                                text: response.message,
                                showConfirmButton: false,
                                timer: 3000
                            });
                            setTimeout(function() {
                                window.location.reload();
                            }, 3000);
                        } else if (response.status == 400) {
                            Swal.fire({
                                icon: "error",
                                title: "Error",
                                text: response.message,
                            });
                        } else {
                            Swal.fire({
                                icon: "error",
                                title: "Error",
                                text: Object.values(response.validation_error).join("\n"),
                            });
                        }
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: "An error occurred while changing your password. Please try again.",
                        });
                    }
                });
            }
        });

        // User Roles Select2
        $('#user_roles').select2({
            theme: 'bootstrap-5',
            placeholder: 'Select user roles',
            allowClear: true,
            multiple: true
        }).on('change', function() {
            var selectedValues = $(this).val();
            $('#user_type').val(selectedValues ? selectedValues.join(',') : '');
        });
    });
</script>
@endsection
