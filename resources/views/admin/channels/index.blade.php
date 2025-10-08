@extends('layouts.master')

@section('title')
    {{ __('All Banners') }}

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
                <h3 >Channels </h3>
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
                                    <th>Organization</th>
                                    <th>Name</th>
                                    <th>Logo</th>
                                    <th>Subscribers</th>
                                    {{-- <th>Action</th> --}}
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
                ajax: "{{ route('admin.channels.list') }}",
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex'},
                    {data: 'org_name', name: 'org_name'},
                    {data: 'name', name: 'name'},
                    {data: 'logo', name: 'logo',
                        render: function ( data, type, full, meta ) {
                            return "<img src='"+data+"' width='100px'  height='50px' width='50px'>";
                        }
                    },
                    {data: 'follower_count', name: 'follower_count'},
                    // {
                    //     data: 'action',
                    //     name: 'action',
                    //     orderable: true,
                    //     searchable: true
                    // },

                ]
            });

        });
    </script>
@endsection
