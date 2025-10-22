@extends('installation.layout')

@section('title', 'System Requirements')
@section('description', 'Checking if your server meets the requirements')

@section('content')
    <div class="mb-4">
        <h4 class="mb-3">System Requirements</h4>
<p>Your server needs to meet the following requirements to run AI ESPORTS MASTERCUP properly:</p>
    </div>
    
    <div class="card border-0 shadow-sm mb-4">
        <div class="list-group list-group-flush">
            <div class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">PHP Version</h6>
                    <small class="text-muted">Required: 8.2.0 or higher</small>
                </div>
                @php
                    $phpVersion = phpversion();
                @endphp
                <div>
                    <span class="badge bg-{{ $requirements['php'] ? 'success' : 'danger' }} rounded-pill">
                        {{ $phpVersion }}
                    </span>
                </div>
            </div>
            
            <div class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">PDO Extension</h6>
                    <small class="text-muted">Required for database connections</small>
                </div>
                <div>
                    @if($requirements['pdo'])
                        <i class="fas fa-check-circle text-success fs-5"></i>
                    @else
                        <i class="fas fa-times-circle text-danger fs-5"></i>
                    @endif
                </div>
            </div>
            
            <div class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">Mbstring Extension</h6>
                    <small class="text-muted">Required for string manipulation</small>
                </div>
                <div>
                    @if($requirements['mbstring'])
                        <i class="fas fa-check-circle text-success fs-5"></i>
                    @else
                        <i class="fas fa-times-circle text-danger fs-5"></i>
                    @endif
                </div>
            </div>
            
            <div class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">Tokenizer Extension</h6>
                    <small class="text-muted">Required for processing source code</small>
                </div>
                <div>
                    @if($requirements['tokenizer'])
                        <i class="fas fa-check-circle text-success fs-5"></i>
                    @else
                        <i class="fas fa-times-circle text-danger fs-5"></i>
                    @endif
                </div>
            </div>
            
            <div class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">XML Extension</h6>
                    <small class="text-muted">Required for XML processing</small>
                </div>
                <div>
                    @if($requirements['xml'])
                        <i class="fas fa-check-circle text-success fs-5"></i>
                    @else
                        <i class="fas fa-times-circle text-danger fs-5"></i>
                    @endif
                </div>
            </div>
            
            <div class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">cURL Extension</h6>
                    <small class="text-muted">Required for making HTTP requests</small>
                </div>
                <div>
                    @if($requirements['curl'])
                        <i class="fas fa-check-circle text-success fs-5"></i>
                    @else
                        <i class="fas fa-times-circle text-danger fs-5"></i>
                    @endif
                </div>
            </div>
            
            <div class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">Zip Extension</h6>
                    <small class="text-muted">Required for file compression</small>
                </div>
                <div>
                    @if($requirements['zip'])
                        <i class="fas fa-check-circle text-success fs-5"></i>
                    @else
                        <i class="fas fa-times-circle text-danger fs-5"></i>
                    @endif
                </div>
            </div>
            
            <div class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">GD Extension</h6>
                    <small class="text-muted">Required for image processing</small>
                </div>
                <div>
                    @if($requirements['gd'])
                        <i class="fas fa-check-circle text-success fs-5"></i>
                    @else
                        <i class="fas fa-times-circle text-danger fs-5"></i>
                    @endif
                </div>
            </div>
            
            <div class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">Fileinfo Extension</h6>
                    <small class="text-muted">Required for file analysis</small>
                </div>
                <div>
                    @if($requirements['fileinfo'])
                        <i class="fas fa-check-circle text-success fs-5"></i>
                    @else
                        <i class="fas fa-times-circle text-danger fs-5"></i>
                    @endif
                </div>
            </div>
            
            <div class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">OpenSSL Extension</h6>
                    <small class="text-muted">Required for encryption</small>
                </div>
                <div>
                    @if($requirements['openssl'])
                        <i class="fas fa-check-circle text-success fs-5"></i>
                    @else
                        <i class="fas fa-times-circle text-danger fs-5"></i>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    @if(!$canProceed)
        <div class="alert alert-danger">
            <h5 class="alert-heading"><i class="fas fa-exclamation-triangle me-2"></i> System Requirements Not Met</h5>
<p>Your server does not meet all the requirements needed to install AI ESPORTS MASTERCUP. Please fix the issues marked in red and try again.</p>
        </div>
    @else
        <div class="alert alert-success">
            <h5 class="alert-heading"><i class="fas fa-check-circle me-2"></i> System Requirements Met</h5>
<p class="mb-0">Great! Your server meets all the requirements needed to install AI ESPORTS MASTERCUP. You can proceed to the next step.</p>
        </div>
    @endif
@endsection

@section('footer')
    <a href="{{ route('installation.welcome') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Back
    </a>
    
    @if($canProceed)
        <a href="{{ route('installation.permissions') }}" class="btn btn-primary">
            Next <i class="fas fa-arrow-right ms-1"></i>
        </a>
    @else
        <button class="btn btn-primary" disabled>
            Next <i class="fas fa-arrow-right ms-1"></i>
        </button>
    @endif
@endsection