@extends('layouts.master')

@section('title')
    {{ __('Terms & Conditions') }}

@endsection
@section('extracsslibrary')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">


@endsection
@section('main_content')
    <div class="container-fluid">
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <h3 >Terms & Conditions </h3>
            </div>
            <div class="card-body">

                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <form method="post" action="{{route('admin.termconditions.update')}}" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label for=""> Description</label>

                                <textarea name="description"  class="form-control" id="summernote" style="height: 400px">{{$term->description}}</textarea>
                            </div>
                            <div class="form-group">
                                <button type="submit" class="btn btn-success" >Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal -->



@endsection
@section('extraJs')
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>

<script>




$(document).ready(function() {
    $('#summernote').summernote({
        height:'800px',
    });
  });
</script>

@endsection
