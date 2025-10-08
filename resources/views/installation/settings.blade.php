@extends('installation.layout')

@section('title', 'Application Settings')
@section('description', 'Configure your application settings')

@section('content')
    <div class="mb-4">
        <h4 class="mb-3">Application Settings</h4>
        <p>You're almost done! Now let's configure your application settings and create your admin account.</p>
    </div>
    
    <form action="{{ route('installation.settings.save') }}" method="POST">
        @csrf
        
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent py-3">
                <h5 class="mb-0">Site Settings</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="app_name" class="form-label">Site Name</label>
                        <input type="text" class="form-control @error('app_name') is-invalid @enderror" id="app_name" name="app_name" value="{{ old('app_name', 'Bracktix') }}" required>
                        @error('app_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="app_url" class="form-label">Site URL</label>
                        <input type="url" class="form-control @error('app_url') is-invalid @enderror" id="app_url" name="app_url" value="{{ old('app_url', url('/')) }}" required>
                        @error('app_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent py-3">
                <h5 class="mb-0">Admin Account</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="admin_name" class="form-label">Full Name</label>
                    <input type="text" class="form-control {{ $errors->has('admin_name') ? 'is-invalid' : '' }}" id="admin_name" name="admin_name" value="{{ old('admin_name') }}" required>
                    @if($errors->has('admin_name'))
                        <div class="invalid-feedback">{{ $errors->first('admin_name') }}</div>
                    @endif
                </div>
                
                <div class="mb-3">
                    <label for="admin_email" class="form-label">Email Address</label>
                    <input type="email" class="form-control {{ $errors->has('admin_email') ? 'is-invalid' : '' }}" id="admin_email" name="admin_email" value="{{ old('admin_email') }}" required>
                    @if($errors->has('admin_email'))
                        <div class="invalid-feedback">{{ $errors->first('admin_email') }}</div>
                    @endif
                    <div class="form-text">This email will be used for login and system notifications</div>
                </div>
                
                <div class="mb-3">
                    <label for="admin_password" class="form-label">Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control {{ $errors->has('admin_password') ? 'is-invalid' : '' }}" id="admin_password" name="admin_password" required>
                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    @if($errors->has('admin_password'))
                        <div class="invalid-feedback d-block">{{ $errors->first('admin_password') }}</div>
                    @endif
                    <div class="form-text">Use at least 8 characters with a mix of letters, numbers & symbols</div>
                </div>
                
                <div class="mb-3">
                    <label for="admin_password_confirmation" class="form-label">Confirm Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control {{ $errors->has('admin_password_confirmation') ? 'is-invalid' : '' }}" id="admin_password_confirmation" name="admin_password_confirmation" required>
                        <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    @if($errors->has('admin_password_confirmation'))
                        <div class="invalid-feedback d-block">{{ $errors->first('admin_password_confirmation') }}</div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="alert alert-info">
            <div class="d-flex">
                <div class="me-3">
                    <i class="fas fa-shield-alt fa-2x"></i>
                </div>
                <div>
                    <h5 class="alert-heading">Security Notice</h5>
                    <p class="mb-0">This admin account will have full access to your application. Please use a strong, unique password and keep it safe.</p>
                </div>
            </div>
        </div>
        
        <div class="text-end mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-cog me-1"></i> Save Settings & Complete Installation
            </button>
        </div>
    </form>
@endsection

@section('footer')
    <a href="{{ route('installation.import') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Back
    </a>
    <div></div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('admin_password');
        
        togglePassword.addEventListener('click', function () {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            
            // Toggle icon
            this.querySelector('i').classList.toggle('fa-eye');
            this.querySelector('i').classList.toggle('fa-eye-slash');
        });
        
        // Toggle confirm password visibility
        const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
        const confirmPassword = document.getElementById('admin_password_confirmation');
        
        toggleConfirmPassword.addEventListener('click', function () {
            const type = confirmPassword.getAttribute('type') === 'password' ? 'text' : 'password';
            confirmPassword.setAttribute('type', type);
            
            // Toggle icon
            this.querySelector('i').classList.toggle('fa-eye');
            this.querySelector('i').classList.toggle('fa-eye-slash');
        });
        
        // Password confirmation validation
        const form = document.querySelector('form');
        form.addEventListener('submit', function(event) {
            if (password.value !== confirmPassword.value) {
                event.preventDefault();
                alert('Passwords do not match!');
            }
        });
    });
</script>
@endsection 