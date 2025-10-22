@extends('installation.layout')

@section('title', 'Welcome to AI ESPORTS MASTERCUP')
@section('description', 'Advanced ticketing and event management system')

@section('content')
    <div class="text-center mb-5">
        <div class="welcome-icon">
            <i class="fas fa-rocket"></i>
        </div>
<h2 class="mb-3">Welcome to AI ESPORTS MASTERCUP Installer</h2>
<p class="lead">Thank you for choosing AI ESPORTS MASTERCUP - the ultimate esports tournament platform!</p>
        <p class="mb-4">This wizard will guide you through the installation process. Before we begin, please make sure you have:</p>
    </div>
    
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-server text-primary me-2"></i> Server Requirements</h5>
                    <ul class="list-unstyled mt-3">
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> PHP version 8.2 or higher</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> MySQL version 5.7 or higher</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> PHP extensions: PDO, Mbstring, etc.</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Allow URL fopen enabled</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-file-alt text-primary me-2"></i> Required Information</h5>
                    <ul class="list-unstyled mt-3">
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Database credentials (host, name, user, password)</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Admin account details to set up</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Directory write permissions</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Basic site configuration</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <div class="alert alert-info">
        <div class="d-flex">
            <div class="me-3">
                <i class="fas fa-info-circle fa-2x"></i>
            </div>
            <div>
                <h5 class="alert-heading">Important Information</h5>
<p class="mb-0">This installation will set up your AI ESPORTS MASTERCUP application with all necessary tables and initial data. Make sure your server meets all requirements before proceeding.</p>
            </div>
        </div>
    </div>
@endsection

@section('footer')
    <div></div>
    <a href="{{ route('installation.requirements') }}" class="btn btn-primary">
        <i class="fas fa-arrow-right me-1"></i> Get Started
    </a>
@endsection