@extends('layouts.master')

@section('title')
    {{ __('Email Template Settings') }}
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
                            <h3 class="card-title">{{ __('Email Template Settings') }}</h3>
                            <p class="text-muted">{{ __('Customize email templates sent to users') }}</p>
                        </div>
                        <div class="card-body">
                            <div class="email-template-tabs mt-2">
                                <ul class="nav nav-tabs" id="emailTemplateTabs" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="welcome-tab" data-toggle="tab" href="#welcome" role="tab">
                                            <i class="fas fa-envelope-open-text mr-1"></i> {{ __('Welcome') }}
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="order-tab" data-toggle="tab" href="#order" role="tab">
                                            <i class="fas fa-shopping-cart mr-1"></i> {{ __('Order') }}
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="password-tab" data-toggle="tab" href="#password" role="tab">
                                            <i class="fas fa-key mr-1"></i> {{ __('Password Reset') }}
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="verification-tab" data-toggle="tab" href="#verification" role="tab">
                                            <i class="fas fa-user-check mr-1"></i> {{ __('Verification') }}
                                        </a>
                                    </li>
                                </ul>
                                
                                <div class="tab-content pt-4" id="emailTemplateContent">
                                    <!-- Welcome Email Template -->
                                    <div class="tab-pane fade show active" id="welcome" role="tabpanel">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="welcome_email_subject" class="font-weight-bold">{{ __('Subject') }}</label>
                                                    <input type="text" class="form-control settings_text" name="welcome_email_subject" 
                                                           placeholder="Welcome to Our Website"
                                                           value="{{ getvalue('welcome_email_subject') }}">
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="welcome_email_content" class="font-weight-bold">{{ __('Email Content') }}</label>
                                                    <textarea class="form-control summernote" id="welcome_email_content" name="welcome_email_content" rows="10">{{ getvalue('welcome_email_content') }}</textarea>
                                                    <small class="form-text text-muted">
                                                        {{ __('Available variables:') }} <code>{name}</code>, <code>{email}</code>, <code>{site_name}</code>, <code>{login_url}</code>
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row mt-3">
                                            <div class="col-md-12">
                                                <button type="button" class="btn btn-primary save-template" data-template="welcome">
                                                    <i class="fas fa-save mr-1"></i> {{ __('Save Template') }}
                                                </button>
                                                <button type="button" class="btn btn-secondary ml-2 test-email" data-template="welcome">
                                                    <i class="fas fa-paper-plane mr-1"></i> {{ __('Send Test Email') }}
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Order Email Template -->
                                    <div class="tab-pane fade" id="order" role="tabpanel">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="order_email_subject" class="font-weight-bold">{{ __('Subject') }}</label>
                                                    <input type="text" class="form-control settings_text" name="order_email_subject" 
                                                           placeholder="Your Order Confirmation #{order_id}"
                                                           value="{{ getvalue('order_email_subject') }}">
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="order_email_content" class="font-weight-bold">{{ __('Email Content') }}</label>
                                                    <textarea class="form-control summernote" id="order_email_content" name="order_email_content" rows="10">{{ getvalue('order_email_content') }}</textarea>
                                                    <small class="form-text text-muted">
                                                        {{ __('Available variables:') }} <code>{name}</code>, <code>{order_id}</code>, <code>{order_date}</code>, <code>{order_total}</code>, <code>{order_items}</code>, <code>{site_name}</code>
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row mt-3">
                                            <div class="col-md-12">
                                                <button type="button" class="btn btn-primary save-template" data-template="order">
                                                    <i class="fas fa-save mr-1"></i> {{ __('Save Template') }}
                                                </button>
                                                <button type="button" class="btn btn-secondary ml-2 test-email" data-template="order">
                                                    <i class="fas fa-paper-plane mr-1"></i> {{ __('Send Test Email') }}
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Password Reset Email Template -->
                                    <div class="tab-pane fade" id="password" role="tabpanel">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="password_reset_subject" class="font-weight-bold">{{ __('Subject') }}</label>
                                                    <input type="text" class="form-control settings_text" name="password_reset_subject" 
                                                           placeholder="Reset Your Password"
                                                           value="{{ getvalue('password_reset_subject') }}">
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="password_reset_content" class="font-weight-bold">{{ __('Email Content') }}</label>
                                                    <textarea class="form-control summernote" id="password_reset_content" name="password_reset_content" rows="10">{{ getvalue('password_reset_content') }}</textarea>
                                                    <small class="form-text text-muted">
                                                        {{ __('Available variables:') }} <code>{name}</code>, <code>{reset_link}</code>, <code>{site_name}</code>, <code>{expiration_time}</code>
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row mt-3">
                                            <div class="col-md-12">
                                                <button type="button" class="btn btn-primary save-template" data-template="password">
                                                    <i class="fas fa-save mr-1"></i> {{ __('Save Template') }}
                                                </button>
                                                <button type="button" class="btn btn-secondary ml-2 test-email" data-template="password">
                                                    <i class="fas fa-paper-plane mr-1"></i> {{ __('Send Test Email') }}
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Account Verification Email Template -->
                                    <div class="tab-pane fade" id="verification" role="tabpanel">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="verification_email_subject" class="font-weight-bold">{{ __('Subject') }}</label>
                                                    <input type="text" class="form-control settings_text" name="verification_email_subject" 
                                                           placeholder="Verify Your Email Address"
                                                           value="{{ getvalue('verification_email_subject') }}">
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="verification_email_content" class="font-weight-bold">{{ __('Email Content') }}</label>
                                                    <textarea class="form-control summernote" id="verification_email_content" name="verification_email_content" rows="10">{{ getvalue('verification_email_content') }}</textarea>
                                                    <small class="form-text text-muted">
                                                        {{ __('Available variables:') }} <code>{name}</code>, <code>{verification_link}</code>, <code>{site_name}</code>
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row mt-3">
                                            <div class="col-md-12">
                                                <button type="button" class="btn btn-primary save-template" data-template="verification">
                                                    <i class="fas fa-save mr-1"></i> {{ __('Save Template') }}
                                                </button>
                                                <button type="button" class="btn btn-secondary ml-2 test-email" data-template="verification">
                                                    <i class="fas fa-paper-plane mr-1"></i> {{ __('Send Test Email') }}
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card mt-4">
                        <div class="card-header">
                            <h3 class="card-title">{{ __('Email Template Settings') }}</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email_footer_text" class="font-weight-bold">{{ __('Email Footer Text') }}</label>
                                        <textarea class="form-control settings_text" name="email_footer_text" rows="3">{{ getvalue('email_footer_text') }}</textarea>
                                        <small class="form-text text-muted">{{ __('This text appears at the bottom of all emails.') }}</small>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email_logo" class="font-weight-bold">{{ __('Email Logo') }}</label>
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" id="email_logo" name="email_logo">
                                            <label class="custom-file-label" for="email_logo">Choose File</label>
                                        </div>
                                        <small class="form-text text-muted">{{ __('Logo displayed in your email templates.') }}</small>
                                        
                                        @if(getvalue('email_logo'))
                                        <div class="mt-2">
                                            <img src="{{ getMedia(getvalue('email_logo')) }}" alt="Email Logo" class="img-thumbnail" style="max-height: 100px;">
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input settings_checkbox" id="include_social_media" name="include_social_media" value="1" {{ getvalue('include_social_media') ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="include_social_media">{{ __('Include Social Media Icons in Emails') }}</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <button type="button" id="save_email_settings" class="btn btn-primary">
                                        <i class="fas fa-save mr-1"></i> {{ __('Save Settings') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
    @endpush

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Summernote editor
            $('.summernote').summernote({
                height: 250,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'underline', 'clear']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link', 'picture']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ]
            });
            
            // Handle settings text inputs
            const textInputs = document.querySelectorAll('.settings_text:not(.summernote)');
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
            
            // Save template button click
            $('.save-template').on('click', function() {
                const templateType = $(this).data('template');
                let data = {};
                
                // Get the values based on template type
                if (templateType === 'welcome') {
                    data = {
                        welcome_email_subject: $('input[name="welcome_email_subject"]').val(),
                        welcome_email_content: $('#welcome_email_content').summernote('code')
                    };
                } else if (templateType === 'order') {
                    data = {
                        order_email_subject: $('input[name="order_email_subject"]').val(),
                        order_email_content: $('#order_email_content').summernote('code')
                    };
                } else if (templateType === 'password') {
                    data = {
                        password_reset_subject: $('input[name="password_reset_subject"]').val(),
                        password_reset_content: $('#password_reset_content').summernote('code')
                    };
                } else if (templateType === 'verification') {
                    data = {
                        verification_email_subject: $('input[name="verification_email_subject"]').val(),
                        verification_email_content: $('#verification_email_content').summernote('code')
                    };
                }
                
                // Save each setting
                Object.keys(data).forEach(key => {
                    updateSetting(key, data[key]);
                });
                
                toastr.success('Email template saved successfully');
            });
            
            // Send test email button click
            $('.test-email').on('click', function() {
                const templateType = $(this).data('template');
                
                $.ajax({
                    url: '{{ route("admin.testEmailTemplate") }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        template_type: templateType
                    },
                    success: function(response) {
                        if(response.success) {
                            toastr.success('Test email sent successfully');
                        } else {
                            toastr.error(response.error || 'Failed to send test email');
                        }
                    },
                    error: function() {
                        toastr.error('An error occurred while sending the test email');
                    }
                });
            });
            
            // Upload email logo
            $('#email_logo').on('change', function() {
                if (this.files && this.files[0]) {
                    let formData = new FormData();
                    formData.append('email_logo', this.files[0]);
                    formData.append('_token', '{{ csrf_token() }}');
                    
                    $.ajax({
                        url: '{{ route("admin.updateEmailLogo") }}',
                        type: 'POST',
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(response) {
                            if(response.success) {
                                toastr.success('Email logo updated successfully');
                                setTimeout(function() {
                                    window.location.reload();
                                }, 1000);
                            } else {
                                toastr.error(response.error || 'Failed to update email logo');
                            }
                        },
                        error: function() {
                            toastr.error('An error occurred while updating the email logo');
                        }
                    });
                }
            });
            
            // Save email settings
            $('#save_email_settings').on('click', function() {
                updateSetting('email_footer_text', $('textarea[name="email_footer_text"]').val());
                updateSetting('include_social_media', $('#include_social_media').prop('checked') ? '1' : '0');
                
                toastr.success('Email settings saved successfully');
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
                            // Silently update - we'll show a toastr message when clicking save buttons
                        } else {
                            toastr.error(response.error || 'Failed to update setting');
                        }
                    },
                    error: function() {
                        toastr.error('An error occurred while updating the setting');
                    }
                });
            }
            
            // Highlight active tab based on URL hash
            let hash = window.location.hash;
            if (hash) {
                $('.nav-tabs a[href="' + hash + '"]').tab('show');
            }
            
            // Update URL hash when tab changes
            $('.nav-tabs a').on('shown.bs.tab', function (e) {
                window.location.hash = e.target.hash;
            });
        });
    </script>
    @endpush
    @push('scripts')
    <script>
        $(document).ready(function() {
            // Force all file labels to show English text
            $('.custom-file-label').each(function() {
                if (!$(this).hasClass('selected')) {
                    $(this).html('Choose File');
                }
            });
            
            // Handle file input display - Force English text
            $('.custom-file-input').on('change', function() {
                let fileName = $(this).val().split('\\').pop();
                if (fileName) {
                    $(this).next('.custom-file-label').addClass("selected").html(fileName);
                } else {
                    $(this).next('.custom-file-label').removeClass("selected").html('Choose File');
                }
            });
        });
    </script>
    @endpush
@endsection