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
                <h3>All Courses</h3>
            </div>
            <div class="card-body">
               @can('add-course')
                <div class="row">
                    <div class="col-md-12">
                        <a href="{{route('admin.courses.create')}}" class="btn btn-primary text-white m-2" style="float: right">
                            <i class="fa fa-plus-circle"></i> Add a new course
                        </a>
                    </div>
                </div>
               @endcan
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table id="myTable" class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Sr</th>
                                    <th>Course Title</th>
                                    <th>Teacher Name</th>
                                    <th>Course Image</th>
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
<script type="text/javascript" src="{{asset('assets/js/jquery.dataTables.min.js')}}"></script>
    <script>
         $(document).ready(function () {
            $('#myTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.courses.list') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'title', name: 'title' },
                    { data: 'teacher_name', name: 'teacher_name' },
                    { data: 'cover_image', name: 'cover_image', orderable: false, searchable: false },
                    { data: 'is_active', name: 'is_active', orderable: false, searchable: false },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ]
            });
        });

        function deleteCourse(id) {
            if (confirm('Are you sure you want to delete this course?')) {
                window.location.href = "{{ route('admin.courses.index') }}/" + id + "/delete";
            }
        }
    </script>
@endsection