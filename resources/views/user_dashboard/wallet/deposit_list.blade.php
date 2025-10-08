@extends('layouts.userdashbaord')

@section('title', __('Deposit History'))

@section('main_content')
<!-- Main Container -->
<div class="container-fluid">
    <!-- Breadcrumb -->
    <div class="row">
        <div class="col-12">
            <div class="card bg-light-info shadow-none position-relative overflow-hidden mb-4">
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
                                    <li class="breadcrumb-item">
                                        <a href="{{ route('dashboard.wallet') }}" class="text-muted">
                                            <i class="fas fa-wallet me-1"></i>My Wallet
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item text-primary active" aria-current="page">Deposit History</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="col-3">
                            <div class="text-end">
                                <a href="{{ route('dashboard.deposit') }}" class="btn btn-outline-primary rounded-pill">
                                    <i class="fas fa-plus me-1"></i> New Deposit
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Main Content -->
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center bg-light-success">
                    <h5 class="mb-0"><i class="fas fa-history me-2 text-success"></i>Deposit History</h5>
                    <div class="d-flex gap-2">
                        <div class="position-relative">
                            <input type="text" id="searchDeposits" class="form-control form-control-sm rounded-pill" 
                                placeholder="Search deposits...">
                            <i class="fas fa-search position-absolute top-50 end-0 translate-middle-y me-2 text-muted"></i>
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-success rounded-pill dropdown-toggle" type="button" id="filterBtn" 
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-filter me-1"></i> Filter
                            </button>
                            <ul class="dropdown-menu shadow-sm" aria-labelledby="filterBtn">
                                <li><a class="dropdown-item filter-status text-dark" href="#" data-status="all">All Deposits</a></li>
                                <li><a class="dropdown-item filter-status text-dark" href="#" data-status="1">Pending</a></li>
                                <li><a class="dropdown-item filter-status text-dark" href="#" data-status="2">Approved</a></li>
                                <li><a class="dropdown-item filter-status text-dark" href="#" data-status="3">Rejected</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if(!empty($deposit_requests) && count($deposit_requests) > 0)
                        @php
                            $depositStatusArr = [
                                0 => 'Pending',
                                1 => 'Approved',
                                2 => 'Rejected'
                            ];
                            $colorStatus = [
                                0 => 'warning',
                                1 => 'success',
                                2 => 'danger'
                            ];
                        @endphp
                        <div class="table-responsive deposit-list">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Method</th>
                                        <th>Date & Time</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Details</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($deposit_requests as $deposit)
                                        <tr class="deposit-item" data-status="{{ $deposit->status }}">
                                            <td>
                                                <span class="fw-medium">#{{ $deposit->id }}</span>
                                            </td>
                                            <td>
                                                @if($deposit->payment_method == 'stripe')
                                                    <span class="badge bg-info-transparent text-info">
                                                        <i class="fab fa-stripe-s me-1"></i> Stripe
                                                    </span>
                                                @elseif($deposit->payment_method == 'paypal')
                                                    <span class="badge bg-primary-transparent text-primary">
                                                        <i class="fab fa-paypal me-1"></i> PayPal
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary-transparent text-secondary">
                                                        <i class="fas fa-credit-card me-1"></i> {{ ucfirst($deposit->payment_method) }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex flex-column">
                                                    <span class="fw-medium">{{ $deposit->created_at->format('M d, Y') }}</span>
                                                    <small class="text-muted">{{ $deposit->created_at->format('h:i A') }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="text-success fw-medium">
                                                    +{{ number_format($deposit->amount, 2) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $colorStatus[$deposit->deposit_status]??'secondary' }}">
                                                    {{ $depositStatusArr[$deposit->deposit_status]??'Pending' }}
                                                </span>
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-primary rounded-pill view-details" data-id="{{ $deposit->id }}">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center p-4 no-deposits">
                            <div class="avatar avatar-lg mx-auto mb-3 bg-light-secondary rounded-circle">
                                <i class="fas fa-file-invoice-dollar text-secondary fs-3"></i>
                            </div>
                            <h5>No Deposit History Found</h5>
                            <p class="text-muted mb-3">You haven't made any deposits yet.</p>
                            <a href="{{ route('dashboard.deposit') }}" class="btn btn-success rounded-pill">
                                <i class="fas fa-plus me-1"></i> Make a Deposit
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header p-3 bg-success bg-gradient text-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Deposit Information</h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h6 class="fw-semibold"><i class="fas fa-credit-card text-muted me-2"></i>Payment Methods</h6>
                        <p class="text-muted">We accept the following payment methods:</p>
                        <div class="d-flex gap-2 mb-2">
                            <span class="badge bg-light-info p-2"><i class="fab fa-stripe fa-lg text-info"></i></span>
                            <span class="badge bg-light-primary p-2"><i class="fab fa-paypal fa-lg text-primary"></i></span>
                            <span class="badge bg-light-warning p-2"><i class="fas fa-university fa-lg text-warning"></i></span>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <h6 class="fw-semibold"><i class="fas fa-dollar-sign text-muted me-2"></i>Minimum Deposit</h6>
                        <p class="text-muted">The minimum deposit amount is 5 coins (equivalent to $5).</p>
                    </div>
                    
                    <div class="mb-4">
                        <h6 class="fw-semibold"><i class="fas fa-history text-muted me-2"></i>Processing Time</h6>
                        <p class="text-muted">Most deposits are processed instantly, but some methods may take up to 24 hours to reflect in your account.</p>
                    </div>
                    
                    <div class="alert alert-light-success d-flex align-items-center" role="alert">
                        <i class="fas fa-lightbulb text-success me-2 fs-5"></i>
                        <div>Depositing more coins at once can save on processing fees and gives you better rates!</div>
                    </div>
                    
                    <div class="d-grid gap-2 mt-4">
                        <a href="{{ route('dashboard.deposit') }}" class="btn btn-success rounded-pill">
                            <i class="fas fa-plus-circle me-1"></i> Add Balance
                        </a>
                        <a href="{{ route('dashboard.wallet') }}" class="btn btn-outline-secondary rounded-pill">
                            <i class="fas fa-wallet me-1"></i> Back to Wallet
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Deposit Details Modal -->
<div class="modal fade" id="depositDetailsModal" tabindex="-1" aria-labelledby="depositDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light-success">
                <h5 class="modal-title" id="depositDetailsModalLabel"><i class="fas fa-file-alt text-success me-2"></i>Deposit Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div id="depositDetails">
                    <div class="text-center p-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Loading deposit details...</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('extraJs')
<script>
    $(document).ready(function () {
        // Search functionality
        $("#searchDeposits").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $(".deposit-item").filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
            
            // Show no results message if all items are filtered out
            if ($(".deposit-item:visible").length === 0) {
                if ($(".no-results").length === 0) {
                    $(".deposit-list").after('<div class="text-center p-4 no-results"><div class="avatar avatar-md mx-auto mb-3 bg-light-secondary rounded-circle"><i class="fas fa-search text-secondary fs-4"></i></div><h5>No Deposits Found</h5><p class="text-muted">Try adjusting your search criteria</p></div>');
                }
                $(".no-results").show();
            } else {
                $(".no-results").hide();
            }
        });
        
        // Filter functionality
        $(".filter-status").click(function(e) {
            e.preventDefault();
            var status = $(this).data("status");
            
            if (status === "all") {
                $(".deposit-item").show();
            } else {
                $(".deposit-item").hide();
                $(".deposit-item[data-status='" + status + "']").show();
            }
            
            // Show no results message if all items are filtered out
            if ($(".deposit-item:visible").length === 0) {
                if ($(".no-results").length === 0) {
                    $(".deposit-list").after('<div class="text-center p-4 no-results"><div class="avatar avatar-md mx-auto mb-3 bg-light-secondary rounded-circle"><i class="fas fa-filter text-secondary fs-4"></i></div><h5>No Deposits Found</h5><p class="text-muted">Try adjusting your filter criteria</p></div>');
                }
                $(".no-results").show();
            } else {
                $(".no-results").hide();
            }
            
            // Update button text
            $("#filterBtn").html('<i class="fas fa-filter me-1"></i> ' + $(this).text());
        });
        
        // View deposit details
        $('.view-details').click(function() {
            const depositId = $(this).data('id');
            $('#depositDetailsModal').modal('show');
            
            // Simulated details - in a real app, you would fetch this from the server
            setTimeout(function() {
                $('#depositDetails').html(`
                    <div class="mb-4">
                        <h6 class="fw-semibold mb-3">Deposit Information</h6>
                        <div class="table-responsive">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Deposit ID:</th>
                                    <td>#${depositId}</td>
                                </tr>
                                <tr>
                                    <th>Amount:</th>
                                    <td>$100.00</td>
                                </tr>
                                <tr>
                                    <th>Status:</th>
                                    <td><span class="badge bg-success">Approved</span></td>
                                </tr>
                                <tr>
                                    <th>Date:</th>
                                    <td>Jun 12, 2023, 2:15 PM</td>
                                </tr>
                                <tr>
                                    <th>Method:</th>
                                    <td>Stripe</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="mb-4">
                        <h6 class="fw-semibold mb-3">Payment Details</h6>
                        <div class="table-responsive">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Transaction ID:</th>
                                    <td>txn_1AbCdEfGhIjKlM</td>
                                </tr>
                                <tr>
                                    <th>Payment Method:</th>
                                    <td>Credit Card (Visa ending in 4242)</td>
                                </tr>
                                <tr>
                                    <th>Fees:</th>
                                    <td>$2.50</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="alert alert-success d-flex" role="alert">
                        <i class="fas fa-check-circle mt-1 me-2"></i>
                        <div>
                            <strong>Success!</strong> This deposit has been approved and the amount has been added to your wallet balance.
                        </div>
                    </div>
                `);
            }, 1000);
        });
    });
</script>
@endsection