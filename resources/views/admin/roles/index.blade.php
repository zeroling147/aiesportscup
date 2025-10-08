@extends('layouts.master')

@section('title')
    {{ __($page_title) }}
@endsection

@section('extracsslibrary')
    <style>
        #myTable_filter {
            float: right;
        }
    </style>
@endsection

@section('main_content')
    <div class="container-fluid">
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <h3>All Roles</h3>
            </div>
            <div class="card-body">
               @can('add-role')
                <div class="row">
                    <div class="col-md-12">
                        <button type="button" class="btn btn-success btn-xs mb-3" data-bs-toggle="modal" data-bs-target="#exampleModalCenter">
                            <i class="fas fa-plus-circle"></i> Create Role
                        </button>
                    </div>
                </div>
               @endcan
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table id="myTable" class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Sr #</th>
                                    <th>Role Name</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($roles as $role)
                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                        <td>{{$role->name}}</td>
                                        <td>
                                            {{-- <form action="{{route('admin.roles.delete', $role)}}" method="post">
                                                @csrf --}}
                                               @can('assign-permission')
                                                    <a href="{{route('admin.roles.assignpermission', $role)}}" class="btn btn-warning btn-sm me-1" title="Assign Permission">
                                                        <i class="fas fa-unlock-alt"></i> Assign Permission
                                                    </a>
                                               @endcan
                                                @can('edit-role')
                                                  @if ($role->status=='yes')
                                                  <a href="{{route('admin.roles.edit', $role)}}" class="btn btn-info btn-sm" title="Edit">
                                                    <i class="fa fa-edit"></i> Edit
                                                </a>
                                                  @endif
                                                @endcan
                                                {{-- <button class="border-0 bg-0 m-2" title="Delete" onclick="return confirm('Are You Sure?')">
                                                    <i class="fa fa-trash text-danger"></i>
                                                </button> --}}
                                            {{-- </form> --}}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Create Role Modal -->
    <div class="modal fade" id="exampleModalCenter" tabindex="-1" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalCenterTitle">Create New Role</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{route('admin.roles.store')}}" method="post" id="create-role">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="name">Role Name</label>
                            <input type="text" class="form-control" name="name" placeholder="Enter Role Name" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-xs" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-xs"><i class="fas fa-plus-circle"></i> Add Role</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('extraJs')
    <!-- Bootstrap 5 JS (bundled version, includes Popper.js) -->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Optional: DataTables JS -->
    <script src="{{ asset('assets/js/jquery.dataTables.min.js') }}"></script>

    <script>
        $(document).ready(function () {
            // Initialize DataTable
            $('#myTable').DataTable();

            // Form validation
            $("#create-role").validate({
                ignore: ':hidden:not(:checkbox)',
                errorElement: 'label',
                errorClass: 'is-invalid',
                validClass: 'is-valid',
                rules: {
                    name: {
                        required: true
                    }
                }
            });
        });
    </script>
@endsection
