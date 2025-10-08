@extends('installation.layout')

@section('title', 'Directory Permissions')
@section('description', 'Checking if required directories are writable')

@section('content')
    <div class="mb-4">
        <h4 class="mb-3">Directory Permissions</h4>
        <p>The following directories need to be writable by the web server:</p>
    </div>
    
    <div class="card border-0 shadow-sm mb-4">
        <div class="list-group list-group-flush">
            <div class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0"><code>storage/</code> Directory</h6>
                    <small class="text-muted">Stores logs, cache and user uploaded files</small>
                </div>
                <div>
                    @if($permissions['storage'])
                        <i class="fas fa-check-circle text-success fs-5"></i>
                    @else
                        <i class="fas fa-times-circle text-danger fs-5"></i>
                    @endif
                </div>
            </div>
            
            <div class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0"><code>bootstrap/cache/</code> Directory</h6>
                    <small class="text-muted">Stores framework bootstrap cache files</small>
                </div>
                <div>
                    @if($permissions['bootstrap/cache'])
                        <i class="fas fa-check-circle text-success fs-5"></i>
                    @else
                        <i class="fas fa-times-circle text-danger fs-5"></i>
                    @endif
                </div>
            </div>
            
            <div class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0"><code>.env</code> File</h6>
                    <small class="text-muted">Stores environment configuration</small>
                </div>
                <div>
                    @if($permissions['.env'])
                        <i class="fas fa-check-circle text-success fs-5"></i>
                    @else
                        <i class="fas fa-times-circle text-danger fs-5"></i>
                    @endif
                </div>
            </div>
            
            <div class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0"><code>public/</code> Directory</h6>
                    <small class="text-muted">Stores publicly accessible files</small>
                </div>
                <div>
                    @if($permissions['public'])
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
            <div class="d-flex">
                <div class="me-3">
                    <i class="fas fa-exclamation-triangle fa-2x"></i>
                </div>
                <div>
                    <h5 class="alert-heading">Permission Issues Detected</h5>
                    <p class="mb-0">Some directories don't have the proper permissions. Please set the correct permissions before proceeding.</p>
                    <div class="mt-3">
                        <strong>Quick Fix:</strong>
                        <pre class="bg-light p-2 mt-2 rounded"><code>chmod -R 755 storage bootstrap/cache public
chmod 644 .env</code></pre>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-success">
            <div class="d-flex">
                <div class="me-3">
                    <i class="fas fa-check-circle fa-2x"></i>
                </div>
                <div>
                    <h5 class="alert-heading">All Permissions Correct</h5>
                    <p class="mb-0">Great! All directories have the correct permissions.</p>
                </div>
            </div>
        </div>
    @endif
@endsection

@section('footer')
    <a href="{{ route('installation.requirements') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Back
    </a>
    
    @if($canProceed)
        <a href="{{ route('installation.environment') }}" class="btn btn-primary">
            Next <i class="fas fa-arrow-right ms-1"></i>
        </a>
    @else
        <button class="btn btn-primary" disabled>
            Next <i class="fas fa-arrow-right ms-1"></i>
        </button>
    @endif
@endsection 