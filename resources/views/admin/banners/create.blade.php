@extends('layouts.master')

@section('title', __('Create Banner'))

@section('main_content')
<div class="container-fluid">
    <div class="card shadow-sm">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h3>Create New Banner</h3>
            <a href="{{ route('admin.banners.index') }}" class="btn btn-primary text-light">
                <i class="fa fa-arrow-left"></i> Back to Banners
            </a>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-8 offset-md-2">
                    <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data" id="create_banner">
                        @csrf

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
                                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" id="title" value="{{ old('title') }}" placeholder="Enter banner title">
                                    <small class="form-text text-muted">You can use HTML tags like &lt;span class="text-gradient"&gt;text&lt;/span&gt; for styling</small>
                                    @error('title')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="subtitle">Subtitle</label>
                                    <input type="text" name="subtitle" class="form-control @error('subtitle') is-invalid @enderror" id="subtitle" value="{{ old('subtitle') }}" placeholder="Enter banner subtitle">
                                    @error('subtitle')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="button_text">Button Text</label>
                                    <input type="text" name="button_text" class="form-control @error('button_text') is-invalid @enderror" id="button_text" value="{{ old('button_text') }}" placeholder="Enter button text">
                                    @error('button_text')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="button_url">Button URL</label>
                                    <input type="text" name="button_url" class="form-control @error('button_url') is-invalid @enderror" id="button_url" value="{{ old('button_url') }}" placeholder="Enter button URL">
                                    @error('button_url')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="text_color">Text Color</label>
                                    <input type="color" name="text_color" class="form-control @error('text_color') is-invalid @enderror" id="text_color" value="{{ old('text_color', '#ffffff') }}">
                                    @error('text_color')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="sort_order">Sort Order</label>
                                    <input type="number" name="sort_order" class="form-control @error('sort_order') is-invalid @enderror" id="sort_order" value="{{ old('sort_order', 0) }}" min="0">
                                    <small class="form-text text-muted">Lower numbers appear first</small>
                                    @error('sort_order')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="status">Status</label>
                                    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                        <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('status')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-success text-light">Create Banner</button>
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
            $("#create_banner").validate({
                ignore: ':hidden:not(:checkbox)',
                errorElement: 'label',
                errorClass: 'is-invalid text-danger',
                validClass: 'is-valid',
                rules: {
                    image: {
                        required: true
                    }
                }
            });

            // Live preview functionality could be added here
        });
    </script>
@endsection
