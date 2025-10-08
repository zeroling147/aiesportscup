@extends('layouts.master')

@section('title')
    {{ __('All Tournaments') }}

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
                <h3 >All Tournaments </h3>
            </div>
            <div class="card-body">
                {{-- <div class="row">
                    <div class="col-md-12">
                        <button type="button" class="btn btn-primary floatright text-light" data-bs-toggle="modal" data-bs-target="#createBannerModal">
                            <i class="fa fa-plus-circle"></i>Create Banner
                        </button>
                    </div>
                </div> --}}
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table id="myTable" class="table-striped table  table-hover">
                            <thead>
                                <tr>
                                    <th>Sr # </th>
                                    <th>Tournament Name </th>
                                    <th>Organization Name </th>
                                    <th>Start Date</th>
                                    <th>Start Time</th>
                                    <th>Featured</th>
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
        $(function () {
        var table = $('#myTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.tournaments.list') }}",
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex'},
                {data: 'name', name: 'name'},
                {data: 'organization_name', name: 'organization_name'},
                {data: 'dateIni', name: 'dateIni'},
                {data: 'start_time', name: 'start_time'},
                {
                    data: 'featured',
                    name: 'featured',
                    orderable: true,
                    searchable: true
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
