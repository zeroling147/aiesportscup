@extends('layouts.master')

@section('title')
    {{ __('General Settings') }}
@endsection

@section('main_content')
    <div class="erp-table-section">
        <div class="container-fluid">
            <div class="row">
                <!-- Left Column -->
                <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">{{ __('General Settings') }}</h3>
                            </div>
                            <div class="card-body">

                                <div class="form-group">
                                    <label for="site_name">{{ __('Website Name') }}</label>
                                    <input type="text" class="form-control settings_text" name="site_name"
                                           placeholder="My Awesome Website"
                                           value="{{getvalue('site_name')}}">
                                </div>

                                <div class="form-group">
                                    <label for="site_title">{{ __('Website Title') }}</label>
                                    <input type="text" class="form-control settings_text" name="site_title"
                                           placeholder="Your site title shown in browser tabs"
                                           value="{{getvalue('site_title')}}">
                                </div>

                                <div class="form-group">
                                    <label for="site_keywords">{{ __('Website Keywords') }}</label>
                                    <input type="text" class="form-control settings_text" name="site_keywords"
                                           placeholder="business, blog, tech, portfolio"
                                           value="{{getvalue('website_keyword')}}">
                                </div>

                                <div class="form-group">
                                    <label for="site_description">{{ __('Website Description') }}</label>
                                    <textarea class="form-control settings_text" name="site_description" rows="2"
                                              placeholder="Write a short description about your website">{{ getvalue('site_description')}}</textarea>
                                </div>


                                <div class="form-group">
                                    <label for="site_google_analytics">{{ __('Google Analytics Code') }}</label>
                                    <textarea class="form-control settings_text" name="site_google_analytics" rows="4"
                                              placeholder="Paste your Google Analytics script here">{{getvalue('site_google_analytics')}}</textarea>
                                </div>

                                <div class="form-group">
                                    <label for="max_upload_size">{{ __('Max Upload Size (MB)') }}</label>
                                    <input type="number" class="form-control settings_text" name="max_upload_size"
                                           placeholder="e.g. 10"
                                           value="{{getvalue('max_upload_size')}}">
                                </div>
                                

                            </div>
                        </div>
                   
                </div>

                <!-- Right Column -->
              
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            let adminShare = document.getElementById('ad_admin_share');
            let ownerShare = document.getElementById('ad_post_owner_share');

            function syncShares(changed) {
                let admin = parseInt(adminShare.value) || 0;
                let owner = parseInt(ownerShare.value) || 0;

                if (changed === 'admin' && admin <= 100) {
                    ownerShare.value = 100 - admin;
                } else if (changed === 'owner' && owner <= 100) {
                    adminShare.value = 100 - owner;
                }
            }

            adminShare.addEventListener('input', () => syncShares('admin'));
            ownerShare.addEventListener('input', () => syncShares('owner'));
        });
    </script>
    @endpush
@endsection
