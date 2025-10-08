@extends('layouts.userdashbaord')

@section('title', __('Edit Portfolio'))

@section('main_content')
    <!-- Main Container -->
    <div class="container-fluid">
        <!-- Breadcrumb -->
        <div class="row">
            <div class="col-12">
                <div class="card bg-light-info shadow-none position-relative overflow-hidden mb-4">
                    <div class="card-body px-4 py-3">
                        <div class="row align-items-center">
                            <div class="col-9">
                                <h4 class="card-title fw-semibold mb-1">Edit Portfolio Item</h4>
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb mb-0 pb-0">
                                        <li class="breadcrumb-item">
                                            <a href="{{ route('dashboard.index') }}" class="text-muted">
                                                <i class="fas fa-home me-1"></i>Dashboard
                                            </a>
                                        </li>
                                        <li class="breadcrumb-item">
                                            <a href="{{ route('dashboard.portfolios') }}" class="text-muted">
                                                <i class="fas fa-images me-1"></i>Portfolio
                                            </a>
                                        </li>
                                        <li class="breadcrumb-item text-primary active" aria-current="page">Edit Item</li>
                                    </ol>
                                </nav>
                            </div>
                            <div class="col-3">
                                <div class="text-end">
                                    <a href="{{ route('dashboard.portfolios') }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left me-1"></i> Back to Portfolio
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Portfolio Form -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card shadow-sm">
                    <div class="card-header pb-2 d-flex justify-content-between align-items-center bg-gradient-primary text-white">
                        <h4 class="fs-20 mb-0"><i class="fas fa-edit me-2"></i> Edit Portfolio Item</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST" id="editPortfolio" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="portfolio_id" value="{{ $portfolio->id }}">
                            
                            <div class="row">
                                <div class="col-lg-8">
                                    <div class="form-group mb-4">
                                        <label for="title" class="form-label fw-bold">
                                            <i class="fas fa-heading me-1"></i> Title <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" class="form-control form-control-lg shadow-sm" id="title" name="title" value="{{ $portfolio->title }}" placeholder="Enter portfolio item title" required>
                                        <div class="form-text"><i class="fas fa-info-circle me-1"></i> Choose a descriptive title for your portfolio item</div>
                                    </div>

                                    <div class="form-group mb-4">
                                        <label for="description" class="form-label fw-bold">
                                            <i class="fas fa-align-left me-1"></i> Description
                                        </label>
                                        <textarea class="form-control shadow-sm" id="description" name="description" rows="5" placeholder="Add a detailed description of your portfolio item...">{{ $portfolio->description }}</textarea>
                                        <div class="form-text"><i class="fas fa-info-circle me-1"></i> Describe your work, techniques used, and any other relevant details</div>
                                    </div>

                                    <div class="form-group mb-4">
                                        <label for="media" class="form-label fw-bold">
                                            <i class="fas fa-file-upload me-1"></i> Change Media (Optional)
                                        </label>
                                        <input type="file" class="form-control form-control-lg shadow-sm" id="media" name="media" accept="image/*,video/*">
                                        <div class="form-text">
                                            <i class="fas fa-info-circle me-1"></i> 
                                            Supported formats: Images (PNG, JPG, GIF) and Videos (MP4, WebM, OGG)
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <div class="card shadow-sm">
                                        <div class="card-header bg-light">
                                            <h5 class="mb-0"><i class="fas fa-eye me-2"></i> Media Preview</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="media-preview-container bg-light rounded d-flex align-items-center justify-content-center" style="height: 300px; overflow: hidden;">
                                                <div id="media-preview" class="text-center">
                                                    @if ($portfolio->media_type == 1)
                                                        <img src="{{ getMedia($portfolio->media) }}" class="img-fluid" style="max-height: 100%; width: 100%; object-fit: cover;">
                                                    @else
                                                        <video class="img-fluid" style="max-height: 100%; width: 100%; object-fit: cover;" controls>
                                                            <source src="{{ getMedia($portfolio->media) }}" type="video/mp4">
                                                        </video>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="mt-3">
                                                <div class="alert alert-info">
                                                    <h6 class="alert-heading"><i class="fas fa-info-circle me-1"></i> Tips</h6>
                                                    <ul class="mb-0 ps-3 small">
                                                        <li>For best results, use high-quality images/videos</li>
                                                        <li>Recommended image size: 1200x800 pixels</li>
                                                        <li>Maximum file size: 10MB</li>
                                                        <li>Leave empty to keep current media</li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i> Update Portfolio 
                                </button>
                                <a href="{{ route('dashboard.portfolios') }}" class="btn btn-secondary">
                                    <i class="fas fa-times me-1"></i> Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('extraJs')
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
<script>
    $(document).ready(function() {
        // Media preview for new uploads
        $("#media").change(function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                const previewContainer = $("#media-preview");
                
                reader.onload = function(e) {
                    if (file.type.startsWith('video/')) {
                        previewContainer.html(`
                            <video class="img-fluid" style="max-height: 100%; width: 100%; object-fit: cover;" controls>
                                <source src="${e.target.result}" type="${file.type}">
                            </video>
                        `);
                    } else {
                        previewContainer.html(`
                            <img src="${e.target.result}" class="img-fluid" style="max-height: 100%; width: 100%; object-fit: cover;">
                        `);
                    }
                };
                
                reader.readAsDataURL(file);
            }
        });

        // Custom validator for file input
        $.validator.addMethod("mediaType", function(value, element) {
            if (element.files.length === 0) return true; // allow empty (optional)
            const fileType = element.files[0].type;
            const validTypes = ['image/png', 'image/jpeg', 'image/jpg', 'image/gif', 'video/mp4', 'video/webm', 'video/ogg'];
            return validTypes.includes(fileType);
        }, "Only image or video files are allowed.");

        // Validation setup
        $("#editPortfolio").validate({
            rules: {
                title: {
                    required: true,
                    minlength: 3
                },
                media: {
                    mediaType: true
                }
            },
            messages: {
                title: {
                    required: "Please enter a title.",
                    minlength: "Title must be at least 3 characters."
                }
            },
            errorElement: 'div',
            errorClass: 'invalid-feedback',
            highlight: function(element) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function(element) {
                $(element).removeClass('is-invalid');
            },
            submitHandler: function(form) {
                const formData = new FormData(form);
                const mediaInput = $('#media')[0];
                const hasMedia = mediaInput.files.length > 0;

                if (hasMedia) {
                    const mediaFile = mediaInput.files[0];
                    const mediaType = mediaFile.type.startsWith('video/') ? 2 : 1;
                    formData.append('media_type', mediaType);

                    if (mediaType === 2) {
                        generateThumbnail(mediaFile, function(thumbnailBlob) {
                            formData.append('thumbnail', thumbnailBlob, 'thumbnail.jpg');
                            submitForm(formData);
                        });
                    } else {
                        submitForm(formData);
                    }
                } else {
                    submitForm(formData); // no new media, skip type/thumbnail
                }
            }
        });

        function generateThumbnail(videoFile, callback) {
            const video = document.createElement('video');
            const canvas = document.createElement('canvas');
            const context = canvas.getContext('2d');

            video.preload = 'metadata';
            video.src = URL.createObjectURL(videoFile);
            video.onloadedmetadata = () => { video.currentTime = 1; };
            video.onseeked = () => {
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                context.drawImage(video, 0, 0, canvas.width, canvas.height);
                canvas.toBlob(callback, 'image/jpeg');
            };
        }

        function submitForm(formData) {
            $.ajax({
                type: 'POST',
                url: "{{ route('webapi.updateportfolio') }}",
                data: formData,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    Swal.fire({
                        title: 'Updating...',
                        text: 'Please wait while we update your portfolio item',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                },
                success: function(response) {
                    Swal.fire({
                        icon: "success",
                        title: "Updated!",
                        text: response.message,
                        showConfirmButton: false,
                        timer: 3000
                    });
                    setTimeout(() => {
                        window.location.href = "{{ route('dashboard.portfolios') }}";
                    }, 3000);
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: "error",
                        title: "Error",
                        text: "An error occurred while updating your portfolio item. Please try again.",
                    });
                }
            });
        }
    });
</script>
@endsection
