@extends('installation.layout')

@section('title', 'Installation Complete')
@section('description', 'Your application has been successfully installed')

@section('content')
    <div class="text-center mb-5">
        <div class="success-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        
        <h2 class="mb-3">Congratulations!</h2>
<p class="lead mb-4">AI ESPORTS MASTERCUP has been successfully installed on your server.</p>
        
        <div class="alert alert-success mb-4">
            <div class="d-flex">
                <div class="me-3">
                    <i class="fas fa-info-circle fa-2x"></i>
                </div>
                <div class="text-start">
                    <h5 class="alert-heading">Installation Details</h5>
                    <p class="mb-0">Your admin account has been created and all database tables have been set up. You can now start using your application.</p>
                </div>
            </div>
        </div>
        
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center py-4">
                        <i class="fas fa-tachometer-alt text-primary mb-3 fa-3x"></i>
                        <h5 class="card-title">Admin Dashboard</h5>
                        <p class="card-text mb-3">Access your admin panel to manage your application</p>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">
                            <i class="fas fa-sign-in-alt me-1"></i> Go to Admin Panel
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center py-4">
                        <i class="fas fa-globe text-primary mb-3 fa-3x"></i>
                        <h5 class="card-title">Your Website</h5>
                        <p class="card-text mb-3">Visit your newly installed website frontend</p>
                        <a href="{{ url('/') }}" class="btn btn-outline-primary">
                            <i class="fas fa-home me-1"></i> Go to Homepage
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="alert alert-warning">
            <h5 class="alert-heading">Important Security Notice</h5>
            <p class="mb-0">For security reasons, the installer will be disabled now that installation is complete. If you need to run the installer again, you'll need to reset the <code>IS_INSTALLED</code> value in your <code>.env</code> file.</p>
        </div>
    </div>
@endsection