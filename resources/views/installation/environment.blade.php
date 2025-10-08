@extends('installation.layout')

@section('title', 'Environment Configuration')
@section('description', 'Configure your application environment')

@section('content')
    <div class="mb-4">
        <h4 class="mb-3">Environment Configuration</h4>
        <p>Configure your application's basic environment settings. These values will be written to your .env file.</p>
    </div>
    
    <form action="{{ route('installation.environment.save') }}" method="POST">
        @csrf
        
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent py-3">
                <h5 class="mb-0">Basic Settings</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="app_name" class="form-label">Application Name</label>
                        <input type="text" class="form-control {{ $errors->has('app_name') ? 'is-invalid' : '' }}" id="app_name" name="app_name" value="{{ old('app_name', 'Bracktix') }}" required>
                        @if($errors->has('app_name'))
                            <div class="invalid-feedback">{{ $errors->first('app_name') }}</div>
                        @endif
                        <div class="form-text">The name of your application</div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="app_url" class="form-label">Application URL</label>
                        <input type="url" class="form-control {{ $errors->has('app_url') ? 'is-invalid' : '' }}" id="app_url" name="app_url" value="{{ old('app_url', url('/')) }}" required>
                        @if($errors->has('app_url'))
                            <div class="invalid-feedback">{{ $errors->first('app_url') }}</div>
                        @endif
                        <div class="form-text">The URL where your application will be accessed</div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent py-3">
                <h5 class="mb-0">Application Environment</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="app_environment" class="form-label">Environment</label>
                        <select class="form-select {{ $errors->has('app_environment') ? 'is-invalid' : '' }}" id="app_environment" name="app_environment" required>
                            <option value="local" {{ old('app_environment') == 'local' ? 'selected' : '' }}>Local Development</option>
                            <option value="development" {{ old('app_environment') == 'development' ? 'selected' : '' }}>Development</option>
                            <option value="testing" {{ old('app_environment') == 'testing' ? 'selected' : '' }}>Testing</option>
                            <option value="production" {{ old('app_environment') == 'production' ? 'selected' : '' }}>Production</option>
                        </select>
                        @if($errors->has('app_environment'))
                            <div class="invalid-feedback">{{ $errors->first('app_environment') }}</div>
                        @endif
                        <div class="form-text">Your application environment affects error display and other behaviors</div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Debug Mode</label>
                        <div class="mt-2">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="app_debug" id="app_debug_true" value="true" {{ old('app_debug', 'true') == 'true' ? 'checked' : '' }}>
                                <label class="form-check-label" for="app_debug_true">Enabled</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="app_debug" id="app_debug_false" value="false" {{ old('app_debug') == 'false' ? 'checked' : '' }}>
                                <label class="form-check-label" for="app_debug_false">Disabled</label>
                            </div>
                        </div>
                        @if($errors->has('app_debug'))
                            <div class="invalid-feedback d-block">{{ $errors->first('app_debug') }}</div>
                        @endif
                        <div class="form-text">
                            Debug mode should be disabled in production
                            <i class="fas fa-info-circle" data-bs-toggle="tooltip" title="When enabled, detailed error messages will be shown. Disable in production for security reasons."></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="alert alert-warning">
            <div class="d-flex">
                <div class="me-3">
                    <i class="fas fa-info-circle fa-2x"></i>
                </div>
                <div>
                    <h5 class="alert-heading">Important Note</h5>
                    <p class="mb-0">For production environments, it's recommended to set <strong>Environment</strong> to "production" and <strong>Debug Mode</strong> to "Disabled" for security reasons.</p>
                </div>
            </div>
        </div>
        
        <div class="text-end mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-1"></i> Save Configuration
            </button>
        </div>
    </form>
@endsection

@section('footer')
    <a href="{{ route('installation.permissions') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Back
    </a>
    <div></div>
@endsection

@section('scripts')
<script>
    // Initialize tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
    });
</script>
@endsection 