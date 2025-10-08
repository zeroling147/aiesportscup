@extends('layouts.master')

@section('title')
    {{ __('Payment Gateway Settings') }}
@endsection

@section('main_content')
    <div class="erp-table-section">
        <div class="container-fluid">
            <div class="row">
                <!-- Settings Sidebar -->
                <div class="col-md-3">
                    @include('admin.settings.partials.settings-sidebar')
                </div>
                
                <!-- Main Content -->
                <div class="col-md-9">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">{{ __('Payment Gateway Settings') }}</h3>
                            <p class="text-muted">{{ __('Configure payment gateways for accepting payments') }}</p>
                        </div>
                        <div class="card-body">
                            {{-- <div class="row">
                                <div class="col-md-12 mb-3">
                                    <div class="form-group">
                                        <label for="default_payment_gateway" class="font-weight-bold">{{ __('Default Payment Gateway') }}</label>
                                        <select class="form-control settings_text" name="default_payment_gateway" id="default_payment_gateway">
                                            <option value="stripe" {{ getvalue('default_payment_gateway') == 'stripe' ? 'selected' : '' }}>Stripe</option>
                                            <option value="paypal" {{ getvalue('default_payment_gateway') == 'paypal' ? 'selected' : '' }}>PayPal</option>
                                            <option value="razorpay" {{ getvalue('default_payment_gateway') == 'razorpay' ? 'selected' : '' }}>Razorpay</option>
                                            <option value="mollie" {{ getvalue('default_payment_gateway') == 'mollie' ? 'selected' : '' }}>Mollie</option>
                                            <option value="paystack" {{ getvalue('default_payment_gateway') == 'paystack' ? 'selected' : '' }}>Paystack</option>
                                        </select>
                                    </div>
                                </div>
                            </div> --}}
                            
                            <div class="payment-settings-tabs mt-4">
                                {{-- <ul class="nav nav-tabs" id="paymentSettingsTabs" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link active" id="stripe-tab" data-bs-toggle="tab" data-bs-target="#stripe" type="button" role="tab" aria-controls="stripe" aria-selected="true">
                                            <i class="fab fa-stripe text-primary me-1"></i> Stripe
                                        </a>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link" id="paypal-tab" data-bs-toggle="tab" data-bs-target="#paypal" type="button" role="tab" aria-controls="paypal" aria-selected="false">
                                            <i class="fab fa-paypal text-primary me-1"></i> PayPal
                                        </a>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link" id="razorpay-tab" data-bs-toggle="tab" data-bs-target="#razorpay" type="button" role="tab" aria-controls="razorpay" aria-selected="false">
                                            <i class="fas fa-money-bill-wave text-success me-1"></i> Razorpay
                                        </a>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link" id="others-tab" data-bs-toggle="tab" data-bs-target="#others" type="button" role="tab" aria-controls="others" aria-selected="false">
                                            <i class="fas fa-credit-card text-info me-1"></i> Others
                                        </a>
                                    </li>
                                </ul> --}}
                                
                                <div class="tab-content pt-4" id="paymentSettingsContent">
                                    <!-- Stripe Settings -->
                                    <div class="tab-pane fade show active" id="stripe" role="tabpanel" aria-labelledby="stripe-tab">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <div class="custom-control custom-switch">
                                                        <input type="checkbox" class="custom-control-input settings_checkbox" id="stripe_enabled" data-key="stripe_enabled" value="1" {{ getvalue('stripe_enabled') ? 'checked' : '' }}>
                                                        <label class="custom-control-label" for="stripe_enabled">{{ __('Enable Stripe') }}</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                       
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="stripe_public_key" class="font-weight-bold">{{ __('Stripe Public Key') }}</label>
                                                    <input type="text" class="form-control settings_text" name="stripe_public_key" 
                                                           placeholder="pk_test_..."
                                                           value="{{ getvalue('stripe_public_key') }}">
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="stripe_secret_key" class="font-weight-bold">{{ __('Stripe Secret Key') }}</label>
                                                    <input type="text" class="form-control settings_text" name="stripe_secret_key" 
                                                           placeholder="sk_test_..."
                                                           value="{{ getvalue('stripe_secret_key') }}">
                                                </div>
                                            </div>
                                        </div>
                                        
                                        {{-- <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="stripe_webhook_secret" class="font-weight-bold">{{ __('Webhook Secret') }}</label>
                                                    <input type="text" class="form-control settings_text" name="stripe_webhook_secret" 
                                                           placeholder="whsec_..."
                                                           value="{{ getvalue('stripe_webhook_secret') }}">
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="stripe_currency" class="font-weight-bold">{{ __('Currency') }}</label>
                                                    <select class="form-control settings_text" name="stripe_currency">
                                                        <option value="usd" {{ getvalue('stripe_currency') == 'usd' ? 'selected' : '' }}>USD</option>
                                                        <option value="eur" {{ getvalue('stripe_currency') == 'eur' ? 'selected' : '' }}>EUR</option>
                                                        <option value="gbp" {{ getvalue('stripe_currency') == 'gbp' ? 'selected' : '' }}>GBP</option>
                                                        <option value="inr" {{ getvalue('stripe_currency') == 'inr' ? 'selected' : '' }}>INR</option>
                                                        <option value="aud" {{ getvalue('stripe_currency') == 'aud' ? 'selected' : '' }}>AUD</option>
                                                        <option value="cad" {{ getvalue('stripe_currency') == 'cad' ? 'selected' : '' }}>CAD</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div> --}}
                                    </div>
                                    
                                    <!-- PayPal Settings -->
                                    <div class="tab-pane fade" id="paypal" role="tabpanel" aria-labelledby="paypal-tab">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <div class="custom-control custom-switch">
                                                        <input type="checkbox" class="custom-control-input settings_checkbox" id="paypal_enabled" name="paypal_enabled" value="1" {{ getvalue('paypal_enabled') ? 'checked' : '' }}>
                                                        <label class="custom-control-label" for="paypal_enabled">{{ __('Enable PayPal') }}</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="paypal_mode" class="font-weight-bold">{{ __('PayPal Mode') }}</label>
                                                    <select class="form-control settings_text" name="paypal_mode">
                                                        <option value="sandbox" {{ getvalue('paypal_mode') == 'sandbox' ? 'selected' : '' }}>Sandbox (Testing)</option>
                                                        <option value="live" {{ getvalue('paypal_mode') == 'live' ? 'selected' : '' }}>Live</option>
                                                    </select>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="paypal_currency" class="font-weight-bold">{{ __('Currency') }}</label>
                                                    <select class="form-control settings_text" name="paypal_currency">
                                                        <option value="USD" {{ getvalue('paypal_currency') == 'USD' ? 'selected' : '' }}>USD</option>
                                                        <option value="EUR" {{ getvalue('paypal_currency') == 'EUR' ? 'selected' : '' }}>EUR</option>
                                                        <option value="GBP" {{ getvalue('paypal_currency') == 'GBP' ? 'selected' : '' }}>GBP</option>
                                                        <option value="CAD" {{ getvalue('paypal_currency') == 'CAD' ? 'selected' : '' }}>CAD</option>
                                                        <option value="AUD" {{ getvalue('paypal_currency') == 'AUD' ? 'selected' : '' }}>AUD</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="paypal_client_id" class="font-weight-bold">{{ __('Client ID') }}</label>
                                                    <input type="text" class="form-control settings_text" name="paypal_client_id" 
                                                           placeholder="Your PayPal Client ID"
                                                           value="{{ getvalue('paypal_client_id') }}">
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="paypal_secret" class="font-weight-bold">{{ __('Client Secret') }}</label>
                                                    <input type="text" class="form-control settings_text" name="paypal_secret" 
                                                           placeholder="Your PayPal Secret"
                                                           value="{{ getvalue('paypal_secret') }}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Razorpay Settings -->
                                    <div class="tab-pane fade" id="razorpay" role="tabpanel" aria-labelledby="razorpay-tab">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <div class="custom-control custom-switch">
                                                        <input type="checkbox" class="custom-control-input settings_checkbox" id="razorpay_enabled" name="razorpay_enabled" value="1" {{ getvalue('razorpay_enabled') ? 'checked' : '' }}>
                                                        <label class="custom-control-label" for="razorpay_enabled">{{ __('Enable Razorpay') }}</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="razorpay_key" class="font-weight-bold">{{ __('Razorpay Key') }}</label>
                                                    <input type="text" class="form-control settings_text" name="razorpay_key" 
                                                           placeholder="rzp_test_..."
                                                           value="{{ getvalue('razorpay_key') }}">
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="razorpay_secret" class="font-weight-bold">{{ __('Razorpay Secret') }}</label>
                                                    <input type="text" class="form-control settings_text" name="razorpay_secret" 
                                                           placeholder="Your Razorpay Secret"
                                                           value="{{ getvalue('razorpay_secret') }}">
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="razorpay_currency" class="font-weight-bold">{{ __('Currency') }}</label>
                                                    <select class="form-control settings_text" name="razorpay_currency">
                                                        <option value="INR" {{ getvalue('razorpay_currency') == 'INR' ? 'selected' : '' }}>INR</option>
                                                        <option value="USD" {{ getvalue('razorpay_currency') == 'USD' ? 'selected' : '' }}>USD</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Other Payment Settings -->
                                    <div class="tab-pane fade" id="others" role="tabpanel" aria-labelledby="others-tab">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="alert alert-info">
                                                    <i class="fas fa-info-circle mr-1"></i>
                                                    {{ __('Configure other payment gateways such as Mollie, Paystack, etc.') }}
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Paystack Settings -->
                                        <div class="mb-4">
                                            <h5 class="mb-3"><i class="fas fa-credit-card mr-1"></i> {{ __('Paystack') }}</h5>
                                            
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <div class="custom-control custom-switch">
                                                            <input type="checkbox" class="custom-control-input settings_checkbox" id="paystack_enabled" name="paystack_enabled" value="1" {{ getvalue('paystack_enabled') ? 'checked' : '' }}>
                                                            <label class="custom-control-label" for="paystack_enabled">{{ __('Enable Paystack') }}</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="paystack_public_key" class="font-weight-bold">{{ __('Public Key') }}</label>
                                                        <input type="text" class="form-control settings_text" name="paystack_public_key" 
                                                            placeholder="pk_test_..."
                                                            value="{{ getvalue('paystack_public_key') }}">
                                                    </div>
                                                </div>
                                                
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="paystack_secret_key" class="font-weight-bold">{{ __('Secret Key') }}</label>
                                                        <input type="text" class="form-control settings_text" name="paystack_secret_key" 
                                                            placeholder="sk_test_..."
                                                            value="{{ getvalue('paystack_secret_key') }}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Mollie Settings -->
                                        <div>
                                            <h5 class="mb-3"><i class="fas fa-credit-card mr-1"></i> {{ __('Mollie') }}</h5>
                                            
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <div class="custom-control custom-switch">
                                                            <input type="checkbox" class="custom-control-input settings_checkbox" id="mollie_enabled" name="mollie_enabled" value="1" {{ getvalue('mollie_enabled') ? 'checked' : '' }}>
                                                            <label class="custom-control-label" for="mollie_enabled">{{ __('Enable Mollie') }}</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="mollie_api_key" class="font-weight-bold">{{ __('API Key') }}</label>
                                                        <input type="text" class="form-control settings_text" name="mollie_api_key" 
                                                            placeholder="test_..."
                                                            value="{{ getvalue('mollie_api_key') }}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card mt-4">
                        <div class="card-header">
                            <h3 class="card-title">{{ __('General Payment Settings') }}</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="currency_symbol" class="font-weight-bold">{{ __('Currency Symbol') }}</label>
                                        <input type="text" class="form-control settings_text" name="currency_symbol" 
                                               placeholder="$"
                                               value="{{ getvalue('currency_symbol') }}">
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="currency_code" class="font-weight-bold">{{ __('Currency Code') }}</label>
                                        <input type="text" class="form-control settings_text" name="currency_code" 
                                               placeholder="USD"
                                               value="{{ getvalue('currency_code') }}">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="thousand_separator" class="font-weight-bold">{{ __('Thousand Separator') }}</label>
                                        <input type="text" class="form-control settings_text" name="thousand_separator" 
                                               placeholder=","
                                               value="{{ getvalue('thousand_separator') }}">
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="decimal_separator" class="font-weight-bold">{{ __('Decimal Separator') }}</label>
                                        <input type="text" class="form-control settings_text" name="decimal_separator" 
                                               placeholder="."
                                               value="{{ getvalue('decimal_separator') }}">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="currency_position" class="font-weight-bold">{{ __('Currency Position') }}</label>
                                        <select class="form-control settings_text" name="currency_position">
                                            <option value="before" {{ getvalue('currency_position') == 'before' ? 'selected' : '' }}>{{ __('Before amount') }} ($100)</option>
                                            <option value="after" {{ getvalue('currency_position') == 'after' ? 'selected' : '' }}>{{ __('After amount') }} (100$)</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="decimal_places" class="font-weight-bold">{{ __('Decimal Places') }}</label>
                                        <select class="form-control settings_text" name="decimal_places">
                                            <option value="0" {{ getvalue('decimal_places') == '0' ? 'selected' : '' }}>0</option>
                                            <option value="1" {{ getvalue('decimal_places') == '1' ? 'selected' : '' }}>1</option>
                                            <option value="2" {{ getvalue('decimal_places') == '2' ? 'selected' : '' }}>2</option>
                                            <option value="3" {{ getvalue('decimal_places') == '3' ? 'selected' : '' }}>3</option>
                                            <option value="4" {{ getvalue('decimal_places') == '4' ? 'selected' : '' }}>4</option>
                                        </select>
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

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialize Bootstrap 5 tabs
        var tabElms = document.querySelectorAll('#paymentSettingsTabs [data-bs-toggle="tab"]');
        var tabList = [].slice.call(tabElms);
        var tabInstances = tabList.map(function(tabEl) {
            return new bootstrap.Tab(tabEl);
        });
        
        // Fix for direct URL access with hash
        if (window.location.hash) {
            var hash = window.location.hash;
            if ($(hash).length) {
                var triggerEl = document.querySelector('#paymentSettingsTabs [data-bs-target="' + hash + '"]');
                if (triggerEl) {
                    var tab = new bootstrap.Tab(triggerEl);
                    tab.show();
                }
            }
        }
        
        // Change URL hash when tab is clicked but prevent scrolling
        document.querySelectorAll('#paymentSettingsTabs [data-bs-toggle="tab"]').forEach(function(tabEl) {
            tabEl.addEventListener('shown.bs.tab', function(event) {
                var scrollmem = $('body').scrollTop() || $('html').scrollTop();
                window.location.hash = event.target.getAttribute('data-bs-target');
                $('html,body').scrollTop(scrollmem);
            });
        });
        
        // Save settings when changed
        $('.settings_text, .settings_checkbox').on('change', function() {
            var name = $(this).attr('name');
            var value = $(this).attr('type') == 'checkbox' ? ($(this).is(':checked') ? 1 : 0) : $(this).val();
            
            // Add AJAX saving functionality here if needed
        });
        
        // Ensure the first tab is shown on page load if no hash is present
        if (!window.location.hash) {
            var firstTabEl = document.querySelector('#paymentSettingsTabs [data-bs-toggle="tab"]:first-child');
            if (firstTabEl) {
                var firstTab = new bootstrap.Tab(firstTabEl);
                firstTab.show();
            }
        }
    });
</script>
@endpush