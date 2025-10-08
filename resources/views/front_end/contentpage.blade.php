@extends('layouts.auth.app')

@section('title')
    {{ __($contentpage->page_title) }}
@endsection

@section('main_content')
    <div class="row">
        <div class="col-md-12">
            {!!$contentpage->description!!}
        </div>
    </div>
@endsection

@push('js')
<script src="{{ asset('assets/js/auth.js') }}"></script>
@endpush



