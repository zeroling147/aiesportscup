@extends('layouts.master')

@section('title')
    {{ __('All Users') }}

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
            <div class="card-header bg-light">
                <h3 >All Users </h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">

                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table id="myTable" class="table table-hover ">
                            <thead>
                                <tr>
                                    <th>Sr # </th>
                                    <th>User Name</th>
                                    <th>Image</th>
                                    <th>Email</th>
                                    <th>Gender</th>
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
    <!-- Modal -->



@endsection
@section('extraJs')
<script type="text/javascript" src="{{asset('assets/js/jquery.dataTables.min.js')}}" ></script>
<script src="{{asset('assets/js/form-validation.js')}}"></script>
    <script>
          $(function () {

var table = $('#myTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: "{{ route('admin.users.list') }}",
    columns: [
        {data: 'DT_RowIndex', name: 'DT_RowIndex'},
        {data: 'username', name: 'username'},
        {data: 'image', name: 'image',
              render: function ( data, type, full, meta ) {

                    return "<img src='"+data+"'  height='50px' width='50px'>";
                }
            },
        {data: 'email', name: 'email'},
        {data: 'gender', name: 'gender',},


        {
            data: 'action',
            name: 'action',
            orderable: true,
            searchable: true
        },

    ]
});

});
    </script>
@endsection
