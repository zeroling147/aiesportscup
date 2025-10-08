@extends('layouts.master')

@section('title', __('Edit Blog'))

@section('extracsslibrary')
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
@endsection

@section('main_content')
<div class="container-fluid">
    <div class="card shadow-sm">
        <div class="card-header bg-light">
            <h3>Edit Blog</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-10 offset-md-1">
                    <form action="{{ route('admin.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data" id="edit_blog">
                        @csrf
                        <div class="form-group">
                            <label for="title">Blog Title</label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" id="title" value="{{ old('title', $blog->title) }}" placeholder="Enter the blog title" required>
                            @error('title')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="image">Featured Image</label>
                            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" id="image">
                            <small class="form-text text-muted">Upload an image file (jpg, png, jpeg, gif). Leave blank to keep current image. Recommended size: 1200x800px.</small>
                            @if($blog->image)
                                <div class="mb-2 mt-2">
                                    <img src="{{ getMedia($blog->image) }}" alt="Blog Image" height="100">
                                </div>
                            @endif
                            @error('image')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                <option value="1" {{ old('status', $blog->status) == '1' ? 'selected' : '' }}>Published</option>
                                <option value="0" {{ old('status', $blog->status) == '0' ? 'selected' : '' }}>Draft</option>
                            </select>
                            @error('status')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="tags">Tags (comma separated)</label>
                            <input type="text" name="tags" class="form-control @error('tags') is-invalid @enderror" id="tags" value="{{ old('tags', $blog->tags) }}" placeholder="tag1, tag2, tag3">
                            @error('tags')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="descriptions">Blog Content</label>
                            <textarea name="descriptions" class="form-control summernote @error('descriptions') is-invalid @enderror" id="descriptions" rows="6">{{ old('descriptions', $blog->descriptions) }}</textarea>
                            @error('descriptions')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-success text-light mt-3">Update Blog</button>
                        <a href="{{ route('admin.blogs.index') }}" class="btn btn-danger text-light mt-3">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('extraJs')
    <script src="{{asset('assets/js/form-validation.js')}}"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
    <script>
        $(document).ready(function(){
            $('.summernote').summernote({
                height: 300,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'clear']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ]
            });
            
            $("#edit_blog").validate({
                ignore: ':hidden:not(:checkbox)',
                errorElement: 'label',
                errorClass: 'is-invalid',
                validClass: 'is-valid',
                rules: {
                    title: {
                        required: true
                    },
                    status: {
                        required: true
                    }
                }
            });
        });
    </script>
@endsection 