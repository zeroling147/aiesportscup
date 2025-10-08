@extends('layouts.master')

@section('title')
    {{ __('SMS Settings') }}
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
                            <h3 class="card-title">{{ __('SMS Gateway Configuration') }}</h3>
                            <p class="text-muted">{{ __('Configure your SMS provider for sending text messages') }}</p>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <div class="form-group">
                                        <label for="sms_provider" class="font-weight-bold">{{ __('SMS Provider') }}</label>
                                        <select class="form-control settings_text" name="sms_provider" id="sms_provider">
                                            <option value="twilio" {{ getvalue('sms_provider') == 'twilio' ? 'selected' : '' }}>Twilio</option>
                                            <option value="nexmo" {{ getvalue('sms_provider') == 'nexmo' ? 'selected' : '' }}>Nexmo (Vonage)</option>
                                            <option value="plivo" {{ getvalue('sms_provider') == 'plivo' ? 'selected' : '' }}>Plivo</option>
                                            <option value="aws_sns" {{ getvalue('sms_provider') == 'aws_sns' ? 'selected' : '' }}>AWS SNS</option>
                                            <option value="messagebird" {{ getvalue('sms_provider') == 'messagebird' ? 'selected' : '' }}>MessageBird</option>
                                            <option value="custom" {{ getvalue('sms_provider') == 'custom' ? 'selected' : '' }}>Custom</option>
                                        </select>
                                        <small class="form-text text-muted">{{ __('Select your SMS gateway provider') }}</small>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Twilio Settings -->
                            <div class="sms-settings twilio-settings" {{ getvalue('sms_provider') == 'twilio' ? '' : 'style=display:none;' }}>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="twilio_sid" class="font-weight-bold">{{ __('Twilio Account SID') }}</label>
                                            <input type="text" class="form-control settings_text" name="twilio_sid" 
                                                placeholder="AC12345..."
                                                value="{{ getvalue('twilio_sid') }}">
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="twilio_token" class="font-weight-bold">{{ __('Twilio Auth Token') }}</label>
                                            <input type="password" class="form-control settings_text" name="twilio_token" 
                                                placeholder="Your Auth Token"
                                                value="{{ getvalue('twilio_token') }}">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="twilio_from" class="font-weight-bold">{{ __('Twilio From Number') }}</label>
                                            <input type="text" class="form-control settings_text" name="twilio_from" 
                                                placeholder="+15551234567"
                                                value="{{ getvalue('twilio_from') }}">
                                            <small class="form-text text-muted">{{ __('The phone number or sender ID to send from') }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Nexmo Settings -->
                            <div class="sms-settings nexmo-settings" {{ getvalue('sms_provider') == 'nexmo' ? '' : 'style=display:none;' }}>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="nexmo_key" class="font-weight-bold">{{ __('Nexmo API Key') }}</label>
                                            <input type="text" class="form-control settings_text" name="nexmo_key" 
                                                placeholder="Your Nexmo API Key"
                                                value="{{ getvalue('nexmo_key') }}">
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="nexmo_secret" class="font-weight-bold">{{ __('Nexmo API Secret') }}</label>
                                            <input type="password" class="form-control settings_text" name="nexmo_secret" 
                                                placeholder="Your Nexmo API Secret"
                                                value="{{ getvalue('nexmo_secret') }}">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="nexmo_from" class="font-weight-bold">{{ __('Nexmo From') }}</label>
                                            <input type="text" class="form-control settings_text" name="nexmo_from" 
                                                placeholder="YourBrand"
                                                value="{{ getvalue('nexmo_from') }}">
                                            <small class="form-text text-muted">{{ __('The sender name or number') }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <hr>
                            
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="sms_enabled" class="font-weight-bold">{{ __('SMS Notifications') }}</label>
                                        <div class="custom-control custom-switch mt-2">
                                            <input type="checkbox" class="custom-control-input settings_checkbox" id="sms_enabled" name="sms_enabled" value="1" {{ getvalue('sms_enabled') ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="sms_enabled">{{ __('Enable SMS Notifications') }}</label>
                                        </div>
                                        <small class="form-text text-muted">{{ __('When enabled, SMS notifications will be sent for key events.') }}</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <h5 class="font-weight-bold">{{ __('SMS Notification Settings') }}</h5>
                                    <p class="text-muted">{{ __('Choose which events should trigger SMS notifications') }}</p>
                                    
                                    <div class="form-group">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input settings_checkbox" id="sms_on_new_order" name="sms_on_new_order" value="1" {{ getvalue('sms_on_new_order') ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="sms_on_new_order">{{ __('New Order Placed') }}</label>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input settings_checkbox" id="sms_on_order_status" name="sms_on_order_status" value="1" {{ getvalue('sms_on_order_status') ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="sms_on_order_status">{{ __('Order Status Updates') }}</label>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input settings_checkbox" id="sms_on_registration" name="sms_on_registration" value="1" {{ getvalue('sms_on_registration') ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="sms_on_registration">{{ __('New User Registration') }}</label>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input settings_checkbox" id="sms_on_payment" name="sms_on_payment" value="1" {{ getvalue('sms_on_payment') ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="sms_on_payment">{{ __('Payment Confirmation') }}</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <button type="button" id="test_sms" class="btn btn-info">
                                        <i class="fas fa-paper-plane mr-1"></i> {{ __('Send Test SMS') }}
                                    </button>
                                    <span class="ml-3 test-sms-status"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Handle settings text inputs
            const textInputs = document.querySelectorAll('.settings_text');
            textInputs.forEach(input => {
                input.addEventListener('blur', function() {
                    updateSetting(this.name, this.value);
                });
            });
            
            // Handle settings checkboxes
            const checkboxes = document.querySelectorAll('.settings_checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    updateSetting(this.name, this.checked ? '1' : '0');
                });
            });
            
            // SMS Provider Change
            $('#sms_provider').on('change', function() {
                const provider = $(this).val();
                $('.sms-settings').hide();
                $('.' + provider + '-settings').show();
                updateSetting('sms_provider', provider);
            });
            
            // Update settings via AJAX
            function updateSetting(key, value) {
                $.ajax({
                    url: '{{ route("admin.updateSetting") }}',
                    type: 'POST',
                    data: {
                        key: key,
                        value: value,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if(response.success) {
                            toastr.success('Setting updated successfully');
                        } else {
                            toastr.error(response.error || 'Failed to update setting');
                        }
                    },
                    error: function() {
                        toastr.error('An error occurred while updating the setting');
                    }
                });
            }
            
            // Test SMS functionality
            $('#test_sms').on('click', function() {
                let $btn = $(this);
                let $status = $('.test-sms-status');
                
                $btn.attr('disabled', true);
                $status.html('<span class="text-info"><i class="fas fa-spinner fa-spin"></i> Sending test SMS...</span>');
                
                $.ajax({
                    url: '{{ route("admin.testSms") }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        test_phone: $('#test_phone').val()
                    },
                    success: function(response) {
                        if(response.success) {
                            $status.html('<span class="text-success"><i class="fas fa-check"></i> Test SMS sent successfully!</span>');
                            toastr.success('Test SMS sent successfully!');
                        } else {
                            $status.html('<span class="text-danger"><i class="fas fa-times"></i> ' + (response.error || 'Failed to send test SMS') + '</span>');
                            toastr.error(response.error || 'Failed to send test SMS');
                        }
                    },
                    error: function(xhr) {
                        let errorMsg = 'An error occurred while sending the test SMS';
                        if(xhr.responseJSON && xhr.responseJSON.error) {
                            errorMsg = xhr.responseJSON.error;
                        }
                        $status.html('<span class="text-danger"><i class="fas fa-times"></i> ' + errorMsg + '</span>');
                        toastr.error(errorMsg);
                    },
                    complete: function() {
                        $btn.attr('disabled', false);
                    }
                });
            });
        });
    </script>
    @endpush
@endsection 