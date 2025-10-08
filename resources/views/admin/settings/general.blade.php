@extends('layouts.master')

@section('title')
    {{ __('General Settings') }}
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
                            <h3 class="card-title">{{ __('General Settings') }}</h3>
                            <p class="text-muted">{{ __('Configure basic website settings') }}</p>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="site_name" class="font-weight-bold">{{ __('Website Name') }}</label>
                                        <input type="text" class="form-control settings_text" name="site_name"
                                            placeholder="My Awesome Website"
                                            value="{{getvalue('site_name')}}">
                                    </div>

                                    <div class="form-group">
                                        <label for="site_title" class="font-weight-bold">{{ __('Website Title') }}</label>
                                        <input type="text" class="form-control settings_text" name="site_title"
                                            placeholder="Your site title shown in browser tabs"
                                            value="{{getvalue('site_title')}}">
                                    </div>

                                    <div class="form-group">
                                        <label for="site_keywords" class="font-weight-bold">{{ __('Website Keywords') }}</label>
                                        <input type="text" class="form-control settings_text" name="site_keywords"
                                            placeholder="business, blog, tech, portfolio"
                                            value="{{getvalue('site_keywords')}}">
                                    </div>

                                    <div class="form-group">
                                        <label for="site_description" class="font-weight-bold">{{ __('Website Description') }}</label>
                                        <textarea class="form-control settings_text" name="site_description" rows="3"
                                                placeholder="Write a short description about your website">{{ getvalue('site_description')}}</textarea>
                                    </div>
                                     <div class="form-group">
                                        <label for="site_phone" class="font-weight-bold">{{ __('Copyright Text') }}</label>
                                        <input type="text" class="form-control settings_text" name="copyright_text"
                                            placeholder="copyright text"
                                            value="{{getvalue('copyright_text')}}">
                                    </div>
                                    <div class="form-group">
                                        <label for="site_phone" class="font-weight-bold">{{ __('Admin Footer Text') }}</label>
                                        <input type="text" class="form-control settings_text" name="admin_footer_text"
                                            placeholder="Admin footer text"
                                            value="{{getvalue('admin_footer_text')}}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="site_address" class="font-weight-bold">{{ __('Business Address') }}</label>
                                        <textarea class="form-control settings_text" name="business_address" rows="3"
                                                placeholder="Your business address">{{ getvalue('business_address')}}</textarea>
                                    </div>

                                    <div class="form-group">
                                        <label for="site_phone" class="font-weight-bold">{{ __('Contact Phone') }}</label>
                                        <input type="text" class="form-control settings_text" name="site_phone"
                                            placeholder="+1 (555) 123-4567"
                                            value="{{getvalue('site_phone')}}">
                                    </div>
                                    <div class="form-group">
                                        <label for="site_phone" class="font-weight-bold">{{ __('Copyright Text') }}</label>
                                        <input type="text" class="form-control settings_text" name="copyright_text"
                                            placeholder="copyright text"
                                            value="{{getvalue('copyright_text')}}">
                                    </div>
                                    <div class="form-group">
                                        <label for="site_phone" class="font-weight-bold">{{ __('Admin Footer Text') }}</label>
                                        <input type="text" class="form-control settings_text" name="admin_footer_text"
                                            placeholder="copyright text"
                                            value="{{getvalue('admin_footer_text')}}">
                                    </div>

                                    <div class="form-group">
                                        <label for="site_email" class="font-weight-bold">{{ __('Contact Email') }}</label>
                                        <input type="email" class="form-control settings_text" name="site_email"
                                            placeholder="contact@example.com"
                                            value="{{getvalue('site_email')}}">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="timezone" class="font-weight-bold">{{ __('Timezone') }}</label>
                                        <select class="form-control settings_text" name="timezone">
                                            @php
                                                $timezones = timezone_identifiers_list();
                                                $currentTimezone = getvalue('timezone') ?: 'UTC';
                                            @endphp
                                            @foreach($timezones as $timezone)
                                                <option value="{{ $timezone }}" {{ $currentTimezone == $timezone ? 'selected' : '' }}>
                                                    {{ $timezone }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <hr>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="site_google_analytics" class="font-weight-bold">{{ __('Google Analytics Code') }}</label>
                                        <textarea class="form-control settings_text" name="site_google_analytics" rows="4"
                                                placeholder="Paste your Google Analytics script here">{{getvalue('site_google_analytics')}}</textarea>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="max_upload_size" class="font-weight-bold">{{ __('Max Upload Size (MB)') }}</label>
                                        <input type="number" class="form-control settings_text" name="max_upload_size"
                                            placeholder="e.g. 10"
                                            value="{{getvalue('max_upload_size')}}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="default_language" class="font-weight-bold">{{ __('Default Language') }}</label>
                                        <select class="form-control settings_text" name="default_language">
                                            <option value="en" {{ getvalue('default_language') == 'en' ? 'selected' : '' }}>English</option>
                                            <option value="fr" {{ getvalue('default_language') == 'fr' ? 'selected' : '' }}>French</option>
                                            <option value="es" {{ getvalue('default_language') == 'es' ? 'selected' : '' }}>Spanish</option>
                                            <option value="de" {{ getvalue('default_language') == 'de' ? 'selected' : '' }}>German</option>
                                            <option value="ar" {{ getvalue('default_language') == 'ar' ? 'selected' : '' }}>Arabic</option>
                                        </select>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="maintenance_mode" class="font-weight-bold">{{ __('Maintenance Mode') }}</label>
                                        <div class="custom-control custom-switch mt-2">
                                            <input type="checkbox" class="custom-control-input settings_checkbox" id="maintenance_mode" name="maintenance_mode" value="1" {{ getvalue('maintenance_mode') ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="maintenance_mode">{{ __('Enable Maintenance Mode') }}</label>
                                        </div>
                                        <small class="form-text text-muted">{{ __('When enabled, visitors will see a maintenance page.') }}</small>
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
        });
    </script>
    @endpush
@endsection
