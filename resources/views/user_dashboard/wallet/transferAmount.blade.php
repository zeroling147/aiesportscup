@extends('layouts.userdashbaord')

@section('title', __('Transfer Coins'))

@section('extracsslibrary')
<!-- Select2 CSS (with Bootstrap 5 compatibility) -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

@endsection

@section('main_content')
<div class="container-fluid">
    <!-- Breadcrumb -->
    <div class="row">
        <div class="col-12">
            <div class="card bg-light-info shadow-none position-relative overflow-hidden mb-4">
                <div class="card-body px-4 py-3">
                    <div class="row align-items-center">
                        <div class="col-9">
                            <h4 class="card-title fw-semibold mb-1">Transfer Coins</h4>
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
                                    <li class="breadcrumb-item text-primary active" aria-current="page">Transfer</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="col-3">
                            <div class="text-end">
                                <a href="{{ route('dashboard.wallet') }}" class="btn btn-outline-primary rounded-pill">
                                    <i class="fas fa-history me-1"></i> Transaction History
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Balance Info -->
        <div class="col-lg-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header d-flex justify-content-between align-items-center bg-light-primary">
                    <h5 class="mb-0"><i class="fas fa-credit-card me-2 text-primary"></i>Available Balance</h5>
                </div>
                <div class="card-body p-4">
                    <div class="text-center">
                        <h2 class="display-5 fw-bold text-primary mb-0">{{ $current_balance }} <small class="fs-6 fw-normal text-muted">coins</small></h2>
                        <p class="text-muted mb-4">Available for transfer</p>
                        
                        <div class="d-grid gap-2">
                            <a href="{{ route('dashboard.deposit') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i> Add More Coins
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Transfer Form -->
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header d-flex justify-content-between align-items-center bg-light-primary">
                    <h5 class="mb-0"><i class="fas fa-exchange-alt me-2 text-primary"></i>Transfer Details</h5>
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
                    
                    @if(session()->has('error'))
                        <div class="alert alert-danger d-flex align-items-center alert-dismissible fade show mb-4" role="alert">
                            <div class="alert-icon me-3">
                                <i class="fas fa-exclamation-triangle fs-4"></i>
                            </div>
                            <div>{{ session()->get('error') }}</div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    
                    <form id="transferForm" method="POST" class="needs-validation" novalidate>
                        @csrf
                        <div class="mb-4">
                            <label for="user_id" class="form-label">Select Recipient <span class="text-danger">*</span></label>
                            <select class="form-select select2 border-1" name="to_userId" id="users" required>
                                <option value="">Search user by name or email...</option>
                            </select>
                            <div class="invalid-feedback" id="user-error">Please select a recipient.</div>
                        </div>

                        <div class="mb-4">
                            <label for="amount" class="form-label">Amount <span class="text-danger">*</span></label>
                            <div class="input-group">
                                
                                <input type="number" class="form-control" id="amount" name="amount" placeholder="Enter amount" required>
                                <span class="input-group-text">$</span>
                            </div>
                            <div class="d-flex justify-content-between mt-1">
                                <small class="text-muted">Minimum: 1 coin</small>
                                <small class="text-muted">Maximum: {{ $current_balance }} coins</small>
                            </div>
                            <div class="invalid-feedback" id="amount-error">Please enter a valid amount.</div>
                        </div>
                        <div class="mb-4">
                            <label for="amount" class="form-label">Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="password" name="password" placeholder="Enter Password" required autocomplete="off">
                                <span class="input-group-text">Password</span>
                            </div>
                          
                            <div class="invalid-feedback" id="password-error">Please Enter password</div>
                        </div>

                      
                        <div class="alert alert-light-warning border d-flex p-3 mb-4" role="alert">
                            <div class="avatar avatar-sm me-3">
                                <i class="fas fa-exclamation-triangle text-white"></i>
                            </div>
                            <div>
                                <strong class="text-danger">Important:</strong> Transfers are instant and cannot be reversed. Please verify all details before confirming.
                                @if(isset($transfer_fee) && $transfer_fee > 0)
                                <br>A transfer fee of {{ $transfer_fee }}% will be applied to your transaction.
                                @endif
                            </div>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="fas fa-paper-plane me-1"></i> Send Transfer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('extraJs')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>

<script>
$(document).ready(function() {
    $('#users').select2({
        ajax: {
            url: "{{ route('dashboard.getusers') }}", // URL to fetch users
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    q: params.term // Pass the search term entered by the user
                };
            },
            processResults: function (data) {
                return {
                    results: $.map(data, function (item) {
                        return {
                            id: item.id,
                            text: item.username + " (" + item.email + ")" // Format the display text in dropdown
                        };
                    })
                };
            }
        }
    });

    // Initialize form validation
    $('#transferForm').validate({
        rules: {
            to_userId: {
                required: true
            },
            amount: {
                required: true,
                number: true,
                min: 1,
                max: {{ $current_balance }}
            },
            password: {
                required: true,
            }
        },
        messages: {
            to_userId: {
                required: "Please select a user."
            },
            amount: {
                required: "Please Enter Amount",
                number: "Please enter a valid number",
                min: "Amount must be at least 1 coin",
                max: "Amount cannot exceed your available balance"
            },
            password: {
                required: "Please Enter password",
            }
        },
        errorElement: 'div',
        errorClass: 'invalid-feedback',
        highlight: function(element) {
            $(element).addClass('is-invalid');
            if ($(element).hasClass('select2')) {
                $(element).next('.select2-container').addClass('is-invalid');
            }
        },
        unhighlight: function(element) {
            $(element).removeClass('is-invalid');
            if ($(element).hasClass('select2')) {
                $(element).next('.select2-container').removeClass('is-invalid');
            }
        },
        errorPlacement: function(error, element) {
            if (element.attr("name") == "user_id") {
                error.insertAfter(element.next('.select2'));  // insert error after the select2 element
            } else {
                error.insertAfter(element);  // default placement for other elements
            }
        },
        submitHandler: function(form) {
            Swal.fire({
                title: 'Confirm Transfer',
                html: `
                    <div class="text-start">
                        <p><strong>Recipient:</strong> ${$('#users option:selected').text()}</p>
                        <p><strong>Amount:</strong> ${$('#amount').val()} coins</p>
                    </div>
                `,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#696cff',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, transfer now',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    var formData = new FormData(form);
                    
                    // Show loading state
                    Swal.fire({
                        title: 'Processing Transfer',
                        html: 'Please wait...',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // AJAX request
                    $.ajax({
                        type: 'POST',
                        url: "{{ route('webapi.transferAmount') }}",
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(response) {
                            if(response.status==200) {
                                Swal.fire({
                                    icon: "success",
                                    title: "Success",
                                    text: response.message,
                                    showConfirmButton: true,
                                    timer: 50000
                                }).then(() => {
                                    // Reload the page
                                    window.location.reload();
                                });
                            } else {
                                Swal.fire({
                                    icon: "error",
                                    title: "Error",
                                    text: response.message,
                                    showConfirmButton: true,
                                    timer: 50000
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            Swal.fire({
                                icon: "error",
                                title: "Error",
                                text: "An error occurred while processing your request.",
                                showConfirmButton: true
                            });
                        }
                    });
                }
            });
            return false;
        }
    });
});
</script>

@endsection
