@extends('layouts.master')

@section('title')
    {{ __('All Partners') }}
@endsection

@section('extracsslibrary')
    <link rel="stylesheet" href="{{ asset('assets/vendors/datatables/dataTables.bootstrap5.min.css') }}">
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
            <h3>All Partners</h3>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-12">
                    <!-- Bootstrap 5 modal trigger uses data-bs-toggle and data-bs-target -->
                    <button class="btn btn-success" style="float: right" data-bs-toggle="modal" data-bs-target="#addPartnerModal">
                        <i class="fa fa-plus-circle"></i> Add Partner
                    </button>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 table-responsive">
                    <table id="myTable" class="table table-hover">
                        <thead>
                            <tr>
                                <th>Sr #</th>
                                <th>Partner Logo</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(count($partners) > 0)
                                @foreach($partners as $partner)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><img src="{{ getMedia($partner->image) }}" width="50" height="50" alt="Partner Logo"></td>
                                        <td>
                                            <form action="{{ route('admin.partners.delete', $partner) }}" method="POST" style="display:inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-link text-danger p-0" onclick="return confirm('Are you sure you want to delete this Partner?')">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="3" class="text-center">No Data Found</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 Modal -->
<div class="modal fade" id="addPartnerModal" tabindex="-1" aria-labelledby="addPartnerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('admin.partners.store') }}" method="POST" enctype="multipart/form-data" id="partner_create_form">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="addPartnerModalLabel">Add Partner</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="image">Partner Logo</label>
                        <input type="file" class="form-control" name="image" id="image" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-xs" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary btn-xs">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('extraJs')
<script src="{{ asset('assets/vendors/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/vendors/datatables/dataTables.bootstrap5.min.js') }}"></script>
<script src="{{ asset('assets/js/pages/form-validation.js') }}"></script>

<script>
    $(document).ready(function () {
        $('#myTable').DataTable();
    });

    $("#partner_create_form").validate({
        ignore: ':hidden:not(:checkbox)',
        errorElement: 'label',
        errorClass: 'is-invalid',
        validClass: 'is-valid',
        rules: {
            image: {
                required: true
            }
        }
    });
</script>
@endsection
