@extends('layouts.master')

@section('title', __('Edit Banner'))

@section('main_content')
<div class="container-fluid">
    <div class="card shadow-sm">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h3>Edit Banner</h3>
            <a href="{{ route('admin.banners.index') }}" class="btn btn-primary text-light">
                <i class="fa fa-arrow-left"></i> Back to Banners
            </a>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-8 offset-md-2">
                    <form action="{{ route('admin.banners.update', $banner->id) }}" method="POST" enctype="multipart/form-data" id="update_banner">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="banner_image">Banner Image</label>
                                    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" id="banner_image">
                                    <small class="form-text text-muted">Upload a new image file (jpg, png, gif). Leave blank to keep the current image.</small>
                                    @if($banner->image)
                                        <div class="mt-2 mb-2">
                                            <img src="{{ getMedia($banner->image) }}" alt="Banner Image" class="img-thumbnail" style="max-height: 200px;">
                                        </div>
                                    @endif
                                    @error('image')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="title">Title</label>
                                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" id="title" value="{{ old('title', $banner->title) }}" placeholder="Enter banner title">
                                    @error('title')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="subtitle">Subtitle</label>
                                    <input type="text" name="subtitle" class="form-control @error('subtitle') is-invalid @enderror" id="subtitle" value="{{ old('subtitle', $banner->subtitle) }}" placeholder="Enter banner subtitle">
                                    @error('subtitle')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="button_text">Button Text</label>
                                    <input type="text" name="button_text" class="form-control @error('button_text') is-invalid @enderror" id="button_text" value="{{ old('button_text', $banner->button_text) }}" placeholder="Enter button text">
                                    @error('button_text')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="button_url">Button URL</label>
                                    <input type="text" name="button_url" class="form-control @error('button_url') is-invalid @enderror" id="button_url" value="{{ old('button_url', $banner->button_url) }}" placeholder="Enter button URL">
                                    @error('button_url')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="text_color">Text Color</label>
                                    <input type="color" name="text_color" class="form-control @error('text_color') is-invalid @enderror" id="text_color" value="{{ old('text_color', $banner->text_color) ?? '#ffffff' }}">
                                    @error('text_color')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="sort_order">Sort Order</label>
                                    <input type="number" name="sort_order" class="form-control @error('sort_order') is-invalid @enderror" id="sort_order" value="{{ old('sort_order', $banner->sort_order) ?? 0 }}" min="0">
                                    <small class="form-text text-muted">Lower numbers appear first</small>
                                    @error('sort_order')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="status">Status</label>
                                    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                        <option value="1" {{ old('status', $banner->status) == '1' ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ old('status', $banner->status) == '0' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('status')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-3">
                            <button type="submit" class="btn btn-success text-light">Update Banner</button>
                            <a href="{{ route('admin.banners.index') }}" class="btn btn-danger text-light">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('extraJs')
    <script src="{{asset('assets/js/form-validation.js')}}"></script>
    <script>
        $(document).ready(function(){
            $("#update_banner").validate({
                ignore: ':hidden:not(:checkbox)',
                errorElement: 'label',
                errorClass: 'is-invalid text-danger',
                validClass: 'is-valid'
            });

            // Live preview of banner
            function updatePreview() {
                const title = $('#title').val() || 'No Title';
                const subtitle = $('#subtitle').val() || 'No Subtitle';
                const buttonText = $('#button_text').val() || '';
                const textColor = $('#text_color').val();
                
                // If we had a preview div, we could update it here
            }
            
            // Watch for changes to update preview
            $('#title, #subtitle, #button_text, #text_color').on('input', updatePreview);
            
            // Initial preview
            updatePreview();
        });
    </script>
@endsection
