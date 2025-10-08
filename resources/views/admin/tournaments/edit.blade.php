@extends('layouts.master')

@section('title')
    {{ __('Edit Tournament') }}
@endsection

@section('extracsslibrary')
<link href="{{ asset('assets/vendors/datatables/dataTables.bootstrap.min.css') }}" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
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
            <h3>Edit Tournament</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.tournaments.update', $tournament->id) }}" method="post" enctype="multipart/form-data" id="update_tournament">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <label for="tournamentName">Tournament Name</label>
                        <input type="text" class="form-control my-2" id="tournamentName" name="name" value="{{ $tournament->name }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="banner">Banner</label>
                        <input type="file" class="form-control" id="banner" name="banner">
                        @if (!empty($tournament->banner))
                            <a href="{{ getMedia($tournament->banner) }}" target="_blank">View Old Banner</a>
                        @endif
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <label for="startDate">Start Date</label>
                        <input type="date" class="form-control" id="startDate" name="dateIni" required min="{{ date('Y-m-d') }}" value="{{ $tournament->dateIni }}">
                    </div>
                    <div class="col-md-6">
                        <label for="startTime">Start Time</label>
                        <input type="time" class="form-control" id="startTime" name="start_time" required value="{{ $tournament->start_time }}">
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-12">
                        <label for="aboutSection">About Section</label>
                        <textarea class="form-control" id="summernote" name="description" rows="5" required>{!! $tournament->description !!}</textarea>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-12">
                        <button class="btn btn-success" type="submit">Update</button>
                        {{-- <a href="{{ route('dashboard.my-tournaments') }}" class="btn btn-danger">Back</a> --}}
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('extraJs')
<script src="{{ asset('assets/vendors/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/vendors/datatables/dataTables.bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/summernote/js/summernote.min.js') }}"></script>
<script>
    $(document).ready(function () {
        $('#summernote').summernote({
            height: '300px',
        });

        $("#update_tournament").validate({
            ignore: ':hidden:not(:checkbox)',
            errorElement: 'label',
            errorClass: 'is-invalid',
            validClass: 'is-valid',
            rules: {
                name: { required: true },
                dateIni: { required: true },
                start_time: { required: true },
                description: { required: true }
            }
        });
    });
</script>
@endsection
