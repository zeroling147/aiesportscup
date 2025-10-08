@extends('layouts.master')

@section('title')
    {{ __('All Withdraw Requests') }}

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
                <h3 >All Withdraw Requests </h3>
            </div>
            <div class="card-body">

                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table id="myTable" class="table-striped table  table-hover">
                            <thead>
                                <tr>
                                    <th>Sr # </th>
                                    <th>User Name</th>
                                    <th>Amount</th>
                                    <th>Withdraw Method </th>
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
                ajax: "{{ route('admin.withdrawrequests.list') }}",
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex'},
                    {data: 'user_id', name: 'user_id'},

                    {data: 'amount', name: 'amount'},
                    {data: 'type', name: 'type'},

                    {data: 'status', name: 'status',
                    render: function ( data, type, full, meta ) {
                    if(data==1)
                        {
                            data = "<span class='badge bg-warning'>Pending</span>";
                        }
                        else if(data==2)
                        {
                            data = "<span class='badge bg-success'>Completed</span>";
                        }
                        else if(data==3)
                        {
                            data = "<span class='badge bg-danger'>Rejected</span>";
                        }
                        return data;
                    }
                },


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
