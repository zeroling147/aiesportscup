@extends('layouts.master')

@section('title')
    {{ __('Assign Role') }}
@endsection

@section('extracsslibrary')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        #role {
            width: 100%;
        }
    </style>
@endsection

@section('main_content')
    <div class="container-fluid">
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <h3>Assign Role</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 offset-md-3">
                        <form action="{{ route('admin.users.allowroles', $user) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label for="role">Select Roles</label>
                                <select name="roles[]" id="role" class="form-control" multiple>
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>
                                            {{ $role->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group mt-3">
                                <button type="submit" class="btn btn-success">Submit</button>
                                <a href="{{ route('admin.users.index') }}" class="btn btn-danger">Back</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('extraJs')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#role').select2();
        });

        $(document).on('click', '#selectall', function() {
            $('#role').select2('destroy').find('option').prop('selected', 'selected').end().select2();
        });
    </script>
@endsection
