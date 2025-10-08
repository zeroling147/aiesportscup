@extends('layouts.master')

@section('title')
    {{ __('Withdraw Request Details') }}
@endsection

@section('extracsslibrary')
    <link rel="stylesheet" href="{{asset('assets/js/bootstrap.bundle.min.js')}}">
@endsection

@section('main_content')
    <div class="container-fluid">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">Withdraw Request Details</h2>
                <p class="text-muted mb-0">Manage and review withdrawal requests</p>
            </div>
            <div>
                @php
                    $withdrawstatus = [
                        1=>'Pending',
                        2=>'Approved', 
                        3=>'Rejected',
                    ];
                    $withdraw_status_class = [
                        1=>'warning',
                        2=>'success',
                        3=>'danger',
                    ];
                @endphp
                <span class="badge bg-{{ $withdraw_status_class[$withdraw->status] }} fs-6 px-3 py-2">
                    {{ $withdrawstatus[$withdraw->status] }}
                </span>
            </div>
        </div>

        <div class="row g-4">
            <!-- User Information -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light border-0">
                        <h5 class="mb-0">
                            <i class="fas fa-user me-2"></i>User Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <!-- User Details -->
                        <div class="text-center mb-4">
                            <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="fas fa-user text-white fs-4"></i>
                            </div>
                            <h5 class="mb-1">{{ $withdraw->user->username }}</h5>
                            <small class="text-muted">User Account</small>
                        </div>

                        <!-- Amount -->
                        <div class="bg-primary text-white text-center rounded p-3 mb-3">
                            <small class="opacity-75">Withdrawal Amount</small>
                            <div class="fs-2 fw-bold">${{ number_format($withdraw->amount, 2) }}</div>
                        </div>

                        <!-- Meta Info -->
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="bg-light rounded p-2 text-center">
                                    <i class="fas fa-calendar-alt text-primary"></i>
                                    <small class="d-block text-primary">{{ $withdraw->created_at->format('M d, Y') }}</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="bg-light rounded p-2 text-center">
                                    <i class="fas fa-clock text-primary"></i>
                                    <small class="d-block text-primary">{{ $withdraw->created_at->format('h:i A') }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Withdrawal Details -->
            <div class="col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light border-0">
                        <h5 class="mb-0">
                            <i class="fas fa-info-circle me-2"></i>Withdrawal Details
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <!-- Payment Method -->
                            <div class="col-12">
                                <label class="form-label text-muted small text-uppercase">Payment Method</label>
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-primary me-2">
                                        <i class="fas fa-{{ $withdraw->type == 'Bank' ? 'university' : 'paypal' }} me-1"></i>
                                        {{ $withdraw->type }}
                                    </span>
                                </div>
                            </div>

                            @if($withdraw->type == 'Bank')
                                <div class="col-md-6">
                                    <label class="form-label text-muted small text-uppercase">Country</label>
                                    <div class="fw-semibold">{{ $withdraw->country }}</div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label text-muted small text-uppercase">Account Holder</label>
                                    <div class="fw-semibold">{{ $withdraw->full_name }}</div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label text-muted small text-uppercase">IBAN</label>
                                    <div class="font-monospace bg-light p-2 rounded">{{ $withdraw->iban }}</div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label text-muted small text-uppercase">Swift Code</label>
                                    <div class="font-monospace bg-light p-2 rounded">{{ $withdraw->swift_code }}</div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label text-muted small text-uppercase">Bank Name</label>
                                    <div class="fw-semibold">{{ $withdraw->bank_name }}</div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label text-muted small text-uppercase">Account Number</label>
                                    <div class="font-monospace bg-light p-2 rounded">{{ $withdraw->bank_account_no }}</div>
                                </div>
                            @else
                                <div class="col-12">
                                    <label class="form-label text-muted small text-uppercase">PayPal Email</label>
                                    <div class="fw-semibold text-primary">{{ $withdraw->paypal_email }}</div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        @if($withdraw->status == 1)
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-light border-0">
                            <h5 class="mb-0">
                                <i class="fas fa-cogs me-2"></i>Actions
                            </h5>
                        </div>
                        <div class="card-body text-center">
                            <p class="text-muted mb-4">Review the withdrawal request details above and choose an appropriate action.</p>
                            
                            <form action="{{ route('admin.withdrawrequests.action', $withdraw->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" name="action" value="approve" class="btn btn-success me-3" onclick="return confirm('Are you sure you want to approve this request?')">
                                    <i class="fas fa-check me-1"></i>
                                    Approve Request
                                </button>
                                
                                <button type="submit" name="action" value="reject" class="btn btn-danger" onclick="return confirm('Are you sure you want to reject this request?')">
                                    <i class="fas fa-times me-1"></i>
                                    Reject Request
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

@section('extraJs')
<script type="text/javascript" src="{{asset('assets/js/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('assets/js/form-validation.js')}}"></script>
@endsection
