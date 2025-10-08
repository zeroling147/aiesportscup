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
                <h3 >All Organizations </h3>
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
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Website</th>
                                    <th>Vierfied</th>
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
    ajax: "{{ route('admin.organizations.list') }}",
    columns: [
        {data: 'DT_RowIndex', name: 'DT_RowIndex'},
        {data: 'name', name: 'name'},
        {data: 'email', name: 'email'},
        {data: 'website', name: 'website',
            render: function(data, type, row) {
                if (data && data.length > 30) {
                    return data.substring(0, 30) + '...';
                }
                return data;
        }},
        {data: 'is_verified', name: 'is_verified',
        render: function ( data, type, full, meta ) {
          if(data==0)
              {
                  data = "<span class='badge bg-danger'><i class='fa fa-times'></i>   Not Verified</span>";
              }
              else
              {
                  data = "<span class='badge bg-success'><i class='fa fa-check'></i> Verifed</span>";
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
