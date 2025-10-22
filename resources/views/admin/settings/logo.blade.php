@extends('layouts.master')

@section('title')
    {{ __('Logo & Favicon Settings') }}
@endsection

@section('main_content')
    <div class="erp-table-section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">{{ __('Logo & Favicon Settings') }}</h3>
                            <p class="text-sm mt-2">{{ __('Update your website logo and favicon to match your brand identity') }}</p>
                        </div>
                        <div class="card-body">
                            <form method="post" enctype="multipart/form-data" id="updatelogo" action="{{ route('admin.updateLogo') }}" class="ajax-form">
                                @csrf
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="site_logo" class="font-weight-bold">{{ __('Website Logo') }}</label>
                                            <p class="text-muted">{{ __('Recommended size: 200x60px, Max: 1MB, Format: PNG or SVG with transparency') }}</p>
                                            <div class="custom-file mt-2">
                                                <input type="file" name="site_logo" class="custom-file-input" id="site_logo">
                                                <label class="custom-file-label" for="site_logo">Choose File</label>
                                            </div>
                                        </div>
                                        <div class="current-logo mt-3">
                                            <label>{{ __('Current Logo') }}</label>
                                            <div class="p-3 bg-light rounded text-center">
                                                <img src="{{ getMedia(getvalue('site_logo')) }}" alt="{{ __('Website Logo') }}" class="img-fluid" style="max-height: 60px;">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="favicon" class="font-weight-bold">{{ __('Website Favicon') }}</label>
                                            <p class="text-muted">{{ __('Recommended size: 32x32px or 16x16px, Format: ICO, PNG') }}</p>
                                            <div class="custom-file mt-2">
                                                <input type="file" name="favicon" class="custom-file-input" id="favicon" accept="image/*">
                                                <label class="custom-file-label" for="favicon">Choose File</label>
                                            </div>
                                        </div>
                                        <div class="current-favicon mt-3">
                                            <label>{{ __('Current Favicon') }}</label>
                                            <div class="p-3 bg-light rounded text-center">
                                                <img src="{{ getMedia(getvalue('favicon')) }}" alt="{{ __('Favicon') }}" class="img-fluid" style="max-height: 32px;">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="admin_logo" class="font-weight-bold">{{ __('Admin Panel Logo') }}</label>
                                            <p class="text-muted">{{ __('Logo displayed in the admin dashboard') }}</p>
                                            <div class="custom-file mt-2">
                                                <input type="file" name="admin_logo" class="custom-file-input" id="admin_logo">
                                                <label class="custom-file-label" for="admin_logo">Choose File</label>
                                            </div>
                                        </div>
                                        <div class="current-logo mt-3">
                                            <label>{{ __('Current Admin Logo') }}</label>
                                            <div class="p-3 bg-light rounded text-center">
                                                <img src="{{ getMedia(getvalue('admin_logo')) }}" alt="{{ __('Admin Logo') }}" class="img-fluid" style="max-height: 60px;">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="mobile_logo" class="font-weight-bold">{{ __('Mobile Logo') }}</label>
                                            <p class="text-muted">{{ __('Compact logo for mobile devices') }}</p>
                                            <div class="custom-file mt-2">
                                                <input type="file" name="mobile_logo" class="custom-file-input" id="mobile_logo">
                                                <label class="custom-file-label" for="mobile_logo">Choose File</label>
                                            </div>
                                        </div>
                                        <div class="current-logo mt-3">
                                            <label>{{ __('Current Mobile Logo') }}</label>
                                            <div class="p-3 bg-light rounded text-center">
                                                <img src="{{ getMedia(getvalue('mobile_logo')) }}" alt="{{ __('Mobile Logo') }}" class="img-fluid" style="max-height: 40px;">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-4">
                                    <div class="col-md-12">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save mr-1"></i> {{ __('Save Changes') }}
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
    <style>
        /* 隐藏浏览器默认的文件选择按钮 */
        .custom-file-input {
            opacity: 0;
            position: absolute;
            z-index: -1;
        }
        
        /* 确保只显示自定义的Choose File标签 */
        .custom-file-label {
            position: relative;
            display: inline-block;
            padding: 0.375rem 0.75rem;
            margin-bottom: 0;
            font-weight: 400;
            line-height: 1.5;
            color: #495057;
            background-color: #fff;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            cursor: pointer;
        }
        
        .custom-file-label:hover {
            background-color: #f8f9fa;
        }
        
        /* 隐藏任何可能的中文文本 */
        .custom-file-label::before {
            display: none !important;
        }
    </style>
    <script>
        $(document).ready(function() {
            // Show filename in custom file input - Force English text
            $('.custom-file-input').on('change', function() {
                let fileName = $(this).val().split('\\').pop();
                if (fileName) {
                    $(this).next('.custom-file-label').addClass("selected").html(fileName);
                } else {
                    $(this).next('.custom-file-label').removeClass("selected").html('Choose File');
                }
                
                // Preview image
                if (this.files && this.files[0]) {
                    let reader = new FileReader();
                    let imgPreview = $(this).closest('.form-group').next('.current-logo').find('img');
                    
                    reader.onload = function(e) {
                        imgPreview.attr('src', e.target.result);
                    }
                    
                    reader.readAsDataURL(this.files[0]);
                }
            });

            // Force all file labels to show English text on page load
            $('.custom-file-label').each(function() {
                if (!$(this).hasClass('selected')) {
                    $(this).html('Choose File');
                }
            });

            // AJAX form submission
            $('#updatelogo').on('submit', function(e) {
                e.preventDefault();
                
                let formData = new FormData(this);
                
                $.ajax({
                    url: $(this).attr('action'),
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        toastr.success('Logos updated successfully');
                    },
                    error: function(xhr) {
                        toastr.error('There was an error updating logos');
                    }
                });
            });
        });
    </script>
    @endpush
@endsection