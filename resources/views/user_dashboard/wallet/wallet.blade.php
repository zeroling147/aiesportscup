@extends('layouts.userdashbaord')

@section('title', __($page_title))

@section('main_content')
<!-- Main Container -->
<div class="container-fluid">
    <!-- Breadcrumb -->
    <div class="row">
        <div class="col-12">
            <div class="card bg-light-info shadow-none position-relative overflow-visible mb-4">
                <div class="card-body px-4 py-3">
                    <div class="row align-items-center">
                        <div class="col-9">
                            <h4 class="card-title fw-semibold mb-1">Wallet Management</h4>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0 pb-0">
                                    <li class="breadcrumb-item">
                                        <a href="{{ route('dashboard.index') }}" class="text-muted">
                                            <i class="fas fa-home me-1"></i>Dashboard
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item text-primary active" aria-current="page">My Wallet</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="col-3">
                            <div class="text-end">
                                <div class="dropdown">
                                    {{-- <button class="btn btn-outline-primary dropdown-toggle rounded-pill" type="button" id="walletActions" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-money-bill me-1"></i> Actions
                                    </button> --}}
                                    <ul class="dropdown-menu z-3" style="z-index: 1000;" aria-labelledby="walletActions">
                                        <li><a class="dropdown-item text-dark" href="{{ route('dashboard.deposit') }}"><i class="fas fa-arrow-down me-2 text-success"></i> Deposit Funds</a></li>
                                        <li><a class="dropdown-item text-dark" href="{{ route('dashboard.withdraw') }}"><i class="fas fa-arrow-up me-2 text-danger"></i> Withdraw Funds</a></li>
                                        <li><a class="dropdown-item text-dark" href="{{ route('dashboard.transferAmount') }}"><i class="fas fa-exchange-alt me-2 text-info"></i> Transfer Coins</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item text-dark" href="{{ route('dashboard.depositlist') }}"><i class="fas fa-history me-2 text-primary"></i> Deposit History</a></li>
                                        <li><a class="dropdown-item text-dark" href="{{ route('dashboard.withdraw_list') }}"><i class="fas fa-history me-2 text-primary"></i> Withdrawal History</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Balance Summary -->
        <div class="col-md-4">
            <div class="card overflow-hidden shadow-sm bg-gradient-primary-to-secondary text-white mb-4">
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-7">
                            <h5 class="fw-semibold mb-0">Current Balance</h5>
                            <h3 class="display-6 fw-bold mt-3">{{ number_format($current_balance, 1) }}</h3>
                            <p class="mb-0">Coins Available</p>
                            <div class="mt-3">
                                <a href="{{ route('dashboard.deposit') }}" class="btn btn-light rounded-pill shadow-sm">
                                    <i class="fas fa-plus me-1"></i> Add Coins
                                </a>
                            </div>
                        </div>
                        <div class="col-5 d-flex align-items-center justify-content-end">
                            <div class="avatar avatar-xl bg-white rounded-circle p-2">
                                <i class="fas fa-credit-card text-primary display-6"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="card shadow-sm bg-light-success mb-4">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center">
                                <div class="avatar avatar-md bg-success rounded-circle me-3">
                                    <i class="fas fa-arrow-down text-white"></i>
                                </div>
                                <div>
                                    <p class="text-muted mb-0 fs-12">Deposits</p>
                                    <h5 class="fw-semibold mb-0">{{ number_format($total_deposits, 2) }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card shadow-sm bg-light-danger mb-4">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center">
                                <div class="avatar avatar-md bg-danger rounded-circle me-3">
                                    <i class="fas fa-arrow-up text-white"></i>
                                </div>
                                <div>
                                    <p class="text-muted mb-0 fs-12">Withdrawals</p>
                                    <h5 class="fw-semibold mb-0">{{ number_format($total_withdrawals, 2) }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light-info pb-3">
                    <h5 class="mb-0"><i class="fas fa-bolt me-2 text-info"></i>Quick Actions</h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <a href="{{ route('dashboard.deposit') }}" class="list-group-item list-group-item-action border-0 d-flex align-items-center p-3">
                            <div class="flex-shrink-0 me-3">
                                <div class="avatar avatar-sm bg-light-success rounded-circle">
                                    <i class="fas fa-arrow-down text-success"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1">Deposit Funds</h6>
                                <p class="text-muted small mb-0">Add coins to your wallet</p>
                            </div>
                            <div class="flex-shrink-0">
                                <i class="fas fa-chevron-right text-muted"></i>
                            </div>
                        </a>
                        <a href="{{ route('dashboard.withdraw') }}" class="list-group-item list-group-item-action border-0 d-flex align-items-center p-3">
                            <div class="flex-shrink-0 me-3">
                                <div class="avatar avatar-sm bg-light-danger rounded-circle">
                                    <i class="fas fa-arrow-up text-danger"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1">Withdraw Funds</h6>
                                <p class="text-muted small mb-0">Cash out your coins</p>
                            </div>
                            <div class="flex-shrink-0">
                                <i class="fas fa-chevron-right text-muted"></i>
                            </div>
                        </a>
                        <a href="{{ route('dashboard.transferAmount') }}" class="list-group-item list-group-item-action border-0 d-flex align-items-center p-3">
                            <div class="flex-shrink-0 me-3">
                                <div class="avatar avatar-sm bg-light-info rounded-circle">
                                    <i class="fas fa-exchange-alt text-info"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1">Transfer Coins</h6>
                                <p class="text-muted small mb-0">Send coins to other users</p>
                            </div>
                            <div class="flex-shrink-0">
                                <i class="fas fa-chevron-right text-muted"></i>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Transaction History -->
        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header d-flex justify-content-between align-items-center bg-light-primary">
                    <h5 class="mb-0"><i class="fas fa-history me-2 text-primary"></i>Recent Transactions</h5>
                    {{-- <div>
                        <button class="btn btn-sm btn-outline-primary rounded-pill" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-filter me-1"></i> Filter
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#" data-filter="all">All Transactions</a></li>
                            <li><a class="dropdown-item" href="#" data-filter="deposit">Deposits Only</a></li>
                            <li><a class="dropdown-item" href="#" data-filter="withdraw">Withdrawals Only</a></li>
                            <li><a class="dropdown-item" href="#" data-filter="transfer">Transfers Only</a></li>
                        </ul>
                    </div> --}}
                </div>
                <div class="card-body p-0">
                    @if(count($transactions) > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th scope="col">Date</th>
                                    <th scope="col">Type</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">Amount</th>
                                    <th scope="col">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transactions as $transaction)
                                <tr class="transaction-row" data-type="{{ $transaction->type }}">
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="fw-medium">{{ \Carbon\Carbon::parse($transaction->created_at)->format('M d, Y') }}</span>
                                            <small class="text-muted">{{ \Carbon\Carbon::parse($transaction->created_at)->format('h:i A') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @if($transaction->type == 'deposit')
                                            <span class="badge bg-success-transparent text-success">
                                                <i class="fas fa-arrow-down me-1"></i> Deposit
                                            </span>
                                        @elseif($transaction->type == 'withdraw')
                                            <span class="badge bg-danger-transparent text-danger">
                                                <i class="fas fa-arrow-up me-1"></i> Withdrawal
                                            </span>
                                        @elseif($transaction->type == 'transfer_sent')
                                            <span class="badge bg-info-transparent text-info">
                                                <i class="fas fa-paper-plane me-1"></i> Sent
                                            </span>
                                        @elseif($transaction->type == 'transfer_received')
                                            <span class="badge bg-primary-transparent text-primary">
                                                <i class="fas fa-download me-1"></i> Received
                                            </span>
                                        @else
                                            <span class="badge bg-secondary-transparent text-secondary">
                                                <i class="fas fa-exchange-alt me-1"></i> {{ ucfirst($transaction->type) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="fw-medium">{{ $transaction->description }}</span>
                                            @if($transaction->reference)
                                                <small class="text-muted">Ref: {{ $transaction->reference }}</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @if(in_array($transaction->type, ['deposit', 'transfer_received']))
                                            <span class="text-success fw-medium">
                                                +{{ number_format($transaction->amount, 2) }}
                                            </span>
                                        @else
                                            <span class="text-danger fw-medium">
                                                -{{ number_format($transaction->amount, 2) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($transaction->status == 'completed')
                                            <span class="badge bg-success">Completed</span>
                                        @elseif($transaction->status == 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($transaction->status == 'failed')
                                            <span class="badge bg-danger">Failed</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($transaction->status) }}</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    @if($transactions->hasPages())
                    <div class="card-footer bg-light p-3">
                        <div class="d-flex justify-content-center">
                            {{$transactions->links('pagination::bootstrap-5')}}
                        </div>
                    </div>
                    @endif
                    
                    @else
                    <div class="text-center p-4">
                        <div class="avatar avatar-lg mx-auto mb-3 bg-light-secondary rounded-circle">
                            <i class="fas fa-receipt text-secondary fs-3"></i>
                        </div>
                        <h5>No Transactions Found</h5>
                        <p class="text-muted mb-3">You don't have any transactions in your wallet yet.</p>
                        <a href="{{ route('dashboard.deposit') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i> Add Funds
                        </a>
                    </div>
                    @endif
                </div>
            </div>
            
            <div class="card shadow-sm">
                <div class="card-header pb-2 bg-light-warning">
                    <h5 class="mb-0"><i class="fas fa-question-circle me-2 text-warning"></i>Wallet Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <h6 class="fw-semibold"><i class="fas fa-coins me-2 text-warning"></i>About Coins</h6>
                                <p class="text-muted small mb-0">
                                    Coins are the in-game currency used in Bractix. 1 coin is equivalent to 1 USD. 
                                    You can use coins to enter tournaments, buy memberships, and more.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-4">
                                <h6 class="fw-semibold"><i class="fas fa-shield-alt me-2 text-warning"></i>Security</h6>
                                <p class="text-muted small mb-0">
                                    All transactions in your wallet are secure and encrypted. For any issues related to transactions, 
                                    please contact our support team.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="alert alert-warning d-flex" role="alert">
                                <i class="fas fa-info-circle mt-1 me-2"></i>
                                <div>
                                    <strong>Important:</strong> Withdrawal requests are processed within 1-3 business days. 
                                    A processing fee may apply depending on the withdrawal method.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('extraJs')
<script>
$(document).ready(function() {
    // Transaction filtering
    $('[data-filter]').on('click', function(e) {
        e.preventDefault();
        const filter = $(this).data('filter');
        
        if (filter === 'all') {
            $('.transaction-row').show();
        } else {
            $('.transaction-row').hide();
            $(`.transaction-row[data-type="${filter}"]`).show();
        }
    });
});
</script>
@endsection
