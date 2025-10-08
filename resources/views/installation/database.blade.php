@extends('installation.layout')

@section('title', 'Database Configuration')
@section('description', 'Configure your database connection')

@section('content')
    <div class="mb-4">
        <h4 class="mb-3">Database Configuration</h4>
        <p>Configure your database connection settings. These credentials will be used to connect to your database.</p>
    </div>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <form action="{{ route('installation.database.setup') }}" method="POST">
        @csrf
        
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent py-3">
                <h5 class="mb-0">MySQL Database Connection</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="db_host" class="form-label">Database Host</label>
                    <input type="text" class="form-control {{ $errors->has('db_host') ? 'is-invalid' : '' }}" id="db_host" name="db_host" value="{{ old('db_host', '127.0.0.1') }}" required>
                    @if($errors->has('db_host'))
                        <div class="invalid-feedback">{{ $errors->first('db_host') }}</div>
                    @endif
                    <div class="form-text">The hostname of your database server (usually 'localhost' or '127.0.0.1')</div>
                </div>
                
                <div class="mb-3">
                    <label for="db_port" class="form-label">Database Port</label>
                    <input type="number" class="form-control {{ $errors->has('db_port') ? 'is-invalid' : '' }}" id="db_port" name="db_port" value="{{ old('db_port', '3306') }}" required>
                    @if($errors->has('db_port'))
                        <div class="invalid-feedback">{{ $errors->first('db_port') }}</div>
                    @endif
                    <div class="form-text">The port number to connect to your database server (default: 3306)</div>
                </div>
                
                <div class="mb-3">
                    <label for="db_name" class="form-label">Database Name</label>
                    <input type="text" class="form-control {{ $errors->has('db_name') ? 'is-invalid' : '' }}" id="db_name" name="db_name" value="{{ old('db_name') }}" required>
                    @if($errors->has('db_name'))
                        <div class="invalid-feedback">{{ $errors->first('db_name') }}</div>
                    @endif
                    <div class="form-text">The name of the database you want to use</div>
                </div>
                
                <div class="mb-3">
                    <label for="db_username" class="form-label">Database Username</label>
                    <input type="text" class="form-control {{ $errors->has('db_username') ? 'is-invalid' : '' }}" id="db_username" name="db_username" value="{{ old('db_username') }}" required>
                    @if($errors->has('db_username'))
                        <div class="invalid-feedback">{{ $errors->first('db_username') }}</div>
                    @endif
                    <div class="form-text">The username to access your database</div>
                </div>
                
                <div class="mb-3">
                    <label for="db_password" class="form-label">Database Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control {{ $errors->has('db_password') ? 'is-invalid' : '' }}" id="db_password" name="db_password" value="{{ old('db_password') }}">
                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    @if($errors->has('db_password'))
                        <div class="invalid-feedback d-block">{{ $errors->first('db_password') }}</div>
                    @endif
                    <div class="form-text">The password to access your database</div>
                </div>
                 <div class="mb-3">
                    <label for="db_password" class="form-label">Envato Purchase Code</label>
                    <div class="input-group">
                        <input type="text" class="form-control {{ $errors->has('purchase_code') ? 'is-invalid' : '' }}" id="purchase_code" name="purchase_code" value="{{ old('purchase_code') }}" required>
                        
                    </div>
                    @if($errors->has('purchase_code'))
                        <div class="invalid-feedback d-block">{{ $errors->first('purchase_code') }}</div>
                    @endif
                    <div class="form-text">Envato Purchase Code</div>
                </div>
            </div>
        </div>
        
        <div class="alert alert-info">
            <div class="d-flex">
                <div class="me-3">
                    <i class="fas fa-lightbulb fa-2x"></i>
                </div>
                <div>
                    <h5 class="alert-heading">Database Preparation</h5>
                    <p class="mb-0">Make sure you have created an empty database before proceeding. The installer will set up all the necessary tables.</p>
                </div>
            </div>
        </div>
        
        <div class="text-end mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-database me-1"></i> Test Connection & Continue
            </button>
        </div>
    </form>
@endsection

@section('footer')
    <a href="{{ route('installation.environment') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Back
    </a>
    <div></div>
@endsection

@section('scripts')
<script>
    // Toggle password visibility
    document.addEventListener('DOMContentLoaded', function() {
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('db_password');
        
        togglePassword.addEventListener('click', function () {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            
            // Toggle icon
            this.querySelector('i').classList.toggle('fa-eye');
            this.querySelector('i').classList.toggle('fa-eye-slash');
        });
    });
</script>
@endsection 