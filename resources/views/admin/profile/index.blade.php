@extends('layouts.master')

@section('title')
    {{__('User Profile')}}
@endsection

@php
    $user = auth()->user();
@endphp

@section('main_content')
<div class="erp-state-overview-section">
    <div class="container-fluid">
        <div class="row">
            <!-- Profile Card -->
            <div class="col-lg-4">
                <div class="erp-dashboard-profile card">
                    <div class="profile-bg position-relative">
                        <img src="{{ asset('assets/images/profile/cover-photo.jpg') }}" alt="profile-bg" class="w-100" style="height: 200px; object-fit: cover;">
                        <div class="profile-actions position-absolute top-0 end-0 p-3">
                            <button type="button" class="btn btn-light btn-sm" onclick="document.getElementById('cover_photo').click()">
                                <i class="fas fa-camera"></i>
                            </button>
                            <input type="file" id="cover_photo" class="d-none" accept="image/*">
                        </div>
                    </div>
                    <div class="profile-img position-relative">
                        <img id="profile_picture" src="{{ asset(Auth::user()->image ?? 'assets/images/profile/profile-img.png') }}" 
                             alt="user avatar" class="rounded-circle border border-4 border-white shadow-sm"
                             style="width: 150px; height: 150px; object-fit: cover;">
                        <div class="profile-img-actions position-absolute bottom-0 end-0">
                            <button type="button" class="btn btn-primary btn-sm rounded-circle" onclick="document.getElementById('upload').click()">
                                <i class="fas fa-camera"></i>
                            </button>
                        </div>
                    </div>
                    <div class="profile-details card-body text-center">
                        <h4 class="mb-3">{{ ucwords($user->name) }}</h4>
                        <div class="profile-info">
                            <p class="mb-2"><i class="fas fa-envelope me-2"></i>{{ $user->email }}</p>
                            <p class="mb-2"><i class="fas fa-calendar me-2"></i>{{ formatted_date($user->created_at) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Profile Update Form -->
            <div class="col-lg-8">
                <div class="erp-dashboard-profile-section card">
                    <div class="card-header bg-transparent border-0">
                        <h4 class="mb-0">{{__('Update Profile')}}</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.profiles.update',$user->id) }}" method="post" enctype="multipart/form-data" class="ajaxform_instant_reload" id="profileForm">
                            @csrf
                            @method('put')
                            
                            <div class="row g-4">
                                <!-- First Name -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">{{__('First Name')}} <span class="text-danger">*</span></label>
                                        <input type="text" name="first_name" value="{{ $user->first_name }}" 
                                               class="form-control @error('first_name') is-invalid @enderror" 
                                               placeholder="{{ __('Enter Your First Name') }}" required>
                                        @error('first_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Last Name -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">{{__('Last Name')}} <span class="text-danger">*</span></label>
                                        <input type="text" name="last_name" value="{{ $user->last_name }}" 
                                               class="form-control @error('last_name') is-invalid @enderror" 
                                               placeholder="{{ __('Enter Your Last Name') }}" required>
                                        @error('last_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Email -->
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="form-label">{{__('Email')}} <span class="text-danger">*</span></label>
                                        <input type="email" name="email" value="{{ $user->email }}" 
                                               class="form-control @error('email') is-invalid @enderror" 
                                               placeholder="{{ __('Enter Your Email') }}" required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Profile Picture -->
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="form-label">{{__('Profile Picture')}}</label>
                                        <div class="custom-file-upload">
                                            <input type="file" name="image" id="upload" 
                                                   class="form-control d-none @error('image') is-invalid @enderror" 
                                                   accept="image/*" onchange="previewImage(this)">
                                            <button type="button" class="btn btn-outline-primary w-100" id="profileUploadBtn">
                                                <i class="fas fa-upload me-2"></i>Choose File
                                            </button>
                                            <small class="text-muted mt-1 d-block" id="profileFileName">No file selected</small>
                                        </div>
                                        @error('image')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="text-muted">Allowed formats: JPG, PNG, GIF. Max size: 2MB</small>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <hr class="my-4">
                                    <h5 class="mb-3">{{__('Change Password')}}</h5>
                                </div>

                                <!-- Current Password -->
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="form-label">{{__('Current Password')}}</label>
                                        <div class="input-group">
                                            <input type="password" name="current_password" 
                                                   class="form-control @error('current_password') is-invalid @enderror" 
                                                   placeholder="{{ __('Enter Your Current Password') }}">
                                            <button class="btn btn-outline-secondary toggle-password" type="button">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                        @error('current_password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- New Password -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">{{__('New Password')}}</label>
                                        <div class="input-group">
                                            <input type="password" name="password" 
                                                   class="form-control @error('password') is-invalid @enderror" 
                                                   placeholder="{{ __('Enter New Password') }}">
                                            <button class="btn btn-outline-secondary toggle-password" type="button">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Confirm Password -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">{{__('Confirm Password')}}</label>
                                        <div class="input-group">
                                            <input type="password" name="password_confirmation" 
                                                   class="form-control" 
                                                   placeholder="{{ __('Confirm New Password') }}">
                                            <button class="btn btn-outline-secondary toggle-password" type="button">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="col-12 text-end mt-4">
                                    <button type="submit" class="btn btn-primary px-4">
                                        <i class="fas fa-save me-2"></i>{{__('Save Changes')}}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Profile image preview and upload
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('profile_picture').src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
        
        // Update file name display
        const file = input.files[0];
        document.getElementById('profileFileName').textContent = file.name;
        document.getElementById('profileUploadBtn').innerHTML = '<i class="fas fa-check me-2"></i>File Selected';
        document.getElementById('profileUploadBtn').classList.remove('btn-outline-primary');
        document.getElementById('profileUploadBtn').classList.add('btn-success');
        
        // Upload the image immediately after preview
        uploadPhoto(input.files[0], 'profile');
    }
}

// Custom File Upload Handler
document.getElementById('profileUploadBtn').addEventListener('click', function() {
    document.getElementById('upload').click();
});

document.getElementById('upload').addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
        document.getElementById('profileFileName').textContent = file.name;
        document.getElementById('profileUploadBtn').innerHTML = '<i class="fas fa-check me-2"></i>File Selected';
        document.getElementById('profileUploadBtn').classList.remove('btn-outline-primary');
        document.getElementById('profileUploadBtn').classList.add('btn-success');
    } else {
        document.getElementById('profileFileName').textContent = 'No file selected';
        document.getElementById('profileUploadBtn').innerHTML = '<i class="fas fa-upload me-2"></i>Choose File';
        document.getElementById('profileUploadBtn').classList.remove('btn-success');
        document.getElementById('profileUploadBtn').classList.add('btn-outline-primary');
    }
});

