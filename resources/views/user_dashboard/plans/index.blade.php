@extends('layouts.userdashbaord')

@section('title', __('Subscription Plans'))

@section('main_content')
<div class="container-fluid">
    <!-- Breadcrumb -->
    <div class="row">
        <div class="col-12">
            <div class="card bg-light-info shadow-none position-relative overflow-hidden mb-4">
                <div class="card-body px-4 py-3">
                    <div class="row align-items-center">
                        <div class="col-9">
                            <h4 class="card-title fw-semibold mb-1">Subscription Plans</h4>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0 pb-0">
                                    <li class="breadcrumb-item">
                                        <a href="{{ route('dashboard.index') }}" class="text-muted">
                                            <i class="fas fa-home me-1"></i>Dashboard
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item text-primary active" aria-current="page">Subscription Plans</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="col-3 text-end">
                            {{-- You can add a "View Wallet" button here if needed --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Subscription Plans -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header pb-2 d-flex justify-content-between align-items-center bg-gradient-primary text-white">
                    <h4 class="fs-20 mb-0"><i class="fas fa-coins me-2"></i> Available Plans</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        @forelse($packages as $package)
                            <div class="col-md-4">
                                <div class="card pricing-card {{ Auth::user()->level == $package->id ? 'border-primary' : '' }}">
                                    <div class="card-body">
                                        <h5 class="card-title text-center">{{ $package->package_name }}</h5>
                                        <h2 class="text-center my-4">${{ number_format($package->package_price, 2) }}<small>/month</small></h2>
                                        
                                        <ul class="list-unstyled">
                                            <li><i class="fas fa-check text-success"></i> {{ $package->tournament_limit }} Tournaments</li>
                                            <li><i class="fas fa-check text-success"></i> {{ $package->portfolio_media }} Portfolio Media</li>
                                            <li><i class="fas fa-check text-success"></i> {{ $package->live_stream }} Live Streams</li>
                                        </ul>

                                        @if(Auth::user()->level == $package->id)
                                            <button class="btn btn-primary w-100" disabled>Current Plan</button>
                                        @elseif(Auth::user()->level > $package->id)
                                            <button class="btn btn-secondary w-100" disabled>Lower Plan</button>
                                        @else
                                            <button class="btn btn-outline-primary w-100 subscribe-btn" 
                                                    data-package-id="{{ $package->id }}"
                                                    data-package-price="{{ $package->package_price }}"
                                                    {{ $user_wallet < $package->package_price ? 'disabled' : '' }}>
                                                Subscribe Now
                                            </button>
                                            @if($user_wallet < $package->package_price)
                                                <small class="text-danger d-block text-center mt-2">Insufficient balance</small>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center">
                                <div class="d-flex flex-column align-items-center py-5">
                                    <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">No Subscription Plans Available</h5>
                                    <p class="text-muted">Please check back later for available packages.</p>
                                </div>
                            </div>
                        @endforelse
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
        $('.subscribe-btn').on('click', function() {
            var packageId = $(this).data('package-id');
            var packagePrice = $(this).data('package-price');
            
            Swal.fire({
                title: 'Subscribe to Plan?',
                html: `Are you sure you want to subscribe to this plan for <strong>$${packagePrice}</strong>?<br>The amount will be deducted from your wallet.`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, Subscribe!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route("webapi.upgradToPro") }}',
                        type: 'POST',
                        data: {
                            package_id: packageId,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if(response.status == 200) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Subscribed!',
                                    text: response.message,
                                    showConfirmButton: false,
                                    timer: 1500
                                }).then(() => {
                                    window.location.reload();
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error!',
                                    text: response.message
                                });
                            }
                        },
                        error: function() {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: 'Something went wrong. Please try again.'
                            });
                        }
                    });
                }
            });
        });
    });
</script>
@endsection
