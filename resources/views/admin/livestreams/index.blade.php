@extends('layouts.master')

@section('title')
    {{ __($pageTitle) }}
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
                <h3>All Livestreams</h3>
            </div>
            <div class="card-body">
                <div class="row"></div>
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table id="myTable" class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Sr</th>
                                    <th>Channel Name</th>
                                    <th>User Name</th>
                                    <th>Title</th>
                                    <th>Thumbnail</th>
                                    <th>Status</th>
                                    {{-- <th>Action</th> --}}
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('extraJs')
    <script src="{{ asset('assets/js/jquery.dataTables.min.js') }}"></script>
    <link rel="stylesheet" href="{{asset('assets/js/bootstrap.bundle.min.js')}}">

    <script>
        $(document).ready(function () {
            $('#myTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.livestreams.list') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex' },
                    { data: 'channel_name', name: 'channel_name' },
                    { data: 'username', name: 'username' },
                    { data: 'title', name: 'title' },
                    {
                        data: 'thumbnail',
                        name: 'thumbnail',

                    },
                    {
                        data: 'status',
                        name: 'status',
                        render: function (data, type, full, meta) {
                            return data == 1
                                ? "<span class='badge bg-Live'>Active</span>"
                                : "<span class='badge bg-success'>Completed</span>";
                        }
                    },
                    // { data: 'action', name: 'action', orderable: false, searchable: false }
                ]
            });
        });
    </script>
@endsection