// Cover photo upload handler
document.getElementById('cover_photo').addEventListener('change', function() {
    if (this.files && this.files[0]) {
        uploadPhoto(this.files[0], 'cover');
    }
});

// New simplified upload function
function uploadPhoto(file, type) {
    const formData = new FormData();
    formData.append('photo', file);
    formData.append('type', type);
    formData.append('_token', '{{ csrf_token() }}');

    // Show loading message
    toastr.info('Uploading image...', 'Uploading');

    fetch('{{ route("admin.profiles.upload-photo") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            toastr.success(data.message, 'Success');
            
            // Update the displayed image immediately
            if (type === 'profile' && data.image_url) {
                const profileImg = document.getElementById('profile_picture');
                if (profileImg) {
                    profileImg.src = data.image_url;
                    // Force image reload by adding timestamp
                    profileImg.src = data.image_url + '?t=' + new Date().getTime();
                }
            }
            
            // Refresh page after a short delay to show all updates
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            toastr.error(data.message || 'Image upload failed!', 'Error');
        }
    })
    .catch(error => {
        console.error('Upload error:', error);
        toastr.error('Network error, please try again!', 'Error');
    });
}

// Toggle password visibility
document.querySelectorAll('.toggle-password').forEach(button => {
    button.addEventListener('click', function() {
        const input = this.previousElementSibling;
        const icon = this.querySelector('i');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    });
});

// Form validation
document.getElementById('profileForm').addEventListener('submit', function(e) {
    const password = document.querySelector('input[name="password"]');
    const confirmPassword = document.querySelector('input[name="password_confirmation"]');
    const currentPassword = document.querySelector('input[name="current_password"]');

    if (password.value || confirmPassword.value || currentPassword.value) {
        if (!currentPassword.value) {
            e.preventDefault();
            alert('Please enter your current password to change it.');
            return;
        }
        if (password.value !== confirmPassword.value) {
            e.preventDefault();
            alert('New password and confirm password do not match.');
            return;
        }
    }
});
</script>
@endpush

@push('styles')
<style>
.erp-dashboard-profile {
    border: none;
    box-shadow: 0 0 20px rgba(0,0,0,0.1);
    border-radius: 15px;
    overflow: hidden;
}

.profile-bg {
    position: relative;
    overflow: hidden;
}

.profile-img {
    margin-top: -75px;
    text-align: center;
    position: relative;
}

.profile-img img {
    border: 4px solid #fff;
    box-shadow: 0 0 20px rgba(0,0,0,0.1);
}

.profile-img-actions {
    transform: translate(-50%, -50%);
}

.form-label {
    font-weight: 500;
    color: #2c3e50;
}

.form-control {
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    padding: 0.75rem 1rem;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.btn-primary {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    border: none;
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
}

.invalid-feedback {
    font-size: 0.875rem;
    margin-top: 0.25rem;
}

.toggle-password {
    border-top-right-radius: 8px;
    border-bottom-right-radius: 8px;
}

.profile-info {
    color: #64748b;
}

.profile-info i {
    width: 20px;
    color: #3b82f6;
}
</style>
@endpush
@endsection
