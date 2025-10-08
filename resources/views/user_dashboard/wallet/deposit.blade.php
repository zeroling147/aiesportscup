@extends('layouts.userdashbaord')

@section('title', __('Add Balance'))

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
                                            <i class="fas fa-credit-card me-1"></i>My Wallet
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item text-primary active" aria-current="page">Add Balance</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="col-3">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('dashboard.depositlist') }}" class="btn btn-outline-info rounded-pill">
                                    <i class="fas fa-history me-1"></i> Deposit History
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Main Content: Deposit Methods -->
        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header d-flex justify-content-between align-items-center bg-light-success">
                    <h5 class="mb-0"><i class="fas fa-money-bill-wave me-2 text-success"></i>Add Balance</h5>
                    <div class="badge bg-success fs-6 rounded-pill">Current Balance: {{ $current_amount }} Coins</div>
                </div>
                <div class="card-body">
                    <h6 class="fw-medium mb-3">Choose a payment method:</h6>
                    
                    <div class="row g-3">
                        <!-- Stripe Payment Option -->
                        <div class="col-md-12">
                            <div class="card h-100 border-0 shadow-sm hover-shadow payment-option" data-method="stripe">
                                <div class="card-body p-3">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="avatar avatar-md bg-light-info me-3 rounded">
                                            <i class="fab fa-stripe-s fs-4 text-info"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 fw-medium">Stripe</h6>
                                            <small class="text-muted">Credit/Debit Card</small>
                                        </div>
                                        <div class="ms-auto">
                                            <div class="form-check">
                                                <input class="form-check-input payment-method-radio" type="radio" name="paymentMethod" id="stripeRadio" value="stripe" checked>
                                                <label class="form-check-label" for="stripeRadio"></label>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="text-muted small mb-0">Securely process payments with Stripe. Supports all major credit and debit cards.</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- PayPal Payment Option -->
                        {{-- <div class="col-md-6">
                            <div class="card h-100 border-0 shadow-sm hover-shadow payment-option" data-method="paypal">
                                <div class="card-body p-3">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="avatar avatar-md bg-light-primary me-3 rounded">
                                            <i class="fab fa-paypal fs-4 text-primary"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 fw-medium">PayPal</h6>
                                            <small class="text-muted">PayPal Balance</small>
                                        </div>
                                        <div class="ms-auto">
                                            <div class="form-check">
                                                <input class="form-check-input payment-method-radio" type="radio" name="paymentMethod" id="paypalRadio" value="paypal">
                                                <label class="form-check-label" for="paypalRadio"></label>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="text-muted small mb-0">Fast and secure payments through your existing PayPal account.</p>
                                </div>
                            </div>
                        </div> --}}
                    </div>
                    
                    <div class="mt-4 mb-3">
                        <h6 class="fw-medium mb-3">Enter deposit amount:</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="input-group mb-3">
                                    <span class="input-group-text bg-success text-white"><i class="fas fa-coins"></i></span>
                                    <input type="number" id="depositAmount" class="form-control" min="5" placeholder="Minimum 5 coins" value="50">
                                    <span class="input-group-text bg-light">Coins</span>
                                </div>
                                <div class="form-text text-muted mb-3">1 Coin = $1 USD</div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex gap-2 mb-3">
                                    <button class="btn btn-outline-success flex-fill amount-option" data-amount="10">10</button>
                                    <button class="btn btn-outline-success flex-fill amount-option" data-amount="25">25</button>
                                    <button class="btn btn-outline-success flex-fill amount-option active" data-amount="50">50</button>
                                    <button class="btn btn-outline-success flex-fill amount-option" data-amount="100">100</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-md-8 mx-auto">
                            <div class="alert alert-light-success d-flex align-items-center" role="alert">
                                <i class="fas fa-info-circle text-success me-2 fs-5"></i>
                                <div>
                                    <strong>Summary:</strong> You will add <span id="summaryAmount">50</span> coins to your wallet for $<span id="summaryPrice">50</span>.00
                                </div>
                            </div>
                            
                            <form action="{{ route('dashboard.add_balance') }}" method="post" id="depositForm">
                                <div class="d-grid gap-2">
                                    @csrf
                                    <input type="hidden" id="amount" name="amount" value="50" min="5">
                                    <button type="submit" class="btn btn-success rounded-pill py-2 btn-block">
                                        <i class="fas fa-credit-card me-1"></i> Proceed to Payment
                                    </button>
                                    <a href="{{ route('dashboard.wallet') }}" class="btn btn-outline-secondary rounded-pill">
                                        <i class="fas fa-arrow-left me-1"></i> Back to Wallet
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Sidebar: Information -->
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header p-3 bg-success bg-gradient text-white">
                    <h5 class="mb-0"><i class="fas fa-shield-alt me-2"></i>Secure Payment</h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h6 class="fw-semibold"><i class="fas fa-lock text-muted me-2"></i>Payment Security</h6>
                        <p class="text-muted">All payment transactions are secured with industry-standard SSL encryption.</p>
                        <div class="d-flex gap-2 mb-2">
                            <span class="badge bg-light p-2"><i class="fas fa-lock text-success fs-5"></i></span>
                            <span class="badge bg-light p-2"><i class="fab fa-cc-visa text-dark fs-5"></i></span>
                            <span class="badge bg-light p-2"><i class="fab fa-cc-mastercard text-dark fs-5"></i></span>
                            <span class="badge bg-light p-2"><i class="fab fa-cc-amex text-dark fs-5"></i></span>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <h6 class="fw-semibold"><i class="fas fa-question-circle text-muted me-2"></i>Frequently Asked Questions</h6>
                        <div class="accordion accordion-flush" id="faqAccordion">
                            <div class="accordion-item border-0">
                                <h2 class="accordion-header" id="faq1">
                                    <button class="accordion-button collapsed p-2 bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse1" aria-expanded="false">
                                        What is the minimum deposit?
                                    </button>
                                </h2>
                                <div id="faqCollapse1" class="accordion-collapse collapse" aria-labelledby="faq1" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body p-2 small text-muted">
                                        The minimum deposit amount is 5 coins (equivalent to $5).
                                    </div>
                                </div>
                            </div>
                            
                            <div class="accordion-item border-0">
                                <h2 class="accordion-header" id="faq2">
                                    <button class="accordion-button collapsed p-2 bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse2" aria-expanded="false">
                                        Are there any transaction fees?
                                    </button>
                                </h2>
                                <div id="faqCollapse2" class="accordion-collapse collapse" aria-labelledby="faq2" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body p-2 small text-muted">
                                        We do not charge any additional fees for deposits. However, your payment provider might apply their own fees.
                                    </div>
                                </div>
                            </div>
                            
                            <div class="accordion-item border-0">
                                <h2 class="accordion-header" id="faq3">
                                    <button class="accordion-button collapsed p-2 bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse3" aria-expanded="false">
                                        How long does it take to process?
                                    </button>
                                </h2>
                                <div id="faqCollapse3" class="accordion-collapse collapse" aria-labelledby="faq3" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body p-2 small text-muted">
                                        Most deposits are processed instantly. In rare cases, it may take up to 24 hours.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert alert-light-info d-flex align-items-center" role="alert">
                        <i class="fas fa-headset text-info me-2 fs-5"></i>
                        <div>Need help with your deposit? <a href="#" class="alert-link">Contact support</a></div>
                    </div>
                </div>
            </div>
            
            <div class="card shadow-sm mb-4">
                <div class="card-header p-3 bg-light-warning">
                    <h5 class="mb-0 text-warning"><i class="fas fa-star me-2"></i>Recommended</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="avatar avatar-lg bg-light-warning rounded-circle">
                            <i class="fas fa-trophy text-warning fs-4"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-semibold">Premium Membership</h6>
                            <p class="text-muted mb-0 small">Get exclusive benefits</p>
                        </div>
                    </div>
                    <p class="text-muted small">Upgrade to premium membership and get 20% more coins on every deposit, plus access to premium tournaments!</p>
                    <button class="btn btn-warning rounded-pill btn-sm">
                        <i class="fas fa-crown me-1"></i> Upgrade Now
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stripe Payment Modal -->
<div class="modal fade" id="stripeModal" tabindex="-1" aria-labelledby="stripeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light-info">
                <h5 class="modal-title" id="stripeModalLabel"><i class="fab fa-stripe text-info me-2"></i>Stripe Payment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-center mb-4">Adding <span class="fw-bold text-success" id="modalAmount">50</span> coins to your wallet</p>
                
                <form action="{{ url('payment.stripe') }}" method="post" id="payment-form" class="needs-validation" novalidate>
                    @csrf
                    <input type="hidden" name="amount" id="stripeAmount" value="50">
                    
                    <div class="mb-3">
                        <label for="card-element" class="form-label">Credit or Debit Card</label>
                        <div id="card-element" class="form-control py-3">
                            <!-- A Stripe Element will be inserted here. -->
                        </div>
                        <div id="card-errors" role="alert" class="invalid-feedback d-block"></div>
                    </div>
                    
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="saveCardCheck">
                        <label class="form-check-label small text-muted" for="saveCardCheck">
                            Save this card for future payments
                        </label>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success rounded-pill" id="submitStripeBtn">
                            <div class="d-flex align-items-center justify-content-center">
                                <span id="spinner" class="spinner-border spinner-border-sm me-2 d-none" role="status" aria-hidden="true"></span>
                                <span id="button-text">Pay $<span id="payAmount">50</span>.00</span>
                            </div>
                        </button>
                        <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- PayPal Payment Modal -->
