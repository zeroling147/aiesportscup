@extends('layouts.master')

@section('title', __('Follow Us Section Settings'))

@section('main_content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>{{ __('Follow Us Section Settings') }}</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard.index') }}">{{ __('Dashboard') }}</a></div>
                <div class="breadcrumb-item">{{ __('Follow Us Section Settings') }}</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-md-4">
                    <!-- Settings Sidebar -->
                    @include('admin.settings.partials.settings-sidebar')
                </div>

                <div class="col-md-8">
                    <form action="{{ route('admin.followSetting.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="card" id="settings-card">
                            <div class="card-header">
                                <h4>{{ __('Follow Us Section') }}</h4>
                            </div>
                            <div class="card-body">
                                <p class="text-muted">{{ __('Configure the social media section of your homepage.') }}</p>
                                
                                <div class="form-group row align-items-center">
                                    <label for="title" class="form-control-label col-sm-3 text-md-right">{{ __('Section Title') }}</label>
                                    <div class="col-sm-6 col-md-9">
                                        <input type="text" name="title" class="form-control" id="title" value="{{ getvalue('follow_section')['title'] ?? 'Follow Us' }}">
                                    </div>
                                </div>
                                
                                <div class="form-group row align-items-center">
                                    <label for="subtitle" class="form-control-label col-sm-3 text-md-right">{{ __('Section Subtitle') }}</label>
                                    <div class="col-sm-6 col-md-9">
                                        <textarea name="subtitle" class="form-control" id="subtitle" rows="3">{{ getvalue('follow_section')['subtitle'] ?? 'Be first to know about discounts, special offers and tournament news.' }}</textarea>
                                    </div>
                                </div>
                                
                                <div class="form-group row align-items-center">
                                    <label for="background_image" class="form-control-label col-sm-3 text-md-right">{{ __('Background Image') }}</label>
                                    <div class="col-sm-6 col-md-9">
                                        <div class="custom-file">
                                            <input type="file" name="background_image" class="custom-file-input" id="background_image">
                                            <label class="custom-file-label" for="background_image">{{ __('Choose file') }}</label>
                                        </div>
                                        <small class="form-text text-muted">{{ __('Recommended size: 1920x600px') }}</small>
                                        
                                        @if(!empty(getvalue('follow_section')['background_image']))
                                        <div class="mt-3">
                                            <img src="{{ asset(getvalue('follow_section')['background_image']) }}" alt="Current background" class="img-thumbnail" style="max-height: 150px;">
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card-header mt-4">
                                <h4>{{ __('Social Media') }}</h4>
                            </div>
                            <div class="card-body">
                                <p class="text-muted">{{ __('Configure social media accounts to display in the Follow Us section.') }}</p>
                                
                                <div id="social-icons-container">
                                    @php
                                        $socialIcons = getvalue('follow_section')['social_icons'] ?? [
                                            ['platform' => 'Twitter', 'url' => 'https://twitter.com/youraccount', 'icon' => 'fab fa-twitter'],
                                            ['platform' => 'Facebook', 'url' => 'https://facebook.com/youraccount', 'icon' => 'fab fa-facebook-f'],
                                            ['platform' => 'Instagram', 'url' => 'https://instagram.com/youraccount', 'icon' => 'fab fa-instagram'],
                                            ['platform' => 'Discord', 'url' => 'https://discord.gg/yourinvite', 'icon' => 'fab fa-discord']
                                        ];
                                    @endphp
                                    
                                    @foreach($socialIcons as $index => $social)
                                    <div class="social-row mb-3 p-3 border rounded">
                                        <div class="form-row">
                                            <div class="col-md-3">
                                                <label>{{ __('Platform') }}</label>
                                                <select name="social_icons[{{ $index }}][platform]" class="form-control">
                                                    <option value="Twitter" {{ $social['platform'] == 'Twitter' ? 'selected' : '' }}>{{ __('Twitter') }}</option>
                                                    <option value="Facebook" {{ $social['platform'] == 'Facebook' ? 'selected' : '' }}>{{ __('Facebook') }}</option>
                                                    <option value="Instagram" {{ $social['platform'] == 'Instagram' ? 'selected' : '' }}>{{ __('Instagram') }}</option>
                                                    <option value="YouTube" {{ $social['platform'] == 'YouTube' ? 'selected' : '' }}>{{ __('YouTube') }}</option>
                                                    <option value="Discord" {{ $social['platform'] == 'Discord' ? 'selected' : '' }}>{{ __('Discord') }}</option>
                                                    <option value="LinkedIn" {{ $social['platform'] == 'LinkedIn' ? 'selected' : '' }}>{{ __('LinkedIn') }}</option>
                                                    <option value="Twitch" {{ $social['platform'] == 'Twitch' ? 'selected' : '' }}>{{ __('Twitch') }}</option>
                                                    <option value="TikTok" {{ $social['platform'] == 'TikTok' ? 'selected' : '' }}>{{ __('TikTok') }}</option>
                                                    <option value="Other" {{ $social['platform'] == 'Other' ? 'selected' : '' }}>{{ __('Other') }}</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <label>{{ __('Icon') }}</label>
                                                <select name="social_icons[{{ $index }}][icon]" class="form-control">
                                                    <option value="fab fa-twitter" {{ $social['icon'] == 'fab fa-twitter' ? 'selected' : '' }}>{{ __('Twitter') }}</option>
                                                    <option value="fab fa-facebook-f" {{ $social['icon'] == 'fab fa-facebook-f' ? 'selected' : '' }}>{{ __('Facebook') }}</option>
                                                    <option value="fab fa-instagram" {{ $social['icon'] == 'fab fa-instagram' ? 'selected' : '' }}>{{ __('Instagram') }}</option>
                                                    <option value="fab fa-youtube" {{ $social['icon'] == 'fab fa-youtube' ? 'selected' : '' }}>{{ __('YouTube') }}</option>
                                                    <option value="fab fa-discord" {{ $social['icon'] == 'fab fa-discord' ? 'selected' : '' }}>{{ __('Discord') }}</option>
                                                    <option value="fab fa-linkedin-in" {{ $social['icon'] == 'fab fa-linkedin-in' ? 'selected' : '' }}>{{ __('LinkedIn') }}</option>
                                                    <option value="fab fa-twitch" {{ $social['icon'] == 'fab fa-twitch' ? 'selected' : '' }}>{{ __('Twitch') }}</option>
                                                    <option value="fab fa-tiktok" {{ $social['icon'] == 'fab fa-tiktok' ? 'selected' : '' }}>{{ __('TikTok') }}</option>
                                                    <option value="fas fa-link" {{ $social['icon'] == 'fas fa-link' ? 'selected' : '' }}>{{ __('Link') }}</option>
                                                </select>
                                            </div>
                                            <div class="col-md-5">
                                                <label>{{ __('URL') }}</label>
                                                <input type="url" name="social_icons[{{ $index }}][url]" class="form-control" value="{{ $social['url'] }}">
                                            </div>
                                            <div class="col-md-1 d-flex align-items-end">
                                                <button type="button" class="btn btn-danger remove-social" {{ $index < 1 ? 'disabled' : '' }}>
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                
                                <button type="button" id="add-social" class="btn btn-primary btn-sm mt-2">
                                    <i class="fas fa-plus"></i> {{ __('Add Social Media') }}
                                </button>
                            </div>
                            
                            <div class="card-header mt-4">
                                <h4>{{ __('Newsletter Integration') }}</h4>
                            </div>
                            <div class="card-body">
                                <div class="form-group row align-items-center">
                                    <label for="show_newsletter" class="form-control-label col-sm-3 text-md-right">{{ __('Show Newsletter') }}</label>
                                    <div class="col-sm-6 col-md-9">
                                        <label class="custom-switch mt-2">
                                            <input type="checkbox" name="show_newsletter" class="custom-switch-input" id="show_newsletter" value="1" {{ (getvalue('follow_section')['show_newsletter'] ?? '1') == '1' ? 'checked' : '' }}>
                                            <span class="custom-switch-indicator"></span>
                                            <span class="custom-switch-description">{{ __('Display newsletter signup form') }}</span>
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="form-group row align-items-center">
                                    <label for="newsletter_title" class="form-control-label col-sm-3 text-md-right">{{ __('Newsletter Title') }}</label>
                                    <div class="col-sm-6 col-md-9">
                                        <input type="text" name="newsletter_title" class="form-control" id="newsletter_title" value="{{ getvalue('follow_section')['newsletter_title'] ?? 'Subscribe to our newsletter' }}">
                                    </div>
                                </div>
                                
                                <div class="form-group row align-items-center">
                                    <label for="newsletter_subtitle" class="form-control-label col-sm-3 text-md-right">{{ __('Newsletter Text') }}</label>
                                    <div class="col-sm-6 col-md-9">
                                        <textarea name="newsletter_subtitle" class="form-control" id="newsletter_subtitle" rows="2">{{ getvalue('follow_section')['newsletter_subtitle'] ?? 'Get the latest promotions and tournament news' }}</textarea>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card-footer bg-whitesmoke text-md-right">
                                <button class="btn btn-primary" type="submit">{{ __('Save Changes') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Handle file input display
        $('.custom-file-input').on('change', function() {
            let fileName = $(this).val().split('\\').pop();
            $(this).next('.custom-file-label').addClass("selected").html(fileName);
        });
        
        // Add new social icon
        $('#add-social').on('click', function() {
            let socialCount = $('.social-row').length;
            let newIndex = socialCount;
            
            let newSocial = `
                <div class="social-row mb-3 p-3 border rounded">
                    <div class="form-row">
                        <div class="col-md-3">
                            <label>{{ __('Platform') }}</label>
                            <select name="social_icons[${newIndex}][platform]" class="form-control">
                                <option value="Twitter">{{ __('Twitter') }}</option>
                                <option value="Facebook">{{ __('Facebook') }}</option>
                                <option value="Instagram">{{ __('Instagram') }}</option>
                                <option value="YouTube">{{ __('YouTube') }}</option>
                                <option value="Discord">{{ __('Discord') }}</option>
                                <option value="LinkedIn">{{ __('LinkedIn') }}</option>
                                <option value="Twitch">{{ __('Twitch') }}</option>
                                <option value="TikTok">{{ __('TikTok') }}</option>
                                <option value="Other">{{ __('Other') }}</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>{{ __('Icon') }}</label>
                            <select name="social_icons[${newIndex}][icon]" class="form-control">
                                <option value="fab fa-twitter">{{ __('Twitter') }}</option>
                                <option value="fab fa-facebook-f">{{ __('Facebook') }}</option>
                                <option value="fab fa-instagram">{{ __('Instagram') }}</option>
                                <option value="fab fa-youtube">{{ __('YouTube') }}</option>
                                <option value="fab fa-discord">{{ __('Discord') }}</option>
                                <option value="fab fa-linkedin-in">{{ __('LinkedIn') }}</option>
                                <option value="fab fa-twitch">{{ __('Twitch') }}</option>
                                <option value="fab fa-tiktok">{{ __('TikTok') }}</option>
                                <option value="fas fa-link">{{ __('Link') }}</option>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label>{{ __('URL') }}</label>
                            <input type="url" name="social_icons[${newIndex}][url]" class="form-control" value="">
                        </div>
                        <div class="col-md-1 d-flex align-items-end">
                            <button type="button" class="btn btn-danger remove-social">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `;
            
            $('#social-icons-container').append(newSocial);
        });
        
        // Remove social icon
        $(document).on('click', '.remove-social', function() {
            if (!$(this).prop('disabled')) {
                $(this).closest('.social-row').remove();
                
                // Re-index the remaining social icons
                $('.social-row').each(function(index) {
                    $(this).find('select[name^="social_icons"][name$="[platform]"]').attr('name', `social_icons[${index}][platform]`);
                    $(this).find('select[name^="social_icons"][name$="[icon]"]').attr('name', `social_icons[${index}][icon]`);
                    $(this).find('input[name^="social_icons"][name$="[url]"]').attr('name', `social_icons[${index}][url]`);
                });
            }
        });
    });
</script>
@endpush 