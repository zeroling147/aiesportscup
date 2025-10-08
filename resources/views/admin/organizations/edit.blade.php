@extends('layouts.master')

@section('title', __('Edit Organization'))

@section('main_content')
<div class="container-fluid">
    <div class="card shadow-sm">
        <div class="card-header bg-light">
            <h3>Edit Organization</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 offset-md-3">
                    <form action="{{ route('admin.organizations.update', $organization->id) }}" method="POST" enctype="multipart/form-data" id="edit_organization">
                        @csrf

                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" id="name" value="{{ old('name', $organization->name) }}">
                            @error('name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="type">Type</label>
                            <select name="type" id="type" class="form-control @error('type') is-invalid @enderror" required>
                                <option value="1" {{ old('type', $organization->type) == '1' ? 'selected' : '' }}>Personal</option>
                                <option value="2" {{ old('type', $organization->type) == '2' ? 'selected' : '' }}>Business</option>
                            </select>
                            @error('type')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="logo">Logo</label>
                            <input type="file" name="logo" class="form-control @error('logo') is-invalid @enderror" id="logo">
                            @if($organization->logo)
                                <div class="mb-2">
                                    <img src="{{ getMedia($organization->logo) }}" alt="Organization Logo" height="100" width="100">
                                </div>
                            @endif
                            @error('logo')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror" id="description">{{ old('description', $organization->description) }}</textarea>
                            @error('description')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="discord_invite_link">Discord Invite Link</label>
                            <input type="url" name="discord_invite_link" class="form-control @error('discord_invite_link') is-invalid @enderror" id="discord_invite_link" value="{{ old('discord_invite_link', $organization->discord_invite_link) }}">
                            @error('discord_invite_link')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="twitch_username">Twitch Username</label>
                            <input type="text" name="twitch_username" class="form-control @error('twitch_username') is-invalid @enderror" id="twitch_username" value="{{ old('twitch_username', $organization->twitch_username) }}">
                            @error('twitch_username')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" id="email" value="{{ old('email', $organization->email) }}">
                            @error('email')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="website">Website</label>
                            <input type="url" name="website" class="form-control @error('website') is-invalid @enderror" id="website" value="{{ old('website', $organization->website) }}">
                            @error('website')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="facebook">Facebook</label>
                            <input type="url" name="facebook" class="form-control @error('facebook') is-invalid @enderror" id="facebook" value="{{ old('facebook', $organization->facebook) }}">
                            @error('facebook')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="instagram">Instagram</label>
                            <input type="url" name="instagram" class="form-control @error('instagram') is-invalid @enderror" id="instagram" value="{{ old('instagram', $organization->instagram) }}">
                            @error('instagram')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>


                        <div class="form-group">
                            <label for="is_verified">Is Verified</label>
                            <select name="is_verified" id="is_verified" class="form-control @error('is_verified') is-invalid @enderror">
                                <option value="0" {{ old('is_verified', $organization->is_verified) == '0' ? 'selected' : '' }}>No</option>
                                <option value="1" {{ old('is_verified', $organization->is_verified) == '1' ? 'selected' : '' }}>Yes</option>
                            </select>
                            @error('is_verified')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-success text-light mt-3">Save Record</button>
                        <a href="{{ route('admin.organizations.index') }}" class="btn btn-danger text-light mt-3">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('extraJs')
<script>
    $(document).ready(function(){
        $("#add_record").validate({
            ignore: ':hidden:not(:checkbox)',
            errorElement: 'label',
            errorClass: 'is-invalid',
            validClass: 'is-valid',
            rules: {
                name: {
                    required: true,
                    maxlength: 200
                },
                type: {
                    required: true
                },
                email: {
                    email: true
                },
                website: {
                    url: true
                },
                facebook: {
                    url: true
                },
                instagram: {
                    url: true
                },
            }
        });
    });
</script>
@endsection
