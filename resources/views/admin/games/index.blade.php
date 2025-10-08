@extends('layouts.master')

@section('title')
    {{ __($pageTitle) }}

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
                <h3 >All Games </h3>
            </div>
            <div class="card-body">
               @can('add-games')
                <div class="row">
                    <div class="col-md-12">
                        <a href="{{route('admin.games.create')}}" class="btn btn-primary text-white m-2 " style="float: right"><i class="fa fa-plus-circle"></i> Add a new game</a>
                    </div>
                </div>
               @endcan
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table id="myTable" class="table table-hover ">
                            <thead>
                                <tr>
                                    <th>Sr  </th>
                                    <th>Game Name </th>
                                    <th>Game Image </th>
                                    <th>Status</th>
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
<script type="text/javascript" src="{{asset('assets/js/jquery.dataTables.min.js')}}" ></script>
    <script>
         $(document).ready(function () {
            $('#myTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.games.list') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex' },
                    { data: 'game_name', name: 'game_name' },
                    {data: 'game_image', name: 'game_image',
                    render: function ( data, type, full, meta ) {

                            return data;
                        }
                    },
                    {data: 'status', name: 'status'},

                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ]
            });
        });
    </script>
@endsection