<div class="modal fade" id="paypalModal" tabindex="-1" aria-labelledby="paypalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light-primary">
                <h5 class="modal-title" id="paypalModalLabel"><i class="fab fa-paypal text-primary me-2"></i>PayPal Payment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-center mb-4">Adding <span class="fw-bold text-success" id="paypalModalAmount">50</span> coins to your wallet</p>
                
                <div class="d-flex justify-content-center mb-4">
                    <div class="avatar avatar-xl bg-light-primary rounded-circle">
                        <i class="fab fa-paypal text-primary fs-1"></i>
                    </div>
                </div>
                
                <p class="text-center text-muted mb-4">You will be redirected to PayPal to complete this transaction.</p>
                
                <form action="{{ url('payment.paypal') }}" method="post" id="paypal-form">
                    @csrf
                    <input type="hidden" name="amount" id="paypalAmount" value="50">
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fab fa-paypal me-2"></i> Continue to PayPal
                        </button>
                        <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('extraJs')
<script src="https://js.stripe.com/v3/"></script>
<script>
    $(document).ready(function() {
        // Amount preset buttons
        $('.amount-option').click(function() {
            $('.amount-option').removeClass('active');
            $(this).addClass('active');
            var amount = $(this).data('amount');
            $('#depositAmount').val(amount);
            $('#amount').val(amount);
            updateSummary(amount);
        });
        
        // Input change updates summary with validation
        $('#depositAmount').on('input', function() {
            var amount = parseFloat($(this).val());
            if (amount < 5) {
                $(this).addClass('is-invalid');
                $('.invalid-feedback').remove();
                $(this).after('<div class="invalid-feedback">Minimum deposit amount is 5 coins.</div>');
            } else {
                $(this).removeClass('is-invalid');
                $('.invalid-feedback').remove();
            }
            $('#amount').val(amount);
            updateSummary(amount);
        });
        
        // Form submission validation
        $('#depositForm').on('submit', function(e) {
            e.preventDefault();
            var amount = parseFloat($('#amount').val());
            
            if (isNaN(amount) || amount < 5) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Amount',
                    text: 'Minimum deposit amount is 5 coins.',
                    confirmButtonColor: '#28a745'
                });
                return false;
            }
            
            // If validation passes, submit the form
            this.submit();
        });
        
        // Update summary values with validation
        function updateSummary(amount) {
            amount = parseFloat(amount);
            if (isNaN(amount) || amount < 5) {
                amount = 5;
            }
            $('#summaryAmount, #modalAmount, #paypalModalAmount').text(amount);
            $('#summaryPrice, #payAmount').text(amount);
            $('#stripeAmount, #paypalAmount').val(amount);
        }
        
        // Payment method selection
        $('.payment-option').click(function() {
            var method = $(this).data('method');
            $('.payment-method-radio').prop('checked', false);
            $('#' + method + 'Radio').prop('checked', true);
        });
        
        // Proceed to payment button
        $('#proceedPaymentBtn').click(function() {
            var method = $('input[name="paymentMethod"]:checked').val();
            var amount = $('#depositAmount').val();
            
            if (amount < 5) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Amount',
                    text: 'Minimum deposit amount is 5 coins.',
                    confirmButtonColor: '#28a745'
                });
                return;
            }
            
            if (method === 'stripe') {
                $('#stripeModal').modal('show');
            } else if (method === 'paypal') {
                $('#paypalModal').modal('show');
            }
        });
        
        // Initialize Stripe Elements
        var stripe = Stripe('{{ env("STRIPE_KEY") }}');
        var elements = stripe.elements();
        var style = {
            base: {
                color: '#32325d',
                fontFamily: '"Helvetica Neue", Helvetica, sans-serif',
                fontSmoothing: 'antialiased',
                fontSize: '16px',
                '::placeholder': {
                    color: '#aab7c4'
                }
            },
            invalid: {
                color: '#fa755a',
                iconColor: '#fa755a'
            }
        };
        var card = elements.create('card', {style: style});
        card.mount('#card-element');
        
        // Handle form submission
        var form = document.getElementById('payment-form');
        form.addEventListener('submit', function(event) {
            event.preventDefault();
            
            // Show loading state
            document.getElementById('spinner').classList.remove('d-none');
            document.getElementById('button-text').textContent = 'Processing...';
            document.getElementById('submitStripeBtn').disabled = true;
            
            stripe.createToken(card).then(function(result) {
                if (result.error) {
                    // Show error
                    var errorElement = document.getElementById('card-errors');
                    errorElement.textContent = result.error.message;
                    
                    // Reset button state
                    document.getElementById('spinner').classList.add('d-none');
                    document.getElementById('button-text').innerHTML = 'Pay $<span id="payAmount">' + $('#depositAmount').val() + '</span>.00';
                    document.getElementById('submitStripeBtn').disabled = false;
                } else {
                    // Send token to server
                    stripeTokenHandler(result.token);
                }
            });
        });
        
        // Submit the form with the token ID
        function stripeTokenHandler(token) {
            var form = document.getElementById('payment-form');
            var hiddenInput = document.createElement('input');
            hiddenInput.setAttribute('type', 'hidden');
            hiddenInput.setAttribute('name', 'stripeToken');
            hiddenInput.setAttribute('value', token.id);
            form.appendChild(hiddenInput);
            
            // Submit form
            form.submit();
        }
    });
</script>
@endsection
