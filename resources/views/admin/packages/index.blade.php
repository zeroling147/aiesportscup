@extends('layouts.master')

@section('title')
    {{ __('All Packages') }}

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
                <h3 >All packages </h3>
            </div>
            <div class="card-body">
               @can('add-package')
                <div class="row">
                    <div class="col-md-12">
                        <a href="{{route('admin.packages.create')}}" class="btn btn-success text-light float-end m-2"> Create Package</a>
                    </div>
                </div>
               @endcan
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table id="myTable" class="table-striped table  table-hover">
                            <thead>
                                <tr>
                                    <th>Sr # </th>
                                    <th>Package Name</th>
                                    <th>Package Price </th>
                                    <th> Torunament Limit</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (count($packages)>0)
                                    @foreach ($packages as $package)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>

                                            <td>{{$package->package_name}}</td>
                                            <td>{{$package->package_price}}</td>
                                            <td>{{$package->tournament_limit}}</td>

                                            <td>
                                                {{-- <form action="{{route('admin.packages.delete',$package)}}" method="post"> --}}
                                                    @can('edit-package')
                                                    <a href="{{ route('admin.packages.edit', $package) }}">
                                                        <i class="fa fa-edit text-info m-2"></i>
                                                    </a>
                                                @endcan
                                                
                                                @if ($package->id != 1 && $package->id != 2 && $package->id != 3) 
                                                    @can('delete-package')
                                                        <form action="{{ route('admin.packages.delete', $package) }}" method="POST" style="display:inline;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="border-0 bg-0 m-2" title="Delete" onclick="return confirm('Are you sure you want to delete this package?')">
                                                                <i class="fa fa-trash text-danger"></i>
                                                            </button>
                                                        </form>
                                                    @endcan
                                                @endif
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                <tr>
                                    <td colspan="5">No Package Found</td>


                                </tr>
                                @endif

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
    $('#myTable').DataTable();
    $( "#create-role" ).validate({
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
</script>
@endsection
