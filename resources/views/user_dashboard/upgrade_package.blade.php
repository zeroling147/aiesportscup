@extends('layouts.userdashbaord')

@section('title', __('Upgrade Your Package'))

@section('extralibrary_css')
    <link rel="stylesheet" href="{{ asset('assets_dashboard/css/summernote.min.css') }}">
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.css">
@endsection

@section('extralibrary_js')
    <script src="{{ asset('assets_dashboard/js/zangdar.min.js') }}"></script>
    <script src="{{ asset('assets_dashboard/js/summernote.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/@betaweb/formr@1.0.0/dist/formr.min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.js"></script>
@endsection

@section('main_content')
    <div class="container-fluid user-dashboard-container">
        <!-- Page Header -->
        <div class="welcome-section mb-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2>{{ __('Upgrade Your Package') }}</h2>
                    <p class="text-muted">{{ __('Explore and choose a plan that fits your needs.') }}</p>
                </div>
                <div class="col-md-4 text-end">
                  
                </div>
            </div>
        </div>

        <!-- Upgrade Message Card -->
        <div class="row">
            <div class="col-md-12">
                <div class="dashboard-card">
                    <div class="dashboard-card-header">
                        <h5><i class="fas fa-arrow-up me-2"></i>{{ __('Upgrade Prompt') }}</h5>
                    </div>
                    <div class="dashboard-card-body">
                        <p>{{ $message }}</p>
                        <a href="{{ route('dashboard.plans') }}" class="btn btn-primary">
                            <i class="fas fa-list-alt me-1"></i> {{ __('View Plans') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('extraJs')
    <script>
        document.getElementById('currentDate').textContent = new Date().toLocaleDateString('en-US', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });

        $(document).ready(function () {
            $('textarea').summernote({
                placeholder: 'Enter Details here',
                tabsize: 2,
                height: 120,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'underline', 'clear']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ]
            });

            $('input.starttime').timepicker({});

            $('#isReward').change(function () {
                $('#prizeFields').slideToggle(this.checked);
            });
        });
    </script>
@endsection
