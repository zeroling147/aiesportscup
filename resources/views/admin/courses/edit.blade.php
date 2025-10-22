@extends('layouts.master')

@section('title', __('Edit Course'))

@section('main_content')
<div class="container-fluid">
    <div class="card shadow-sm">
        <div class="card-header bg-light">
            <h3>Edit Course</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 offset-md-3">
                    <form action="{{ route('admin.courses.update', $course->id) }}" method="POST" enctype="multipart/form-data" id="update_course">
                        @csrf
                        @method('post')

                        <div class="form-group">
                            <label for="title">Course Title</label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" id="title"
                                value="{{ old('title', $course->title) }}" placeholder="Enter the course title" required>
                            @error('title')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="teacher_title">Teacher Title</label>
                            <input type="text" name="teacher_title" class="form-control @error('teacher_title') is-invalid @enderror" id="teacher_title"
                                value="{{ old('teacher_title', $course->teacher_title) }}" placeholder="Enter the teacher title">
                            @error('teacher_title')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="description">Course Description</label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror" id="description"
                                rows="4" placeholder="Enter the course description">{{ old('description', $course->description) }}</textarea>
                            @error('description')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="cover_image">Course Image</label>
                            <input type="file" name="cover_image" class="form-control @error('cover_image') is-invalid @enderror" id="cover_image">
                            <small class="form-text text-muted">Upload an image file (jpg, png, gif). Leave blank to keep the current image.</small>
                            @if($course->cover_image)
                                <div class="mb-2">
                                    <img src="{{ getMedia($course->cover_image) }}" alt="Course Image" height="100" width="100" />
                                </div>
                            @endif
                            @error('cover_image')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="teacher_avatar">Teacher Avatar</label>
                            <input type="file" name="teacher_avatar" class="form-control @error('teacher_avatar') is-invalid @enderror" id="teacher_avatar">
                            <small class="form-text text-muted">Upload teacher avatar image (jpg, png, gif). Leave blank to keep the current avatar.</small>
                            @if($course->teacher_avatar)
                                <div class="mb-2">
                                    <img src="{{ getMedia($course->teacher_avatar) }}" alt="Teacher Avatar" height="100" width="100" />
                                </div>
                            @endif
                            @error('teacher_avatar')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="duration">Course Duration</label>
                            <input type="text" name="duration" class="form-control @error('duration') is-invalid @enderror" id="duration"
                                value="{{ old('duration', $course->duration) }}" placeholder="e.g., 2 hours 30 minutes">
                            @error('duration')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="level">Course Level</label>
                            <select name="level" id="level" class="form-control @error('level') is-invalid @enderror">
                                <option value="beginner" {{ old('level', $course->level) == 'beginner' ? 'selected' : '' }}>Beginner</option>
                                <option value="intermediate" {{ old('level', $course->level) == 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                                <option value="advanced" {{ old('level', $course->level) == 'advanced' ? 'selected' : '' }}>Advanced</option>
                            </select>
                            @error('level')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="price">Course Price</label>
                            <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" id="price"
                                value="{{ old('price', $course->price) }}" placeholder="Enter the course price" min="0" step="0.01">
                            @error('price')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="sort_order">Sort Order</label>
                            <input type="number" name="sort_order" class="form-control @error('sort_order') is-invalid @enderror" id="sort_order"
                                value="{{ old('sort_order', $course->sort_order) }}" placeholder="Enter sort order" min="0">
                            @error('sort_order')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="is_active">Status</label>
                            <select name="is_active" id="is_active" class="form-control @error('is_active') is-invalid @enderror" required>
                                <option value="1" {{ old('is_active', $course->is_active) == '1' ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('is_active', $course->is_active) == '0' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('is_active')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-success text-light mt-3">Update Course</button>
                        <a href="{{route('admin.courses.index')}}" class="btn btn-danger text-light mt-3">Cancel</a>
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
            $("#update_course").validate({
                ignore: ':hidden:not(:checkbox)',
                errorElement: 'label',
                errorClass: 'is-invalid',
                validClass: 'is-valid',
                rules: {
                    title: {
                        required: true
                    },
                    teacher_title: {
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