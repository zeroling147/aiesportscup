@extends('layouts.master')

@section('title')
    {{ __('Email Settings') }}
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
                            <h3 class="card-title">{{ __('Email Configuration') }}</h3>
                            <p class="text-muted">{{ __('Configure your outgoing email server settings') }}</p>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="mail_driver" class="font-weight-bold">{{ __('Mail Driver') }}</label>
                                        <select class="form-control settings_text" name="mail_driver">
                                            @php $mail_driver = getvalue('mail_driver'); @endphp
                                            <option value="smtp" {{ $mail_driver == 'smtp' ? 'selected' : '' }}>SMTP</option>
                                            <option value="sendmail" {{ $mail_driver == 'sendmail' ? 'selected' : '' }}>Sendmail</option>
                                            <option value="mailgun" {{ $mail_driver == 'mailgun' ? 'selected' : '' }}>Mailgun</option>
                                            <option value="ses" {{ $mail_driver == 'ses' ? 'selected' : '' }}>Amazon SES</option>
                                            <option value="postmark" {{ $mail_driver == 'postmark' ? 'selected' : '' }}>Postmark</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label class="font-weight-bold">{{ __('Mail Host') }}</label>
                                        <input type="text" class="form-control settings_text" name="mail_host" value="{{ getvalue('mail_host') }}">
                                    </div>

                                    <div class="form-group">
                                        <label class="font-weight-bold">{{ __('Mail Port') }}</label>
                                        <input type="text" class="form-control settings_text" name="mail_port" value="{{ getvalue('mail_port') }}">
                                    </div>

                                    <div class="form-group">
                                        <label class="font-weight-bold">{{ __('Mail Username') }}</label>
                                        <input type="text" class="form-control settings_text" name="mail_username" value="{{ getvalue('mail_username') }}">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">{{ __('Mail Password') }}</label>
                                        <input type="password" class="form-control settings_text" name="mail_password" value="{{ getvalue('mail_password') }}">
                                    </div>

                                    <div class="form-group">
                                        <label class="font-weight-bold">{{ __('Mail Encryption') }}</label>
                                        @php $encryption = getvalue('mail_encryption'); @endphp
                                        <select class="form-control settings_text" name="mail_encryption">
                                            <option value="tls" {{ $encryption == 'tls' ? 'selected' : '' }}>TLS</option>
                                            <option value="ssl" {{ $encryption == 'ssl' ? 'selected' : '' }}>SSL</option>
                                            <option value="" {{ $encryption == '' ? 'selected' : '' }}>None</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label class="font-weight-bold">{{ __('From Address') }}</label>
                                        <input type="email" class="form-control settings_text" name="mail_from_address" value="{{ getvalue('mail_from_address') }}">
                                    </div>

                                    <div class="form-group">
                                        <label class="font-weight-bold">{{ __('From Name') }}</label>
                                        <input type="text" class="form-control settings_text" name="mail_from_name" value="{{ getvalue('mail_from_name') }}">
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4">
                                <div class="email-test-section">
                                    <h5 class="mb-3">
                                        <i class="fas fa-envelope-open-text text-primary"></i>
                                        {{ __('Email Testing & Verification') }}
                                    </h5>
                                    <p class="text-muted mb-3">{{ __('Test your email configuration to ensure it\'s working correctly') }}</p>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="test-option-card">
                                                <div class="card-body text-center">
                                                    <i class="fas fa-plug fa-2x text-info mb-3"></i>
                                                    <h6>{{ __('Connection Test') }}</h6>
                                                    <p class="text-muted small">{{ __('Test SMTP connection without sending email') }}</p>
                                                    <button id="testConnection" class="btn btn-outline-info btn-sm">
                                                        <i class="fas fa-wifi"></i> {{ __('Test Connection') }}
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="test-option-card">
                                                <div class="card-body text-center">
                                                    <i class="fas fa-paper-plane fa-2x text-success mb-3"></i>
                                                    <h6>{{ __('Send Test Email') }}</h6>
                                                    <p class="text-muted small">{{ __('Send a test email to verify delivery') }}</p>
                                                    <button id="sendTestEmail" class="btn btn-outline-success btn-sm">
                                                        <i class="fas fa-envelope"></i> {{ __('Send Test Email') }}
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Test Results Area -->
                                    <div id="testResults" class="mt-4" style="display: none;">
                                        <div class="alert" id="testResultAlert">
                                            <div id="testResultContent"></div>
                                        </div>
                                    </div>

                                    <!-- Email Preview Modal -->
                                    <div class="modal fade" id="emailPreviewModal" tabindex="-1" role="dialog">
                                        <div class="modal-dialog modal-lg" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">
                                                        <i class="fas fa-eye"></i> {{ __('Test Email Preview') }}
                                                    </h5>
                                                    <button type="button" class="close" data-dismiss="modal">
                                                        <span>&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <div id="emailPreviewContent"></div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                                        {{ __('Close') }}
                                                    </button>
                                                    <button type="button" class="btn btn-success" id="confirmSendEmail">
                                                        <i class="fas fa-paper-plane"></i> {{ __('Send Email') }}
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <style>
        .email-test-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 25px;
            border-radius: 10px;
            border: 1px solid #dee2e6;
        }
        
        .test-option-card {
            background: white;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            transition: all 0.3s ease;
            height: 100%;
        }
        
        .test-option-card:hover {
            border-color: #007bff;
            box-shadow: 0 4px 15px rgba(0,123,255,0.1);
            transform: translateY(-2px);
        }
        
        .test-option-card .card-body {
            padding: 20px;
        }
        
        .test-results-success {
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
        }
        
        .test-results-error {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
        }
        
        .test-results-info {
            background-color: #d1ecf1;
            border-color: #bee5eb;
            color: #0c5460;
        }
        
        .config-detail {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
            border-left: 4px solid #007bff;
        }
        
        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid #f3f3f3;
            border-top: 3px solid #007bff;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .progress-bar-animated {
            animation: progress-bar-stripes 1s linear infinite;
        }
        
        @keyframes progress-bar-stripes {
            0% { background-position: 1rem 0; }
            100% { background-position: 0 0; }
        }
    </style>
    
    <script>
        console.log('Enhanced email test script loaded');
        
        $(document).ready(function () {
            console.log('DOM ready - Enhanced email testing initialized');
            
            let isTestInProgress = false;
            
            // Update email settings
            const inputs = document.querySelectorAll('.settings_text');
            inputs.forEach(input => {
                input.addEventListener('change', function () {
                    updateSetting(this.name, this.value);
                });
            });

            function updateSetting(key, value) {
                // Collect all email settings
                const emailSettings = {
                    mail_driver: $('select[name="mail_driver"]').val(),
                    mail_host: $('input[name="mail_host"]').val(),
                    mail_port: $('input[name="mail_port"]').val(),
                    mail_username: $('input[name="mail_username"]').val(),
                    mail_password: $('input[name="mail_password"]').val(),
                    mail_encryption: $('select[name="mail_encryption"]').val(),
                    mail_from_address: $('input[name="mail_from_address"]').val(),
                    mail_from_name: $('input[name="mail_from_name"]').val(),
                    _token: '{{ csrf_token() }}'
                };

                $.ajax({
                    url: '{{ route("admin.updateEmailSetting") }}',
                    type: 'POST',
                    data: emailSettings,
                    success: function (response) {
                        if (response.success) {
                            toastr.success(response.message || 'Email settings updated successfully');
                        } else {
                            toastr.error(response.error || 'Failed to update email settings');
                        }
                    },
                    error: function (xhr) {
                        console.log('Update error:', xhr);
                        toastr.error(xhr.responseJSON?.error || 'An error occurred while updating email settings');
                    }
                });
            }
            
            // Test Connection Button
            $('#testConnection').on('click', function() {
                if (isTestInProgress) return;
                
                console.log('Connection test initiated');
                performTest('connection', $(this));
            });
            
            // Send Test Email Button
            $('#sendTestEmail').on('click', function() {
                if (isTestInProgress) return;
                
                console.log('Email send test initiated');
                performTest('send', $(this));
            });
            
            function performTest(testType, button) {
                isTestInProgress = true;
                
                // Update button state
                const originalText = button.html();
                const loadingText = testType === 'connection' 
                    ? '<span class="loading-spinner"></span> {{ __("Testing Connection...") }}'
                    : '<span class="loading-spinner"></span> {{ __("Sending Email...") }}';
                
                button.html(loadingText).prop('disabled', true);
                
                // Show loading in results area
                showTestResult('info', '<div class="text-center"><span class="loading-spinner"></span> {{ __("Processing...") }}</div>');
                
                // Perform AJAX request
                 $.ajax({
                     url: '{{ route("admin.settings.test.email") }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        test_type: testType
                    },
                    timeout: 30000, // 30 seconds timeout
                    success: function(response) {
                        console.log('Test response received:', response);
                        handleTestResponse(response, testType);
                    },
                    error: function(xhr, status, error) {
                        console.error('Test request failed:', {xhr, status, error});
                        handleTestError(xhr, status, error, testType);
                    },
                    complete: function() {
                        // Reset button state
                        button.html(originalText).prop('disabled', false);
                        isTestInProgress = false;
                    }
                });
            }
            
            function handleTestResponse(response, testType) {
                if (response.success) {
                    if (testType === 'connection') {
                        showConnectionSuccess(response);
                    } else {
                        showEmailSuccess(response);
                    }
                } else {
                    showTestError(response, testType);
                }
            }
            
            function showConnectionSuccess(response) {
                const details = response.details || {};
                let content = `
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-check-circle fa-2x text-success mr-3"></i>
                        <div>
                            <h6 class="mb-1">{{ __('Connection Successful!') }}</h6>
                            <small class="text-muted">${response.message}</small>
                        </div>
                    </div>
                `;
                
                if (details.host) {
                    content += `
                        <div class="config-detail">
                            <strong>{{ __('Connection Details:') }}</strong><br>
                            <small>
                                <strong>{{ __('Host:') }}</strong> ${details.host}:${details.port}<br>
                                <strong>{{ __('Encryption:') }}</strong> ${details.encryption}<br>
                                <strong>{{ __('Authenticated:') }}</strong> ${details.authenticated ? '{{ __("Yes") }}' : '{{ __("No") }}'}<br>
                                <strong>{{ __('Tested at:') }}</strong> ${details.timestamp}
                            </small>
                        </div>
                    `;
                }
                
                showTestResult('success', content);
                
                // Show SweetAlert
                Swal.fire({
                    icon: 'success',
                    title: '{{ __("Connection Successful!") }}',
                    text: response.message,
                    timer: 3000,
                    showConfirmButton: false
                });
            }
            
            function showEmailSuccess(response) {
                const details = response.details || {};
                let content = `
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-paper-plane fa-2x text-success mr-3"></i>
                        <div>
                            <h6 class="mb-1">{{ __('Email Sent Successfully!') }}</h6>
                            <small class="text-muted">${response.message}</small>
                        </div>
                    </div>
                `;
                
                if (details.recipient) {
                    content += `
                        <div class="config-detail">
                            <strong>{{ __('Email Details:') }}</strong><br>
                            <small>
                                <strong>{{ __('Sent to:') }}</strong> ${details.recipient}<br>
                                <strong>{{ __('From:') }}</strong> ${details.from}<br>
                                <strong>{{ __('Driver:') }}</strong> ${details.driver.toUpperCase()}<br>
                                <strong>{{ __('Sent at:') }}</strong> ${details.timestamp}
                            </small>
                        </div>
                    `;
                }
                
                showTestResult('success', content);
                
                // Show enhanced SweetAlert with progress bar
                Swal.fire({
                    icon: 'success',
                    title: '{{ __("Email Sent Successfully!") }}',
                    html: `
                        <p>${response.message}</p>
                        <div class="mt-3">
                            <small class="text-muted">{{ __('Sent to:') }} ${details.recipient}</small>
                        </div>
                        <div class="progress mt-3" style="height: 6px;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" 
                                 role="progressbar" style="width: 100%"></div>
                        </div>
                    `,
                    timer: 5000,
                    timerProgressBar: true,
                    showConfirmButton: false
                });
            }
            
            function showTestError(response, testType) {
                let content = `
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-exclamation-triangle fa-2x text-danger mr-3"></i>
                        <div>
                            <h6 class="mb-1">{{ __('Test Failed') }}</h6>
                            <small class="text-muted">${response.message || '{{ __("Unknown error occurred") }}'}</small>
                        </div>
                    </div>
                `;
                
                if (response.errors && response.errors.length > 0) {
                    content += `
                        <div class="config-detail">
                            <strong>{{ __('Validation Errors:') }}</strong><br>
                            <ul class="mb-0 mt-2">
                                ${response.errors.map(error => `<li><small>${error}</small></li>`).join('')}
                            </ul>
                        </div>
                    `;
                }
                
                if (response.error) {
                    content += `
                        <div class="config-detail">
                            <strong>{{ __('Error Details:') }}</strong><br>
                            <small class="text-danger">${response.error}</small>
                        </div>
                    `;
                }
                
                showTestResult('error', content);
                
                // Show SweetAlert error
                Swal.fire({
                    icon: 'error',
                    title: '{{ __("Test Failed") }}',
                    text: response.message || '{{ __("Please check your configuration and try again.") }}',
                    confirmButtonText: '{{ __("OK") }}'
                });
            }
            
            function handleTestError(xhr, status, error, testType) {
                let message = '{{ __("Network error occurred") }}';
                
                if (status === 'timeout') {
                    message = '{{ __("Request timed out. Please try again.") }}';
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                } else if (error) {
                    message = error;
                }
                
                const content = `
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-times-circle fa-2x text-danger mr-3"></i>
                        <div>
                            <h6 class="mb-1">{{ __('Network Error') }}</h6>
                            <small class="text-muted">${message}</small>
                        </div>
                    </div>
                `;
                
                showTestResult('error', content);
                
                Swal.fire({
                    icon: 'error',
                    title: '{{ __("Network Error") }}',
                    text: message,
                    confirmButtonText: '{{ __("OK") }}'
                });
            }
            
            function showTestResult(type, content) {
                const alertClass = type === 'success' ? 'test-results-success' : 
                                 type === 'error' ? 'test-results-error' : 'test-results-info';
                
                $('#testResultAlert').removeClass('test-results-success test-results-error test-results-info')
                                   .addClass(alertClass);
                $('#testResultContent').html(content);
                $('#testResults').slideDown();
                
                // Auto-hide after 10 seconds for success messages
                if (type === 'success') {
                    setTimeout(() => {
                        $('#testResults').slideUp();
                    }, 10000);
                }
            }
        });
    </script>
    @endpush
@endsection
