@extends('layouts.master')

@section('title')
    {{ __($page_title) }}
@endsection

@section('extracsslibrary')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .permission-container {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .permission-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        .action-buttons {
            display: flex;
            gap: 10px;
        }
        .btn-action {
            padding: 5px 12px;
            font-size: 12px;
            border-radius: 4px;
            cursor: pointer;
            border: none;
        }
        .btn-select-all {
            background: #007bff;
            color: white;
        }
        .btn-deselect-all {
            background: #6c757d;
            color: white;
        }
        .btn-select-all:hover {
            background: #0056b3;
        }
        .btn-deselect-all:hover {
            background: #545b62;
        }
        .permission-info {
            font-size: 14px;
            color: #6c757d;
            margin-bottom: 10px;
        }
        .select2-container--default .select2-results__option[aria-selected=true],
        .select2-container--default .select2-results__option .select2-results__option {
         
            color: #000 !important;
        }
    </style>
@endsection

@section('main_content')
    <div class="container-fluid">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h3 class="mb-0">Assign Permissions to Role: {{ $role->name }}</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8 offset-md-2">
                        <div class="permission-container">
                            <div class="permission-header">
                                <h4 class="mb-0">Manage Permissions</h4>
                                <div class="action-buttons">
                                    <button type="button" class="btn-action btn-select-all" id="selectall">Select All</button>
                                    <button type="button" class="btn-action btn-deselect-all" id="deselectall">Deselect All</button>
                                </div>
                            </div>
                            
                            <div class="permission-info">
                                <i class="fas fa-info-circle"></i>
                                Currently assigned: <strong>{{ $role->permissions->count() }}</strong> permissions |
                                Available: <strong>{{ $permissions->count() }}</strong> total permissions
                            </div>

                            <form action="{{ route('admin.roles.allowpermissions', $role) }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group">
                                    <label for="permission" class="font-weight-bold">Select Permissions:</label>
                                    <small class="form-text text-muted mb-2">
                                        Selected permissions will be assigned to this role. Deselected permissions will be removed.
                                    </small>
                                    
                                    <select name="permissions[]" id="permission" class="form-control" multiple>
                                        <optgroup label="Currently Assigned Permissions">
                                            @foreach ($permissions as $permission)
                                                @if ($role->hasPermissionTo($permission->name))
                                                    <option value="{{ $permission->name }}" selected>{{ $permission->name }}</option>
                                                @endif
                                            @endforeach
                                        </optgroup>
                                        <optgroup label="Available Permissions">
                                            @foreach ($permissions as $permission)
                                                @if (!$role->hasPermissionTo($permission->name))
                                                    <option value="{{ $permission->name }}">{{ $permission->name }}</option>
                                                @endif
                                            @endforeach
                                        </optgroup>
                                    </select>
                                </div>
                                
                                <div class="form-group mt-4">
                                    <button type="submit" class="btn btn-success btn-lg">
                                        <i class="fas fa-save"></i> Save Changes
                                    </button>
                                    <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary btn-lg ml-2">
                                        <i class="fas fa-arrow-left"></i> Back to Roles
                                    </a>
                                </div>
                            </form>
                        </div>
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
            $('#permission').select2({
                placeholder: "Select permissions...",
                allowClear: true,
                width: '100%'
            });
        });

        $(document).on('click', '#selectall', function() {
            $('#permission').find('option').prop('selected', true);
            $('#permission').trigger('change');
        });

        $(document).on('click', '#deselectall', function() {
            $('#permission').find('option').prop('selected', false);
            $('#permission').trigger('change');
        });
    </script>
@endsection
