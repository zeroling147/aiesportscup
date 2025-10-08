@extends('layouts.master')

@section('title', __('Edit Team'))

@section('main_content')
<div class="container-fluid">
    <div class="card shadow-sm">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h3>Edit Team: {{ $team->name }}</h3>
            <a href="{{ route('admin.teams.index') }}" class="btn btn-secondary">
                <i class="fa fa-arrow-left"></i> Back to Teams
            </a>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-8 offset-md-2">
                    <form action="{{ route('admin.teams.update', $team->id) }}" method="POST" enctype="multipart/form-data" id="edit_team">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-group">
                            <label for="name">Team Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" value="{{ old('name', $team->name) }}" placeholder="Enter team name" required>
                            @error('name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="game_id">Game <span class="text-danger">*</span></label>
                            <select name="game_id" id="game_id" class="form-control @error('game_id') is-invalid @enderror" required>
                                <option value="" disabled>Select a game</option>
                                @foreach($games as $game)
                                    <option value="{{ $game->id }}" 
                                        {{ old('game_id', $team->game_id) == $game->id ? 'selected' : '' }}>
                                        {{ $game->game_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('game_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="captain">Team Captain <span class="text-danger">*</span></label>
                            <select name="captain" id="captain" class="form-control @error('captain') is-invalid @enderror" required>
                                <option value="" disabled>Select team captain</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" 
                                        {{ old('captain', $team->captain) == $user->id ? 'selected' : '' }}>
                                        {{ $user->username }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('captain')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="logo">Team Logo</label>
                            @if($team->logo)
                                <div class="mb-2">
                                    <img src="{{ getMedia($team->logo) }}" alt="{{ $team->name }}" 
                                         width="100" height="100" style="object-fit: cover; border-radius: 5px;">
                                    <small class="text-muted d-block">Current logo</small>
                                </div>
                            @endif
                            <input type="file" name="logo" class="form-control @error('logo') is-invalid @enderror" 
                                   id="logo" accept="image/*">
                            <small class="form-text text-muted">Upload new team logo (jpg, png, gif). Max size: 2MB. Leave empty to keep current logo.</small>
                            @error('logo')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="about">About Team</label>
                            <textarea name="about" id="about" rows="4" class="form-control @error('about') is-invalid @enderror" 
                                      placeholder="Enter team description">{{ old('about', $team->about) }}</textarea>
                            @error('about')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group text-center">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-save"></i> Update Team
                            </button>
                            <a href="{{ route('admin.teams.index') }}" class="btn btn-secondary ml-2">
                                <i class="fa fa-times"></i> Cancel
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
<script src="{{asset('assets/js/form-validation.js')}}"></script>
<script>
    $(document).ready(function() {
        // Add any custom JavaScript for form validation or interactions
        $('#edit_team').on('submit', function(e) {
            // Basic client-side validation can be added here
        });
    });
</script>
@endsection