@extends('layouts.master')

@section('title')
    {{ __('Social Media Settings') }}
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
                            <h3 class="card-title">{{ __('Social Media Profiles') }}</h3>
                            <p class="text-muted">{{ __('Configure your social media profile links') }}</p>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="social_facebook" class="font-weight-bold">
                                            <i class="fab fa-facebook mr-1 text-primary"></i> {{ __('Facebook') }}
                                        </label>
                                        <input type="url" class="form-control settings_text" name="social_facebook" 
                                               placeholder="https://facebook.com/yourpage"
                                               value="{{ getvalue('social_facebook') }}">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="social_twitter" class="font-weight-bold">
                                            <i class="fab fa-twitter mr-1 text-info"></i> {{ __('Twitter') }}
                                        </label>
                                        <input type="url" class="form-control settings_text" name="social_twitter" 
                                               placeholder="https://twitter.com/youraccount"
                                               value="{{ getvalue('social_twitter') }}">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="social_instagram" class="font-weight-bold">
                                            <i class="fab fa-instagram mr-1 text-danger"></i> {{ __('Instagram') }}
                                        </label>
                                        <input type="url" class="form-control settings_text" name="social_instagram" 
                                               placeholder="https://instagram.com/youraccount"
                                               value="{{ getvalue('social_instagram') }}">
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="social_linkedin" class="font-weight-bold">
                                            <i class="fab fa-linkedin mr-1 text-primary"></i> {{ __('LinkedIn') }}
                                        </label>
                                        <input type="url" class="form-control settings_text" name="social_linkedin" 
                                               placeholder="https://linkedin.com/company/yourcompany"
                                               value="{{ getvalue('social_linkedin') }}">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="social_youtube" class="font-weight-bold">
                                            <i class="fab fa-youtube mr-1 text-danger"></i> {{ __('YouTube') }}
                                        </label>
                                        <input type="url" class="form-control settings_text" name="social_youtube" 
                                               placeholder="https://youtube.com/c/yourchannel"
                                               value="{{ getvalue('social_youtube') }}">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="social_pinterest" class="font-weight-bold">
                                            <i class="fab fa-pinterest mr-1 text-danger"></i> {{ __('Pinterest') }}
                                        </label>
                                        <input type="url" class="form-control settings_text" name="social_pinterest" 
                                               placeholder="https://pinterest.com/youraccount"
                                               value="{{ getvalue('social_pinterest') }}">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="social_discord" class="font-weight-bold">
                                            <i class="fab fa-discord mr-1 text-primary"></i> {{ __('Discord') }}
                                        </label>
                                        <input type="url" class="form-control settings_text" name="social_discord" 
                                               placeholder="https://discord.gg/yourinvite"
                                               value="{{ getvalue('social_discord') }}">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="social_twitch" class="font-weight-bold">
                                            <i class="fab fa-twitch mr-1 text-purple"></i> {{ __('Twitch') }}
                                        </label>
                                        <input type="url" class="form-control settings_text" name="social_twitch" 
                                               placeholder="https://twitch.tv/yourchannel"
                                               value="{{ getvalue('social_twitch') }}">
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="social_tiktok" class="font-weight-bold">
                                            <i class="fab fa-tiktok mr-1 text-dark"></i> {{ __('TikTok') }}
                                        </label>
                                        <input type="url" class="form-control settings_text" name="social_tiktok" 
                                               placeholder="https://tiktok.com/@youraccount"
                                               value="{{ getvalue('social_tiktok') }}">
                                    </div>
                                </div>
                            </div>
                            
                            <hr>
                            
                            {{-- <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="font-weight-bold">{{ __('Display Social Media Icons') }}</label>
                                        <div class="custom-control custom-switch mt-2">
                                            <input type="checkbox" class="custom-control-input settings_checkbox" id="show_social_footer" name="show_social_footer" value="1" {{ getvalue('show_social_footer') ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="show_social_footer">{{ __('Show in Footer') }}</label>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <div class="custom-control custom-switch mt-2">
                                            <input type="checkbox" class="custom-control-input settings_checkbox" id="show_social_header" name="show_social_header" value="1" {{ getvalue('show_social_header') ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="show_social_header">{{ __('Show in Header') }}</label>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <div class="custom-control custom-switch mt-2">
                                            <input type="checkbox" class="custom-control-input settings_checkbox" id="show_social_contact" name="show_social_contact" value="1" {{ getvalue('show_social_contact') ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="show_social_contact">{{ __('Show on Contact Page') }}</label>
                                        </div>
                                    </div>
                                </div>
                            </div> --}}
                        </div>
                    </div>
                    
                    <div class="card mt-4">
                        <div class="card-header">
                            <h3 class="card-title">{{ __('Social Login Settings') }}</h3>
                            <p class="text-muted">{{ __('Allow users to login with social media accounts') }}</p>
                        </div>
                        <div class="card-body">
                            {{-- <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <div class="custom-control custom-switch mt-2">
                                            <input type="checkbox" class="custom-control-input settings_checkbox" id="enable_social_login" name="enable_social_login" value="1" {{ getvalue('enable_social_login') ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="enable_social_login">{{ __('Enable Social Login') }}</label>
                                        </div>
                                    </div>
                                </div>
                            </div> --}}
                            
                            <!-- Facebook Login -->
                            {{-- <div class="social-login-settings {{ getvalue('enable_social_login') ? '' : 'opacity-50' }}" id="facebook_login_settings">
                                <div class="row mt-3">
                                    <div class="col-md-12">
                                        <h5>
                                            <i class="fab fa-facebook mr-1 text-primary"></i> 
                                            {{ __('Facebook Login') }}
                                        </h5>
                                        <div class="form-group">
                                            <div class="custom-control custom-switch mt-2">
                                                <input type="checkbox" class="custom-control-input settings_checkbox" id="enable_facebook_login" name="enable_facebook_login" value="1" 
                                                    {{ getvalue('enable_facebook_login') ? 'checked' : '' }}
                                                    {{ getvalue('enable_social_login') ? '' : 'disabled' }}>
                                                <label class="custom-control-label" for="enable_facebook_login">{{ __('Enable Facebook Login') }}</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row"> <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="facebook_client_id" class="font-weight-bold">{{ __('App ID') }}</label>
                                            <input type="text" class="form-control settings_text" name="facebook_client_id" 
                                                   placeholder="Your Facebook App ID"
                                                   value="{{ getvalue('facebook_client_id') }}"
                                                   {{ getvalue('enable_social_login') && getvalue('enable_facebook_login') ? '' : 'disabled' }}>
                                        </div>
                                    </div> --}}
                                    
                                    {{-- <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="facebook_client_secret" class="font-weight-bold">{{ __('App Secret') }}</label>
                                            <input type="text" class="form-control settings_text" name="facebook_client_secret" 
                                                   placeholder="Your Facebook App Secret"
                                                   value="{{ getvalue('facebook_client_secret') }}"
                                                   {{ getvalue('enable_social_login') && getvalue('enable_facebook_login') ? '' : 'disabled' }}>
                                        </div>
                                    </div> --}}
                                {{-- </div>
                            </div>
                             --}}
                            {{-- <hr> --}}
                            
                            <!-- Google Login -->
                            <div class="social-login-settings {{ getvalue('enable_social_login') }}" id="google_login_settings">
                                <div class="row mt-3">
                                    <div class="col-md-12">
                                        <h5>
                                            <i class="fab fa-google mr-1 text-danger"></i> 
                                            {{ __('Google Login') }}
                                        </h5>
                                        <div class="form-group">
                                            <div class="custom-control custom-switch mt-2">
                                                <input type="checkbox" class="custom-control-input settings_checkbox" id="enable_google_login" name="enable_google_login" value="1" 
                                                    {{ getvalue('enable_google_login')==1 ? 'checked' : '' }}
                                                  >
                                                <label class="custom-control-label" for="enable_google_login">{{ __('Enable Google Login') }}</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="google_client_id" class="font-weight-bold">{{ __('Client ID') }}</label>
                                            <input type="text" class="form-control settings_text" name="google_client_id" 
                                                   placeholder="Your Google Client ID"
                                                   value="{{ getvalue('google_client_id') }}"
                                                   >
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="google_client_secret" class="font-weight-bold">{{ __('Client Secret') }}</label>
                                            <input type="text" class="form-control settings_text" name="google_client_secret" 
                                                   placeholder="Your Google Client Secret"
                                                   value="{{ getvalue('google_client_secret') }}"
                                                   >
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
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Handle settings text inputs
            const textInputs = document.querySelectorAll('.settings_text');
            textInputs.forEach(input => {
                if (!input.disabled) {
                    input.addEventListener('blur', function() {
                        updateSetting(this.name, this.value);
                    });
                }
            });
            
            // Handle settings checkboxes
            const checkboxes = document.querySelectorAll('.settings_checkbox');
            checkboxes.forEach(checkbox => {
                if (!checkbox.disabled) {
                    checkbox.addEventListener('change', function() {
                        updateSetting(this.name, this.checked ? '1' : '0');
                        
                        // Special handling for enable_social_login
                        if (this.id === 'enable_social_login') {
                            toggleSocialLoginSettings(this.checked);
                        }
                        
                        // Special handling for specific social logins
                        if (this.id === 'enable_facebook_login') {
                            toggleProviderSettings('facebook', this.checked);
                        }
                        
                        if (this.id === 'enable_google_login') {
                            toggleProviderSettings('google', this.checked);
                        }
                    });
                }
            });
            
            // Toggle social login settings based on main switch
            function toggleSocialLoginSettings(enabled) {
                const socialLoginSections = document.querySelectorAll('.social-login-settings');
                socialLoginSections.forEach(section => {
                    if (enabled) {
                        section.classList.remove('opacity-50');
                    } else {
                        section.classList.add('opacity-50');
                    }
                });
                
                // Enable/disable provider toggles
                document.getElementById('enable_facebook_login').disabled = !enabled;
                document.getElementById('enable_google_login').disabled = !enabled;
                
                // Also update the provider input fields
                toggleProviderSettings('facebook', enabled && document.getElementById('enable_facebook_login').checked);
                toggleProviderSettings('google', enabled && document.getElementById('enable_google_login').checked);
            }
            
            // Toggle provider-specific settings
            function toggleProviderSettings(provider, enabled) {
                document.querySelector(`input[name="${provider}_client_id"]`).disabled = !enabled;
                document.querySelector(`input[name="${provider}_client_secret"]`).disabled = !enabled;
            }
            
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