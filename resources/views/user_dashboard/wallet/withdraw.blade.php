@extends('layouts.userdashbaord')

@section('title', __('Withdraw Funds'))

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
                            <h4 class="card-title fw-semibold mb-1">Withdraw Funds</h4>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0 pb-0">
                                    <li class="breadcrumb-item">
                                        <a href="{{ route('dashboard.index') }}" class="text-muted">
                                            <i class="fas fa-home me-1"></i>Dashboard
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item">
                                        <a href="{{ route('dashboard.wallet') }}" class="text-muted">
                                            <i class="fas fa-credit-card me-1"></i>Wallet
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item text-primary active" aria-current="page">Withdraw</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="col-3">
                            <div class="text-end">
                                <a href="{{ route('dashboard.withdraw_list') }}" class="btn btn-outline-primary rounded-pill">
                                    <i class="fas fa-history me-1"></i> Withdrawal History
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Withdraw Form -->
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header d-flex justify-content-between align-items-center bg-light-primary">
                    <h5 class="mb-0"><i class="fas fa-money-bill-wave me-2 text-primary"></i>Request Withdrawal</h5>
                </div>
                
                <div class="card-body p-4">
                    @if(session()->has('success'))
                        <div class="alert alert-success d-flex align-items-center alert-dismissible fade show mb-4" role="alert">
                            <div class="alert-icon me-3">
                                <i class="fas fa-check-circle fs-4"></i>
                            </div>
                            <div>{{ session()->get('success') }}</div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    
                    @if(session()->has('warning'))
                        <div class="alert alert-warning d-flex align-items-center alert-dismissible fade show mb-4" role="alert">
                            <div class="alert-icon me-3">
                                <i class="fas fa-exclamation-triangle fs-4"></i>
                            </div>
                            <div>{{ session()->get('warning') }}</div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    
                    @if($current_balance < 10)
                        <div class="alert alert-info d-flex align-items-center mb-4" role="alert">
                            <div class="alert-icon me-3">
                                <i class="fas fa-info-circle fs-4"></i>
                            </div>
                            <div>You need a minimum balance of 10 coins to request a withdrawal. Your current balance is <span class="fw-semibold">{{ $current_balance }} coins</span>.</div>
                        </div>
                    @endif
                    
                    <form method="post" class="needs-validation" id="withdrawForm">
                        @csrf
                        <div class="card border shadow-none mb-4">
                            <div class="card-body">
                                <div class="mb-4 text-center">
                                    <h6 class="text-muted mb-2">Available Balance</h6>
                                    <h2 class="display-5 fw-bold text-primary mb-0">{{ $current_balance }} <small class="fs-6 fw-normal text-muted">coins</small></h2>
                                </div>
                                
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <label for="amount" class="form-label">Withdrawal Amount <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-coins"></i></span>
                                            <input type="number" class="form-control" id="amount" name="amount" placeholder="Enter amount (min 10)" {{ $current_balance < 10 ? 'disabled' : '' }}>
                                            <span class="input-group-text">Coins</span>
                                            <div class="invalid-feedback">
                                                Please enter a valid amount between 10 and {{ $current_balance }}.
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between mt-1">
                                            <small class="text-muted">Minimum: 10 coins</small>
                                            <small class="text-muted">Maximum: {{ $current_balance }} coins</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <h6 class="mb-3 fw-bold">Select Payment Method <span class="text-danger">*</span></h6>
                        <div class="row g-3">
                            <!-- Hidden Type Field -->
                            <input type="hidden" name="type" id="withdrawType" value="">
                            
                            <!-- Payment Methods -->
                            <div class="col-md-6">
                                <div class="card payment-option h-100 cursor-pointer border-hover {{ old('withdraw_method') == 'bank_transfer' ? 'border-primary' : '' }}" data-method="bank_transfer">
                                    <div class="card-body text-center">
                                        <div class="form-check position-absolute top-0 end-0 m-2">
                                            <input class="form-check-input withdraw-method-radio" type="radio" name="withdraw_method" id="bank_transferRadio" value="bank_transfer" {{ old('withdraw_method') == 'bank_transfer' ? 'checked' : '' }}>
                                        </div>
                                        <div class="py-3">
                                            <div class="avatar avatar-md bg-light-primary rounded-circle mx-auto mb-3">
                                                <i class="fas fa-university text-primary"></i>
                                            </div>
                                            <h6 class="mb-1">Bank Transfer</h6>
                                            <p class="text-muted small mb-0">1-3 business days</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="card payment-option h-100 cursor-pointer border-hover {{ old('withdraw_method') == 'paypal' ? 'border-primary' : '' }}" data-method="paypal">
                                    <div class="card-body text-center">
                                        <div class="form-check position-absolute top-0 end-0 m-2">
                                            <input class="form-check-input withdraw-method-radio" type="radio" name="withdraw_method" id="paypalRadio" value="paypal" {{ old('withdraw_method') == 'paypal' ? 'checked' : '' }}>
                                        </div>
                                        <div class="py-3">
                                            <div class="avatar avatar-md bg-light-primary rounded-circle mx-auto mb-3">
                                                <i class="fab fa-paypal text-primary"></i>
                                            </div>
                                            <h6 class="mb-1">PayPal</h6>
                                            <p class="text-muted small mb-0">24-48 hours</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <div class="invalid-feedback d-block" id="method-error">
                                    @error('withdraw_method') {{ $message }} @enderror
                                </div>
                            </div>
                            
                            <!-- Payment Method Details Section -->
                            <div class="col-12" id="payment-details">
                                <!-- Bank Information Fields -->
                                <div id="bankFields" class="payment-method-fields d-none">
                                    <div class="card border shadow-none">
                                        <div class="card-body">
                                            <h6 class="card-title mb-3 d-flex align-items-center">
                                                <div class="avatar avatar-sm bg-light-primary rounded-circle me-2">
                                                    <i class="fas fa-university text-primary"></i>
                                                </div>
                                                Bank Transfer Details
                                            </h6>
                                            <div class="mb-3">
                                                <label for="fullName" class="form-label">Full Name <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control bank-field" id="fullName" name="full_name" value="{{ old('full_name') }}" placeholder="Enter your full name">
                                                <div class="invalid-feedback">Please enter your full name.</div>
                                            </div>
                                            <div class="mb-3">
                                                <label for="country" class="form-label">Country <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control bank-field" id="country" name="country" value="{{ old('country') }}" placeholder="Enter your country">
                                                <div class="invalid-feedback">Please enter your country.</div>
                                            </div>
                                            <div class="mb-3">
                                                <label for="bankName" class="form-label">Bank Name <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control bank-field" id="bankName" name="bank_name" value="{{ old('bank_name') }}" placeholder="Enter bank name">
                                                <div class="invalid-feedback">Please enter your bank name.</div>
                                            </div>
                                            <div class="mb-3">
                                                <label for="iban" class="form-label">IBAN <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control bank-field" id="iban" name="iban" value="{{ old('iban') }}" placeholder="Enter IBAN number">
                                                <div class="invalid-feedback">Please enter a valid IBAN.</div>
                                            </div>
                                            <div class="mb-3">
                                                <label for="accountNumber" class="form-label">Account Number <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control bank-field" id="accountNumber" name="bank_account_no" value="{{ old('bank_account_number') }}" placeholder="Enter account number">
                                                <div class="invalid-feedback">Please enter your account number.</div>
                                            </div>
                                            <div class="mb-3">
                                                <label for="bankSwift" class="form-label">Swift/BIC Code</label>
                                                <input type="text" class="form-control" id="bankSwift" name="swift_code" value="{{ old('swift_code') }}" placeholder="Enter Swift/BIC code (optional)">
                                            </div>
                                            <div class="alert alert-light border d-flex p-3" role="alert">
                                                <div class="avatar avatar-sm bg-info rounded-circle me-3">
                                                    <i class="fas fa-info text-white"></i>
                                                </div>
                                                <div>
                                                    Please ensure all bank details are correct. Incorrect information may delay your withdrawal.
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- PayPal Fields -->
                                <div id="paypalFields" class="payment-method-fields d-none">
                                    <div class="card border shadow-none">
                                        <div class="card-body">
                                            <h6 class="card-title mb-3 d-flex align-items-center">
                                                <div class="avatar avatar-sm bg-light-primary rounded-circle me-2">
                                                    <i class="fab fa-paypal text-primary"></i>
                                                </div>
                                                PayPal Details
                                            </h6>
                                            <div class="mb-3">
                                                <label for="paypalEmail" class="form-label">PayPal Email Address <span class="text-danger">*</span></label>
                                                <input type="email" class="form-control paypal-field" id="paypalEmail" name="paypal_email" value="{{ old('paypal_email') }}" placeholder="Enter PayPal email address">
                                                <div class="invalid-feedback">Please enter a valid PayPal email address.</div>
                                            </div>
                                            <div class="alert alert-light border d-flex p-3" role="alert">
                                                <div class="avatar avatar-sm bg-info rounded-circle me-3">
                                                    <i class="fas fa-info text-white"></i>
                                                </div>
                                                <div>
                                                    Make sure your PayPal email is correct. Funds will be sent to this address.
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Additional Information -->
                            <div class="col-12">
                                <div class="card border shadow-none">
                                    <div class="card-body">
                                        <h6 class="card-title mb-3 d-flex align-items-center">
                                            <div class="avatar avatar-sm bg-light-primary rounded-circle me-2">
                                                <i class="fas fa-file-alt text-primary"></i>
                                            </div>
                                            Additional Information
                                        </h6>
                                        <div class="mb-3">
                                            <label for="notes" class="form-label">Notes (Optional)</label>
                                            <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Any additional information...">{{ old('notes') }}</textarea>
                                        </div>
                                        <div class="alert alert-light-warning border d-flex p-3" role="alert">
                                            <div class="avatar avatar-sm  me-3">
                                                <i class="fas fa-exclamation-triangle text-primary"></i>
                                            </div>
                                            <div>
                                                <strong>Important:</strong> Withdrawal requests are typically processed within 1-3 business days. 
                                                A processing fee may apply depending on the withdrawal method.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer bg-light d-flex justify-content-between align-items-center">
                                        <div class="text-danger d-flex align-items-center">
                                            <div class="avatar avatar-xs bg-light-danger rounded-circle me-2">
                                                <i class="fas fa-percentage text-danger"></i>
                                            </div>
                                            <span class="fw-medium">Fee:</span> 
                                            <span id="fee-amount" class="ms-1">2%</span>
                                        </div>
                                        <button type="submit" class="btn btn-primary" id="submit-btn" {{ $current_balance < 10 ? 'disabled' : '' }}>
                                            <i class="fas fa-paper-plane me-1"></i> Submit Withdrawal Request
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                    
                    <!-- Response Message -->
                    <div id="response-message" class="mt-4" style="display: none;"></div>
                </div>
            </div>
        </div>

        <!-- Sidebar: Information -->
        <div class="col-lg-4">
            <!-- Available Balance Card -->
            <div class="card overflow-hidden shadow-sm bg-gradient-primary-to-secondary text-white mb-4">
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-8">
                            <h5 class="fw-semibold mb-0">Available Balance</h5>
                            <h3 class="display-6 fw-bold mt-3">{{ $current_balance }}</h3>
                            <p class="mb-0">Coins Available</p>
                        </div>
                        <div class="col-4 d-flex align-items-center justify-content-end">
                            <div class="avatar avatar-xl bg-white rounded-circle p-2">
                                <i class="fas fa-credit-card text-primary display-6"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Processing Times Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light-primary pb-3">
                    <h5 class="mb-0"><i class="fas fa-clock me-2 text-primary"></i>Processing Times</h5>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex align-items-center px-4 py-3">
                            <div class="avatar avatar-sm bg-light-primary rounded-circle me-3">
                                <i class="fas fa-university text-primary"></i>
                            </div>
                            <div>
                                <span class="fw-medium">Bank Transfer:</span> 1-3 business days
                            </div>
                        </li>
                        <li class="list-group-item d-flex align-items-center px-4 py-3">
                            <div class="avatar avatar-sm bg-light-primary rounded-circle me-3">
                                <i class="fab fa-paypal text-primary"></i>
                            </div>
                            <div>
                                <span class="fw-medium">PayPal:</span> 24-48 hours
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
            
            <!-- Withdrawal Fees Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light-danger pb-3">
                    <h5 class="mb-0"><i class="fas fa-percentage me-2 text-danger"></i>Withdrawal Fees</h5>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex align-items-center px-4 py-3">
                            <div class="avatar avatar-sm bg-light-danger rounded-circle me-3">
                                <i class="fas fa-university text-danger"></i>
                            </div>
                            <div>
                                <span class="fw-medium">Bank Transfer:</span> 2% (min $5)
                            </div>
                        </li>
                        <li class="list-group-item d-flex align-items-center px-4 py-3">
                            <div class="avatar avatar-sm bg-light-danger rounded-circle me-3">
                                <i class="fab fa-paypal text-danger"></i>
                            </div>
                            <div>
                                <span class="fw-medium">PayPal:</span> 3% (min $2)
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
            
            <!-- Important Notes Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light-warning pb-3">
                    <h5 class="mb-0"><i class="fas fa-exclamation-triangle me-2 text-warning"></i>Important Notes</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-light-primary d-flex mb-3 p-3 border" role="alert">
                        <div class="rounded-circle me-3">
                            <i class="fas fa-check text-primary"></i>
                        </div>
                        <div class="small">
                            All withdrawals are subject to review. Our team may contact you for verification.
                        </div>
                    </div>
                    <div class="alert alert-light-primary d-flex mb-3 p-3 border" role="alert">
                        <div class="rounded-circle me-3">
                            <i class="fas fa-check text-primary"></i>
                        </div>
                        <div class="small">
                            Minimum withdrawal amount is 10 coins.
                        </div>
                    </div>
                    <div class="alert alert-light-primary d-flex mb-0 p-3 border" role="alert">
                        <div class="rounded-circle me-3">
                            <i class="fas fa-check text-primary"></i>
                        </div>
                        <div class="small">
                            For security reasons, funds are only sent to verified payment methods.
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light p-3">
                    <a href="{{ route('contact.index') }}" class="btn btn-outline-primary w-100">
                        <i class="fas fa-headset me-1"></i> Need Help? Contact Support
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('extraJs')
<script>
    $(document).ready(function() {
        // Form validation object
        const validation = {
            amount: {
                min: 10,
                max: {{ $current_balance }},
                validate: function(value) {
                    if (!value) return 'Please enter withdrawal amount';
                    if (isNaN(value)) return 'Please enter a valid number';
                    if (value < this.min) return `Minimum withdrawal amount is ${this.min} coins`;
                    if (value > this.max) return `Amount cannot exceed your available balance of ${this.max} coins`;
                    return '';
                }
            },
            type: {
                validate: function(value) {
                    return value ? '' : 'Please select a withdrawal method';
                }
            },
            fullName: {
                validate: function(value) {
                    return value ? '' : 'Please enter your full name';
                }
            },
            country: {
                validate: function(value) {
                    return value ? '' : 'Please enter your country';
                }
            },
            bankName: {
                validate: function(value) {
                    return value ? '' : 'Please enter your bank name';
                }
            },
            iban: {
                validate: function(value) {
                    return value ? '' : 'Please enter your IBAN';
                }
            },
            accountNumber: {
                validate: function(value) {
                    if (!value) return 'Please enter your account number';
                   
                    return '';
                }
            },
            paypalEmail: {
                validate: function(value) {
                    if (!value) return 'Please enter your PayPal email';
                    if (!/^[\w-\.]+@([\w-]+\.)+[\w-]{2,4}$/.test(value)) return 'Please enter a valid email address';
                    return '';
                }
            }
        };

        // Function to show field error
        function showError(field, message) {
            const $field = $(`#${field}`);
            const $feedback = $field.siblings('.invalid-feedback');
            
            if (message) {
                $field.addClass('is-invalid');
                $feedback.text(message);
                return false;
            } else {
                $field.removeClass('is-invalid');
                return true;
            }
        }

        // Function to validate a single field
        function validateField(fieldName, value) {
            if (validation[fieldName]) {
                const error = validation[fieldName].validate(value);
                return showError(fieldName, error);
            }
            return true;
        }

        // Handle real-time validation on input
        $('.form-control').on('input', function() {
            const fieldName = $(this).attr('id');
            validateField(fieldName, $(this).val());
            updateSubmitButton();
        });

        // Update form validation when amount changes
        $('#amount').on('input', function() {
            validateField('amount', $(this).val());
            updateFeeDisplay();
            updateSubmitButton();
        });
        
        // Click handler for payment option cards
        $('.payment-option').on('click', function() {
            var method = $(this).data('method');
            
            // Check the radio inside this card
            $(this).find('input[type="radio"]').prop('checked', true);
            
            // Update styling
            $('.payment-option').removeClass('border-primary');
            $(this).addClass('border-primary');
            
            // Hide all method fields first
            $('.payment-method-fields').addClass('d-none');
            
            // Set type field value and show appropriate fields
            if (method === 'bank_transfer') {
                $('#withdrawType').val('Bank');
                $('#bankFields').removeClass('d-none');
                $('#paypalFields').addClass('d-none');
            } else if (method === 'paypal') {
                $('#withdrawType').val('Paypal');
                $('#paypalFields').removeClass('d-none');
                $('#bankFields').addClass('d-none');
            }
            
            // Clear validation states
            $('.form-control').removeClass('is-invalid');
            
            // Update fee display
            updateFeeDisplay();
            updateSubmitButton();
        });
        
        // Function to update fee display
        function updateFeeDisplay() {
            var method = $('input[name="withdraw_method"]:checked').val();
            var amount = $('#amount').val() || 0;
            
            switch(method) {
                case 'bank_transfer':
                    var fee = Math.max(5, amount * 0.02);
                    $('#fee-amount').text('2% (≈ $' + fee.toFixed(2) + ')');
                    break;
                case 'paypal':
                    var fee = Math.max(2, amount * 0.03);
                    $('#fee-amount').text('3% (≈ $' + fee.toFixed(2) + ')');
                    break;
                default:
                    $('#fee-amount').text('Varies by method');
            }
        }

        // Function to validate the entire form
        function validateForm() {
            let isValid = true;
            
            // Validate amount
            isValid = validateField('amount', $('#amount').val()) && isValid;
            
            // Validate type/payment method
            const type = $('#withdrawType').val();
            if (!type) {
                $('#method-error').text('Please select a withdrawal method').show();
                isValid = false;
            } else {
                $('#method-error').text('').hide();
                
                // Validate method-specific fields
                if (type === 'bank') {
                    isValid = validateField('fullName', $('#fullName').val()) && isValid;
                    isValid = validateField('country', $('#country').val()) && isValid;
                    isValid = validateField('bankName', $('#bankName').val()) && isValid;
                    isValid = validateField('iban', $('#iban').val()) && isValid;
                    isValid = validateField('accountNumber', $('#accountNumber').val()) && isValid;
                } else if (type === 'paypal') {
                    isValid = validateField('paypalEmail', $('#paypalEmail').val()) && isValid;
                }
            }
            
            return isValid;
        }

        // Function to update submit button state
        function updateSubmitButton() {
            const isValid = validateForm();
            $('#submit-btn').prop('disabled', !isValid);
        }
        
        // Handle form submission
        $('#withdrawForm').on('submit', function(event) {
            event.preventDefault();
            
            if (!validateForm()) {
                return false;
            }
            
            const form = $(this);
            const formData = new FormData(this);
            const amount = $('#amount').val();
            const type = $('#withdrawType').val();
            
            // Add type to formData if not already present
            if (!formData.has('type')) {
                formData.append('type', type);
            }
            
            // Show confirmation dialog
            Swal.fire({
                title: 'Confirm Withdrawal',
                html: `You are about to request a withdrawal of <strong>${amount} coins</strong> via <strong>${type === 'bank' ? 'Bank Transfer' : 'PayPal'}</strong>.<br>This action cannot be undone.`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#6D5FF6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, request withdrawal',
                cancelButtonText: 'Cancel'
            }).then(function(result) {
                if (result.isConfirmed) {
                    // Show loading state
                    $('#submit-btn').html('<i class="fas fa-spinner fa-spin me-1"></i> Processing...').prop('disabled', true);
                    
                    // Send AJAX request
                    $.ajax({
                        url: "{{route('webapi.withdraw')}}",
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            console.log(response);
                            // Swal.fire({
                            //     icon: 'success',
                            //     title: 'Success!',
                            //     text: response.message || 'Your withdrawal request has been submitted successfully.',
                            //     confirmButtonColor: '#6D5FF6'
                            // }).then(function() {
                            //     if (response.redirect) {
                            //         window.location.href = response.redirect;
                            //     } else {
                            //         window.location.reload();
                            //     }
                            // });
                        },
                        error: function(xhr) {
                            // Reset button state
                            $('#submit-btn').html('<i class="fas fa-paper-plane me-1"></i> Submit Withdrawal Request').prop('disabled', false);
                            
                            if (xhr.status === 422) {
                                const errors = xhr.responseJSON.errors;
                                let errorMessage = '<div class="alert alert-danger">';
                                
                                for (const field in errors) {
                                    errorMessage += '<p><i class="fas fa-exclamation-circle me-1"></i> ' + errors[field][0] + '</p>';
                                    showError(field, errors[field][0]);
                                }
                                
                                errorMessage += '</div>';
                                $('#response-message').html(errorMessage).show();
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error!',
                                    text: xhr.responseJSON?.message || 'Something went wrong. Please try again.',
                                    confirmButtonColor: '#6D5FF6'
                                });
                            }
                        }
                    });
                }
            });
        });
        
        // Initialize form state
        updateFeeDisplay();
        updateSubmitButton();
        
        // Set initial type if a payment method is already selected
        const selectedMethod = $('input[name="withdraw_method"]:checked').val();
        if (selectedMethod === 'bank_transfer') {
            $('#withdrawType').val('bank');
        } else if (selectedMethod === 'paypal') {
            $('#withdrawType').val('paypal');
        }
    });
</script>
@endsection
