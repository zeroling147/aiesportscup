@extends('layouts.master')

@section('title', __('Action Section Settings'))
sdsdsd
@section('main_content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>{{ __('Action Section Settings') }}</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard.index') }}">{{ __('Dashboard') }}</a></div>
                <div class="breadcrumb-item">{{ __('Action Section Settings') }}</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-md-4">
                    <!-- Settings Sidebar -->
                    @include('admin.settings.partials.settings-sidebar')
                </div>

                <div class="col-md-8">
                    <form action="{{ route('admin.actionSetting.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="card" id="settings-card">
                            <div class="card-header">
                                <h4>{{ __('Take the Action With You Section') }}</h4>
                            </div>
                            <div class="card-body">
                                <p class="text-muted">{{ __('Configure the mobile app promotion section of your homepage.') }}</p>
                                
                                <div class="form-group row align-items-center">
                                    <label for="title" class="form-control-label col-sm-3 text-md-right">{{ __('Section Title') }}</label>
                                    <div class="col-sm-6 col-md-9">
                                        <input type="text" name="title" class="form-control" id="title" value="{{ getvalue('action_section')['title'] ?? 'TAKE THE ACTION WITH YOU' }}">
                                    </div>
                                </div>
                                
                                <div class="form-group row align-items-center">
                                    <label for="description" class="form-control-label col-sm-3 text-md-right">{{ __('Section Description') }}</label>
                                    <div class="col-sm-6 col-md-9">
                                        <textarea name="description" class="form-control" id="description" rows="3">{{ getvalue('action_section')['description'] ?? 'Download the GameBracket mobile app to manage your tournaments, track live matches, and connect with the community on the go.' }}</textarea>
                                    </div>
                                </div>
                                
                                <div class="form-group row align-items-center">
                                    <label for="app_mockup" class="form-control-label col-sm-3 text-md-right">{{ __('App Mockup Image') }}</label>
                                    <div class="col-sm-6 col-md-9">
                                        <div class="custom-file">
                                            <input type="file" name="app_mockup" class="custom-file-input" id="app_mockup">
                                            <label class="custom-file-label" for="app_mockup">Choose File</label>
                                        </div>
                                        <small class="form-text text-muted">{{ __('Recommended size: 300x600px') }}</small>
                                        
                                        @if(!empty(getvalue('action_section')['app_mockup']))
                                        <div class="mt-3">
                                            <img src="{{ asset(getvalue('action_section')['app_mockup']) }}" alt="Current app mockup" class="img-thumbnail" style="max-height: 150px;">
                                        </div>
                                        @else
                                        <div class="mt-3">
                                            <img src="{{ asset('assets/images/mockup.png') }}" alt="Current app mockup" class="img-thumbnail" style="max-height: 150px;">
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="form-group row align-items-center">
                                    <label for="app_store_link" class="form-control-label col-sm-3 text-md-right">{{ __('App Store Link') }}</label>
                                    <div class="col-sm-6 col-md-9">
                                        <input type="url" name="app_store_link" class="form-control" id="app_store_link" value="{{ getvalue('action_section')['app_store_link'] ?? '#' }}">
                                    </div>
                                </div>
                                
                                <div class="form-group row align-items-center">
                                    <label for="app_store_image" class="form-control-label col-sm-3 text-md-right">{{ __('App Store Badge') }}</label>
                                    <div class="col-sm-6 col-md-9">
                                        <div class="custom-file">
                                            <input type="file" name="app_store_image" class="custom-file-input" id="app_store_image">
                                            <label class="custom-file-label" for="app_store_image">Choose File</label>
                                        </div>
                                        <small class="form-text text-muted">{{ __('Recommended format: SVG or PNG with transparent background') }}</small>
                                        
                                        @if(!empty(getvalue('action_section')['app_store_image']))
                                        <div class="mt-3">
                                            <img src="{{ asset(getvalue('action_section')['app_store_image']) }}" alt="Current App Store badge" class="img-thumbnail" style="max-height: 50px;">
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="form-group row align-items-center">
                                    <label for="play_store_link" class="form-control-label col-sm-3 text-md-right">{{ __('Play Store Link') }}</label>
                                    <div class="col-sm-6 col-md-9">
                                        <input type="url" name="play_store_link" class="form-control" id="play_store_link" value="{{ getvalue('action_section')['play_store_link'] ?? '#' }}">
                                    </div>
                                </div>
                                
                                <div class="form-group row align-items-center">
                                    <label for="play_store_image" class="form-control-label col-sm-3 text-md-right">{{ __('Play Store Badge') }}</label>
                                    <div class="col-sm-6 col-md-9">
                                        <div class="custom-file">
                                            <input type="file" name="play_store_image" class="custom-file-input" id="play_store_image">
                                            <label class="custom-file-label" for="play_store_image">Choose File</label>
                                        </div>
                                        <small class="form-text text-muted">{{ __('Recommended format: SVG or PNG with transparent background') }}</small>
                                        
                                        @if(!empty(getvalue('action_section')['play_store_image']))
                                        <div class="mt-3">
                                            <img src="{{ asset(getvalue('action_section')['play_store_image']) }}" alt="Current Play Store badge" class="img-thumbnail" style="max-height: 50px;">
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card-header mt-4">
                                <h4>{{ __('App Features') }}</h4>
                            </div>
                            <div class="card-body">
                                <p class="text-muted">{{ __('Add up to 4 features to highlight in the app section.') }}</p>
                                
                                <div id="features-container">
                                    @php
                                        $features = getvalue('action_section')['features'] ?? [
                                            ['icon' => 'fas fa-bell', 'text' => 'Real-time match notifications and results'],
                                            ['icon' => 'fas fa-gamepad', 'text' => 'Easily manage team registrations and schedules'],
                                            ['icon' => 'fas fa-chart-line', 'text' => 'Track live tournament statistics and leaderboards'],
                                            ['icon' => 'fas fa-video', 'text' => 'Watch match livestreams and highlights']
                                        ];
                                    @endphp
                                    
                                    @foreach($features as $index => $feature)
                                    <div class="feature-row mb-3 p-3 border rounded">
                                        <div class="form-row">
                                            <div class="col-md-3">
                                                <label>{{ __('Icon') }}</label>
                                                <select name="features[{{ $index }}][icon]" class="form-control">
                                                    <option value="fas fa-bell" {{ $feature['icon'] == 'fas fa-bell' ? 'selected' : '' }}>{{ __('Bell') }}</option>
                                                    <option value="fas fa-gamepad" {{ $feature['icon'] == 'fas fa-gamepad' ? 'selected' : '' }}>{{ __('Gamepad') }}</option>
                                                    <option value="fas fa-chart-line" {{ $feature['icon'] == 'fas fa-chart-line' ? 'selected' : '' }}>{{ __('Chart') }}</option>
                                                    <option value="fas fa-video" {{ $feature['icon'] == 'fas fa-video' ? 'selected' : '' }}>{{ __('Video') }}</option>
                                                    <option value="fas fa-trophy" {{ $feature['icon'] == 'fas fa-trophy' ? 'selected' : '' }}>{{ __('Trophy') }}</option>
                                                    <option value="fas fa-users" {{ $feature['icon'] == 'fas fa-users' ? 'selected' : '' }}>{{ __('Users') }}</option>
                                                    <option value="fas fa-mobile-alt" {{ $feature['icon'] == 'fas fa-mobile-alt' ? 'selected' : '' }}>{{ __('Mobile') }}</option>
                                                    <option value="fas fa-cog" {{ $feature['icon'] == 'fas fa-cog' ? 'selected' : '' }}>{{ __('Settings') }}</option>
                                                </select>
                                            </div>
                                            <div class="col-md-8">
                                                <label>{{ __('Text') }}</label>
                                                <input type="text" name="features[{{ $index }}][text]" class="form-control" value="{{ $feature['text'] }}">
                                            </div>
                                            <div class="col-md-1 d-flex align-items-end">
                                                <button type="button" class="btn btn-danger remove-feature" {{ $index < 2 ? 'disabled' : '' }}>
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                
                                <button type="button" id="add-feature" class="btn btn-primary btn-sm mt-2" {{ count($features) >= 4 ? 'disabled' : '' }}>
                                    <i class="fas fa-plus"></i> {{ __('Add Feature') }}
                                </button>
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
        // Handle file input display - Force English text
        $('.custom-file-input').on('change', function() {
            let fileName = $(this).val().split('\\').pop();
            if (fileName) {
                $(this).next('.custom-file-label').addClass("selected").html(fileName);
            } else {
                $(this).next('.custom-file-label').removeClass("selected").html('Choose File');
            }
        });
        
        // Force all file labels to show English text on page load
        $('.custom-file-label').each(function() {
            if (!$(this).hasClass('selected')) {
                $(this).html('Choose File');
            }
        });
        
        // Add new feature
        $('#add-feature').on('click', function() {
            let featuresCount = $('.feature-row').length;
            
            if (featuresCount < 4) {
                let newIndex = featuresCount;
                let newFeature = `
                    <div class="feature-row mb-3 p-3 border rounded">
                        <div class="form-row">
                            <div class="col-md-3">
                                <label>{{ __('Icon') }}</label>
                                <select name="features[${newIndex}][icon]" class="form-control">
                                    <option value="fas fa-bell">{{ __('Bell') }}</option>
                                    <option value="fas fa-gamepad">{{ __('Gamepad') }}</option>
                                    <option value="fas fa-chart-line">{{ __('Chart') }}</option>
                                    <option value="fas fa-video">{{ __('Video') }}</option>
                                    <option value="fas fa-trophy">{{ __('Trophy') }}</option>
                                    <option value="fas fa-users">{{ __('Users') }}</option>
                                    <option value="fas fa-mobile-alt">{{ __('Mobile') }}</option>
                                    <option value="fas fa-cog">{{ __('Settings') }}</option>
                                </select>
                            </div>
                            <div class="col-md-8">
                                <label>{{ __('Text') }}</label>
                                <input type="text" name="features[${newIndex}][text]" class="form-control" value="">
                            </div>
                            <div class="col-md-1 d-flex align-items-end">
                                <button type="button" class="btn btn-danger remove-feature">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                
                $('#features-container').append(newFeature);
                
                if (featuresCount + 1 >= 4) {
                    $('#add-feature').prop('disabled', true);
                }
            }
        });
        
        // Remove feature
        $(document).on('click', '.remove-feature', function() {
            if (!$(this).prop('disabled')) {
                $(this).closest('.feature-row').remove();
                
                // Re-index the remaining features
                $('.feature-row').each(function(index) {
                    $(this).find('select[name^="features"]').attr('name', `features[${index}][icon]`);
                    $(this).find('input[name^="features"]').attr('name', `features[${index}][text]`);
                });
                
                if ($('.feature-row').length < 4) {
                    $('#add-feature').prop('disabled', false);
                }
            }
        });
    });
</script>
@endpush