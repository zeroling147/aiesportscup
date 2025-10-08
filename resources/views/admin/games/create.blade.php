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
                    <form action="{{ route('admin.games.store') }}" method="POST" enctype="multipart/form-data" id="add_game">
                        @csrf
                        <div class="form-group">
                            <label for="game_name">Game Name</label>
                            <input type="text" name="game_name" class="form-control @error('game_name') is-invalid @enderror" id="game_name" value="{{ old('game_name') }}" placeholder="Enter the game name" required>
                            @error('game_name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="game_image">Game Image</label>
                            <input type="file" name="game_image" class="form-control @error('game_image') is-invalid @enderror" id="game_image" required>
                            <small class="form-text text-muted">Upload an image file (jpg, png, gif).</small>
                            @error('game_image')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="game_type">Game Type</label>
                            <input type="text" name="game_type" class="form-control @error('game_type') is-invalid @enderror" id="game_type" value="{{ old('game_type') }}" placeholder="Enter the type of game" required>
                            @error('game_type')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                <option value="" disabled selected>Select game status</option>
                                <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="game_rules">Game Rules</label>
                            <textarea name="game_rules" class="form-control @error('game_rules') is-invalid @enderror" id="game_rules" rows="4" placeholder="Enter the rules of the game" >{{ old('game_rules') }}</textarea>
                            @error('game_rules')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>





                        <button type="submit" class="btn btn-success text-light mt-3">Add Game</button>
                        <a href="{{route('admin.games.index')}}" class="btn btn-danger text-light mt-3">Cancel</a>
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
            $("#add_game").validate({
                ignore: ':hidden:not(:checkbox)',
                errorElement: 'label',
                errorClass: 'is-invalid',
                validClass: 'is-valid',
                rules: {
                    game_name: {
                        required: true
                    },
                    game_type: {
                        required: true
                    }
                },
                highlight: function(element) {
                    $(element).addClass('is-invalid').removeClass('is-valid');
                },
                unhighlight: function(element) {
                    $(element).removeClass('is-invalid').addClass('is-valid');
                }
            });
        });

    </script>
@endsection
