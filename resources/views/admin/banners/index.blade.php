@extends('layouts.master')

@section('title')
    {{ __('All Banners') }}
@endsection

@section('extracsslibrary')
    <link rel="stylesheet" href="{{asset('assets/js/bootstrap.bundle.min.js')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css">
    <style>
        #myTable_filter {
            float: right;
        }
        .banner-sort-handle {
            cursor: move;
            color: #999;
        }
        .banner-preview {
            position: relative;
            overflow: hidden;
            border-radius: 6px;
            max-width: 300px;
            height: 120px;
            margin-bottom: 10px;
        }
        .banner-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .banner-info {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            padding: 10px;
            background:linear-gradient(0, black, transparent);
            color: #fff;
        }
        .banner-info h5 {
            margin: 0;
            color: #fff;
            font-size: 14px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .banner-info p {
            margin: 0;
            font-size: 12px;
            white-space: nowrap;
            color: #fff;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .sortable-placeholder {
            border: 1px dashed #ccc;
            height: 120px;
            background-color: rgba(0,0,0,0.05);
            margin-bottom: 10px;
        }
    </style>
@endsection

@section('main_content')
    <div class="container-fluid">
        <div class="card shadow-sm">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <h3>All Banners</h3>
               @can('add-banner')
                    <button type="button" class="btn btn-primary text-light" data-bs-toggle="modal" data-bs-target="#createBannerModal">
                        <i class="fa fa-plus-circle"></i> Create Banner
                    </button>
               @endcan
            </div>
            <div class="card-body">
                @if(session('message'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('message') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                
                <div class="row">
                    <div class="col-md-12">
                        <p class="text-muted mb-3">Drag and drop to reorder banners. Changes will be saved automatically.</p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <ul id="sortableBanners" class="list-unstyled">
                            @foreach ($banners as $banner)
                                <li class="mb-3" data-id="{{ $banner->id }}">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="row align-items-center">
                                                <div class="col-md-1 text-center">
                                                    <i class="fa fa-bars banner-sort-handle"></i>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="banner-preview">
                                                        <img src="{{ getMedia($banner->image) }}" alt="{{ $banner->title ?? 'Banner' }}">
                                                        <div class="banner-info">
                                                            <h5>{{ $banner->title ?? 'No Title' }}</h5>
                                                            <p>{{ $banner->subtitle ?? 'No Subtitle' }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-5">
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <p class="mb-1"><strong>Title:</strong> {{ $banner->title ?? 'N/A' }}</p>
                                                            <p class="mb-1"><strong>Subtitle:</strong> {{ $banner->subtitle ?? 'N/A' }}</p>
                                                        </div>
                                                        <div class="col-6">
                                                            <p class="mb-1"><strong>Button:</strong> {{ $banner->button_text ?? 'N/A' }}</p>
                                                            <p class="mb-1"><strong>URL:</strong> {{ $banner->button_url ?? 'N/A' }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-1 text-center">
                                                    @if ($banner->status==1)
                                                        <span class="badge bg-success text-light">Active</span>
                                                    @else
                                                        <span class="badge bg-danger text-light">Inactive</span>
                                                    @endif
                                                </div>
                                                <div class="col-md-2 text-end">
                                                   @can('edit-banner')
                                                        <a href="{{ route('admin.banners.edit', $banner) }}" class="btn btn-sm btn-info text-light">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                   @endcan
                                                    @can('delete-banner')
                                                        <a href="{{ route('admin.banners.delete', $banner) }}" class="btn btn-sm btn-danger text-light" 
                                                            onclick="return confirm('Are you sure you want to delete this banner?')">
                                                            <i class="fa fa-trash"></i>
                                                        </a>
                                                    @endcan
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Create Banner Modal -->
    <div class="modal fade" id="createBannerModal" tabindex="-1" aria-labelledby="createBannerModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createBannerModalLabel">Create New Banner</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data" id="add_banner">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="banner_image">Banner Image<span class="text-danger">*</span></label>
                                    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" id="banner_image" required>
                                    <small class="form-text text-muted">Recommended size: 1920x800 pixels</small>
                                    @error('image')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                
                                <div class="form-group mb-3">
                                    <label for="title">Title</label>
                                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" id="title" placeholder="Enter banner title">
                                    @error('title')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                
                                <div class="form-group mb-3">
                                    <label for="subtitle">Subtitle</label>
                                    <input type="text" name="subtitle" class="form-control @error('subtitle') is-invalid @enderror" id="subtitle" placeholder="Enter banner subtitle">
                                    @error('subtitle')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="button_text">Button Text</label>
                                    <input type="text" name="button_text" class="form-control @error('button_text') is-invalid @enderror" id="button_text" placeholder="Enter button text">
                                    @error('button_text')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                
                                <div class="form-group mb-3">
                                    <label for="button_url">Button URL</label>
                                    <input type="text" name="button_url" class="form-control @error('button_url') is-invalid @enderror" id="button_url" placeholder="Enter button URL">
                                    @error('button_url')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                
                                <div class="form-group mb-3">
                                    <label for="text_color">Text Color</label>
                                    <input type="color" name="text_color" class="form-control @error('text_color') is-invalid @enderror" id="text_color" value="#ffffff">
                                    @error('text_color')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                
                                <div class="form-group mb-3">
                                    <label for="status">Status</label>
                                    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                    @error('status')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary text-light" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success text-light">Create Banner</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('extraJs')
    <script type="text/javascript" src="{{asset('assets/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('assets/js/form-validation.js')}}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
    <script>
        $(document).ready(function () {
            // Form validation
            $("#add_banner").validate({
                ignore: ':hidden:not(:checkbox)',
                errorElement: 'label',
                errorClass: 'is-invalid text-danger',
                validClass: 'is-valid',
                rules: {
                    image: {
                        required: true
                    },
                }
            });
            
            // Set global AJAX CSRF token
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Initialize drag and drop sorting functionality
            $("#sortableBanners").sortable({
                handle: '.banner-sort-handle',
                placeholder: 'sortable-placeholder',
                tolerance: 'pointer',
                cursor: 'move',
                opacity: 0.8,
                start: function(event, ui) {
                    // Handle drag start
                    ui.placeholder.height(ui.item.height());
                    console.log('Starting banner drag');
                },
                update: function(event, ui) {
                    // Get new order
                    let ids = [];
                    $('#sortableBanners li').each(function() {
                        const id = $(this).data('id');
                        if (id) {
                            ids.push(id);
                        }
                    });
                    
                    if (ids.length === 0) {
                        console.error('No valid banner IDs found');
                        showMessage('Error: Banner IDs not found', 'error');
                        return;
                    }
                    
                    console.log('New order:', ids);
                    
                    // Show loading state
                    const loadingHtml = `
                        <div id="loading-overlay" style="
                            position: fixed;
                            top: 0;
                            left: 0;
                            width: 100%;
                            height: 100%;
                            background: rgba(0,0,0,0.6);
                            z-index: 9999;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            color: white;
                            font-size: 18px;
                        ">
                            <div style="text-align: center;">
                                <div class="spinner-border text-light mb-2" role="status"></div>
                                <div>Saving order...</div>
                            </div>
                        </div>
                    `;
                    $('body').append(loadingHtml);
                    
                    // Get CSRF token
                    const csrfToken = $('meta[name="csrf-token"]').attr('content');
                    const ajaxUrl = '{{ route("admin.banners.update-order") }}';
                    
                    if (!csrfToken) {
                        console.error('CSRF token not found');
                        showMessage('Error: CSRF token not found', 'error');
                        $('#loading-overlay').remove();
                        return;
                    }
                    
                    console.log('AJAX request details:', {
                        url: ajaxUrl,
                        ids: ids,
                        token: csrfToken.substring(0, 10) + '...',
                        method: 'POST'
                    });
                    
                    // Add detailed debug information
                    console.log('Sending AJAX request:', {
                        url: ajaxUrl,
                        csrfToken: csrfToken,
                        ids: ids,
                        timestamp: new Date().toISOString()
                    });

                    // Send AJAX request
                    $.ajax({
                        url: ajaxUrl,
                        method: 'POST',
                        timeout: 30000,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        data: {
                            ids: ids.join(','),
                            _token: csrfToken
                        },
                        beforeSend: function(xhr) {
                            console.log('Request about to be sent:', {
                                headers: xhr.getAllResponseHeaders(),
                                url: this.url,
                                data: this.data
                            });
                        },
                        success: function(response, textStatus, xhr) {
                            console.log('Order update successful:', {
                                response: response,
                                textStatus: textStatus,
                                status: xhr.status,
                                responseHeaders: xhr.getAllResponseHeaders()
                            });
                            
                            // Check if response is JSON format
                            if (typeof response === 'object' && response.success) {
                                showMessage('Order updated', 'success');
                            } else if (typeof response === 'string' && response.includes('login')) {
                                // Detect login page redirect
                                showMessage('Session expired, please login again', 'error');
                                setTimeout(function() {
                                    window.location.reload();
                                }, 2000);
                            } else {
                                showMessage('Order update successful', 'success');
                            }
                            $('#loading-overlay').remove();
                        },
                        error: function(xhr, status, error) {
                            console.error('Order update failed:', {
                                status: xhr.status,
                                statusText: xhr.statusText,
                                responseText: xhr.responseText,
                                error: error,
                                url: ajaxUrl
                            });
                            
                            let errorMessage = 'Order update failed';
                            
                            // Check if redirected to login page
                            if (xhr.responseText && xhr.responseText.includes('login')) {
                                errorMessage = 'Session expired, please login again';
                                setTimeout(function() {
                                    window.location.reload();
                                }, 2000);
                            } else if (xhr.status === 419) {
                                errorMessage = 'CSRF verification failed, please refresh and try again';
                            } else if (xhr.status === 404) {
                                errorMessage = 'Requested endpoint does not exist, please check route configuration';
                            } else if (xhr.status === 302) {
                                errorMessage = 'Session expired, reloading page...';
                                setTimeout(function() {
                                    window.location.reload();
                                }, 1000);
                            } else if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMessage = xhr.responseJSON.message;
                            } else if (xhr.status === 0) {
                                errorMessage = 'Network connection failed, please check your connection';
                            }
                            
                            showMessage(errorMessage, 'error');
                            $('#loading-overlay').remove();
                            
                            // Restore original order
                            $("#sortableBanners").sortable('cancel');
                        }
                    });
                }
            });
            
            // Helper function to display messages
            function showMessage(message, type = 'info') {
                const alertClass = type === 'success' ? 'alert-success' : 
                                 type === 'error' ? 'alert-danger' : 'alert-info';
                
                const messageHtml = `
                    <div class="alert ${alertClass} alert-dismissible fade show" style="
                        position: fixed;
                        top: 20px;
                        right: 20px;
                        z-index: 10000;
                        min-width: 300px;
                        max-width: 500px;
                    ">
                        ${message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                `;
                
                $('body').append(messageHtml);
                
                // Auto-hide after 3 seconds
                setTimeout(function() {
                    $('.alert').fadeOut(500, function() {
                        $(this).remove();
                    });
                }, 3000);
            }
        });
    </script>
@endsection
