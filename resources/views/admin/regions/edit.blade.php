@extends('layouts.master')

@section('title', __('Add New Game'))

@section('main_content')
<div class="container-fluid">
    <div class="card shadow-sm">
        <div class="card-header bg-light">
            <h3>Add New Game</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 offset-md-3">
                    <form action="{{ route('admin.banners.update', $banner->id) }}" method="POST" enctype="multipart/form-data" id="update_banner">
                        @csrf


                        <div class="form-group">
                            <label for="banner_image">Banner Image</label>
                            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" id="banner_image">
                            <small class="form-text text-muted">Upload an image file (jpg, png, gif). Leave blank to keep the current image.</small>
                            @if($banner->image)
                                <div class="mb-2">
                                    <img src="{{ getMedia($banner->image) }}" alt="Banner Image" height="100" width="100">
                                </div>
                            @endif
                            @error('image')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="status">Status</label>
                            <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                <option value="1" {{ old('status', $banner->status) == '1' ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('status', $banner->status) == '0' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-success text-light mt-3">Update Banner</button>
                        <a href="{{ route('admin.banners.index') }}" class="btn btn-danger text-light mt-3">Cancel</a>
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
            $( "#add_game" ).validate({
                ignore: ':hidden:not(:checkbox)',
                errorElement: 'label',
                errorClass: 'is-invalid',
                validClass: 'is-valid',
                rules: {
                    game_name: {
                        required: true
                    },

                }
                });
            })
    </script>
@endsection
