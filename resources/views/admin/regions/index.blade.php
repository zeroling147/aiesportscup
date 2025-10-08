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
                <h3 >All Games </h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <button type="button" class="btn btn-primary floatright text-light" data-bs-toggle="modal" data-bs-target="#createBannerModal">
                            <i class="fa fa-plus-circle"></i>Create Banner
                        </button>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table id="myTable" class="table table-hover ">
                            <thead>
                                <tr>
                                    <th>Sr  </th>
                                    <th>Banner Image </th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($banners as $banner)
                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                        <td><img src="{{getMedia($banner->image)}}" alt="" width="50px" height="50px"></td>
                                        <td>
                                            @if ($banner->status==1)
                                                <span class="badge bg-success text-light">Active</span>
                                            @else
                                                <span class="badge bg-danger text-light">In Active</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{route('admin.banners.edit',$banner)}}" ><i class='fa fa-edit text-info m-1'></i></a>
                                             <a href="{{route('admin.banners.delete',$banner)}}" onclick="return confirm('Are you sure you want to delete this record?')"> <i class='fa fa-trash text-danger m-1'></i> </a>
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
    <!-- Modal -->
<div class="modal fade" id="createBannerModal" tabindex="-1" aria-labelledby="createBannerModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createBannerModalLabel">Create New Banner</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data" id="add_banner">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="banner_image">Banner Image</label>
                        <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" id="banner_image" required>

                        @error('image')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                        @error('status')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary text-light" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success text-light">Create Banner</button>
                </div>
            </form>
        </div>
    </div>
</div>


@endsection
@section('extraJs')
<script type="text/javascript" src="{{asset('assets/js/jquery.dataTables.min.js')}}" ></script>
<script src="{{asset('assets/js/form-validation.js')}}"></script>
    <script>
         $(document).ready(function () {
            $('#myTable').DataTable();

            $( "#add_banner" ).validate({
                ignore: ':hidden:not(:checkbox)',
                errorElement: 'label',
                errorClass: 'is-invalid text-danger',
                validClass: 'is-valid',
                rules: {
                    game_name: {
                        required: true
                    },

                }
                });
            })
    </script>
@endsection
