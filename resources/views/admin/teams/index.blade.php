@extends('layouts.master')

@section('title')
    {{ __('All Teams') }}
@endsection

@section('extracsslibrary')
    <link rel="stylesheet" href="{{asset('assets/js/bootstrap.bundle.min.js')}}">
    <style>
        #myTable_filter {
            float: right;
        }
    </style>
@endsection

@section('main_content')
    <div class="container-fluid">
        <div class="card shadow-sm">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <h3>All Teams</h3>
                @can('create-team')
                    <a href="{{ route('admin.teams.create') }}" class="btn btn-primary">
                        <i class="fa fa-plus"></i> Create Team
                    </a>
                @endcan
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table id="myTable" class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Sr #</th>
                                    <th>Logo</th>
                                    <th>Name</th>
                                    <th>Game</th>
                                    <th>Captain</th>
                                    <th>Members</th>
                                    <th>Created At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('extraJs')
<script type="text/javascript" src="{{asset('assets/js/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('assets/js/form-validation.js')}}"></script>
<script>
    $(function () {
        var table = $('#myTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.teams.list') }}",
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex'},
                {data: 'logo', name: 'logo', orderable: false, searchable: false},
                {data: 'name', name: 'name'},
                {data: 'game_name', name: 'game_name'},
                {data: 'captain_name', name: 'captain_name'},
                {data: 'members_count', name: 'members_count', orderable: false, searchable: false},
                {data: 'created_at', name: 'created_at'},
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                }
            ]
        });
    });
</script>
@endsection