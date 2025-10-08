@extends('layouts.userdashbaord')

@section('title', __('Withdrawal History'))

@section('main_content')
<!-- Main Container -->
<div class="container-fluid">
    <!-- Breadcrumb -->
    <div class="row">
        <div class="col-12">
            <div class="card bg-light-info shadow-none position-relative mb-4">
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
                                            <i class="fas fa-credit-card me-1"></i>My Wallet
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item text-primary active" aria-current="page">Withdrawal History</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="col-3">
                            <div class="text-end">
                                <a href="{{ route('dashboard.withdraw') }}" class="btn btn-outline-primary rounded-pill">
                                    <i class="fas fa-plus me-1"></i> New Withdrawal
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
                <div class="card-header d-flex justify-content-between align-items-center bg-light-danger">
                    <h5 class="mb-0"><i class="fas fa-history me-2 text-danger"></i>Withdrawal History</h5>
                    <div class="d-flex gap-2">
                        <div class="position-relative">
                            <input type="text" id="searchWithdrawals" class="form-control form-control-sm rounded-pill" 
                                placeholder="Search withdrawals...">
                            <i class="fas fa-search position-absolute top-50 end-0 translate-middle-y me-2 text-muted"></i>
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-danger rounded-pill dropdown-toggle" type="button" id="filterBtn" 
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-filter me-1"></i> Filter
                            </button>
                            <ul class="dropdown-menu shadow-sm" aria-labelledby="filterBtn">
                                <li><a class="dropdown-item filter-status text-dark" href="#" data-status="all">All Withdrawals</a></li>
                                <li><a class="dropdown-item filter-status text-dark" href="#" data-status="1">Pending</a></li>
                                <li><a class="dropdown-item filter-status text-dark" href="#" data-status="2">Approved</a></li>
                                <li><a class="dropdown-item filter-status text-dark" href="#" data-status="3">Rejected</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if(!empty($withdraw_requests) && count($withdraw_requests) > 0)
                        @php
                            $withdrawstatusArr = [
                                1 => 'Pending',
                                2 => 'Approved',
                                3 => 'Rejected'
                            ];
                            $colorStatus = [
                                1 => 'warning',
                                2 => 'success',
                                3 => 'danger'
                            ];
                        @endphp
                        <div class="table-responsive withdrawal-list">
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
                                    @foreach ($withdraw_requests as $withdraw)
                                        <tr class="withdrawal-item" data-status="{{ $withdraw->status }}">
                                            <td>
                                                <span class="fw-medium">#{{ $withdraw->id }}</span>
                                            </td>
                                            <td>
                                                @if($withdraw->type == 'bank_transfer')
                                                    <span class="badge bg-primary-transparent text-primary">
                                                        <i class="fas fa-university me-1"></i> Bank Transfer
                                                    </span>
                                                @elseif($withdraw->type == 'paypal')
                                                    <span class="badge bg-info-transparent text-info">
                                                        <i class="fab fa-paypal me-1"></i> PayPal
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary-transparent text-secondary">
                                                        <i class="fas fa-credit-card me-1"></i> {{ ucfirst($withdraw->type) }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex flex-column">
                                                    <span class="fw-medium">{{ $withdraw->created_at->format('M d, Y') }}</span>
                                                    <small class="text-muted">{{ $withdraw->created_at->format('h:i A') }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="text-danger fw-medium">
                                                    -{{ number_format($withdraw->amount, 2) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $colorStatus[$withdraw->status] }}">
                                                    {{ $withdrawstatusArr[$withdraw->status] }}
                                                </span>
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-primary rounded-pill view-details" data-id="{{ $withdraw->id }}">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center p-4 no-withdrawals">
                            <div class="avatar avatar-lg mx-auto mb-3 bg-light-secondary rounded-circle">
                                <i class="fas fa-file-invoice-dollar text-secondary fs-3"></i>
                            </div>
                            <h5>No Withdrawal History Found</h5>
                            <p class="text-muted mb-3">You haven't made any withdrawal requests yet.</p>
                            <a href="{{ route('dashboard.withdraw') }}" class="btn btn-danger rounded-pill">
                                <i class="fas fa-plus me-1"></i> Request Withdrawal
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header p-3 bg-danger bg-gradient text-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Withdrawal Guidelines</h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h6 class="fw-semibold"><i class="fas fa-clock text-muted me-2"></i>Processing Time</h6>
                        <p class="text-muted">Withdrawal requests are typically processed within 1-3 business days, depending on the payment method.</p>
                    </div>
                    
                    <div class="mb-4">
                        <h6 class="fw-semibold"><i class="fas fa-dollar-sign text-muted me-2"></i>Minimum Withdrawal</h6>
                        <p class="text-muted">The minimum withdrawal amount is 10 coins (equivalent to $10).</p>
                    </div>
                    
                    <div class="mb-4">
                        <h6 class="fw-semibold"><i class="fas fa-percentage text-muted me-2"></i>Fees</h6>
                        <p class="text-muted">Different withdrawal methods may have different processing fees:</p>
                        <ul class="text-muted">
                            <li>Bank Transfer: 1-3% (minimum $2)</li>
                            <li>PayPal: 2.9% + $0.30</li>
                            <li>Other methods: varies</li>
                        </ul>
                    </div>
                    
                    <div class="alert alert-light-warning d-flex align-items-center" role="alert">
                        <i class="fas fa-exclamation-triangle text-warning me-2 fs-5"></i>
                        <div>If you have any issues with your withdrawal, please contact our support team for assistance.</div>
                    </div>
                    
                    <div class="d-grid gap-2 mt-4">
                        <a href="{{ route('dashboard.withdraw') }}" class="btn btn-danger rounded-pill">
                            <i class="fas fa-plus-circle me-1"></i> New Withdrawal Request
                        </a>
                        <a href="{{ route('dashboard.wallet') }}" class="btn btn-outline-secondary rounded-pill">
                            <i class="fas fa-credit-card me-1"></i> Back to Wallet
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Withdrawal Details Modal -->
<div class="modal fade" id="withdrawalDetailsModal" tabindex="-1" aria-labelledby="withdrawalDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light-danger">
                <h5 class="modal-title" id="withdrawalDetailsModalLabel"><i class="fas fa-file-alt text-danger me-2"></i>Withdrawal Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div id="withdrawalDetails">
                    <div class="text-center p-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Loading withdrawal details...</p>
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
        $("#searchWithdrawals").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $(".withdrawal-item").filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
            
            // Show no results message if all items are filtered out
            if ($(".withdrawal-item:visible").length === 0) {
                if ($(".no-results").length === 0) {
                    $(".withdrawal-list").after('<div class="text-center p-4 no-results"><div class="avatar avatar-md mx-auto mb-3 bg-light-secondary rounded-circle"><i class="fas fa-search text-secondary fs-4"></i></div><h5>No Withdrawals Found</h5><p class="text-muted">Try adjusting your search criteria</p></div>');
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
                $(".withdrawal-item").show();
            } else {
                $(".withdrawal-item").hide();
                $(".withdrawal-item[data-status='" + status + "']").show();
            }
            
            // Show no results message if all items are filtered out
            if ($(".withdrawal-item:visible").length === 0) {
                if ($(".no-results").length === 0) {
                    $(".withdrawal-list").after('<div class="text-center p-4 no-results"><div class="avatar avatar-md mx-auto mb-3 bg-light-secondary rounded-circle"><i class="fas fa-filter text-secondary fs-4"></i></div><h5>No Withdrawals Found</h5><p class="text-muted">Try adjusting your filter criteria</p></div>');
                }
                $(".no-results").show();
            } else {
                $(".no-results").hide();
            }
            
            // Update button text
            $("#filterBtn").html('<i class="fas fa-filter me-1"></i> ' + $(this).text());
        });
        
        // View withdrawal details
        $('.view-details').click(function() {
            const withdrawalId = $(this).data('id');
            $('#withdrawalDetailsModal').modal('show');
            
            // Simulated details - in a real app, you would fetch this from the server
            setTimeout(function() {
                $('#withdrawalDetails').html(`
                    <div class="mb-4">
                        <h6 class="fw-semibold mb-3">Withdrawal Information</h6>
                        <div class="table-responsive">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Withdrawal ID:</th>
                                    <td>#${withdrawalId}</td>
                                </tr>
                                <tr>
                                    <th>Amount:</th>
                                    <td>$150.00</td>
                                </tr>
                                <tr>
                                    <th>Status:</th>
                                    <td><span class="badge bg-warning">Pending</span></td>
                                </tr>
                                <tr>
                                    <th>Date Requested:</th>
                                    <td>Jun 15, 2023, 10:30 AM</td>
                                </tr>
                                <tr>
                                    <th>Method:</th>
                                    <td>Bank Transfer</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="mb-4">
                        <h6 class="fw-semibold mb-3">Payment Details</h6>
                        <div class="table-responsive">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Bank Name:</th>
                                    <td>Bank of America</td>
                                </tr>
                                <tr>
                                    <th>Account Name:</th>
                                    <td>John Doe</td>
                                </tr>
                                <tr>
                                    <th>Account Number:</th>
                                    <td>XXXX-XXXX-1234</td>
                                </tr>
                                <tr>
                                    <th>Swift Code:</th>
                                    <td>BOFAUS3N</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="alert alert-warning d-flex" role="alert">
                        <i class="fas fa-info-circle mt-1 me-2"></i>
                        <div>
                            <strong>Note:</strong> Withdrawal requests are typically processed within 1-3 business days. 
                            If your request has been pending for longer, please contact support.
                        </div>
                    </div>
                `);
            }, 1000);
        });
    });
</script>
@endsection