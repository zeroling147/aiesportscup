@extends('admin-layouts.layouts')
@section('extralibrary')
<link href="{{asset('assets/vendors/datatables/dataTables.bootstrap.min.css')}}" rel="stylesheet">
@endsection
@section('content')
<h2 class="header-title">All Withdraw Methods</h2>
<div class="header-sub-title">

</div>
</div>
<div class="card p-3">
    <div class="row">
        <div class="col-md-12">
            <button class="btn btn-success btn-xs mb-2" data-toggle="modal" data-target=".bd-example-modal-lg"> <i class="anticon anticon-plus-circle"></i> Add Withdraw Method</button>
            <table id="myTable" class="table-striped table  table-hover">
                <thead>
                    <tr>
                        <th>Sr # </th>
                        <th>Name  </th>
                        <th>Currency</th>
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
<div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Withdraw Method Form</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('admin.withdrawmethods.store') }}" method="post" id="ceate_withdraw">
                    @csrf
                    <div class="row">
                        <!-- Form fields here, structured with col-md-6 as per previous example -->
                        <div class="col-md-6 form-group">
                            <label for="name">Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                                               <!-- Currency Field -->
                        <div class="col-md-6 form-group">
                            <label for="currency">Currency</label>
                            <input type="text" class="form-control" id="currency" name="currency" required>
                        </div>

                    <!-- Rate Field -->
                    <div class="col-md-6 form-group">
                        <label for="rate">Rate</label>
                        <input type="number" class="form-control" id="rate" name="rate" required>
                    </div>

                    <!-- Minimum Amount Field -->
                    <div class="col-md-6 form-group">
                        <label for="minimum_amount">Minimum Amount</label>
                        <input type="number" class="form-control" id="minimum_amount" name="minimum_amount" required>
                    </div>

                                            <!-- Maximum Amount Field -->
                    <div class="col-md-6 form-group">
                        <label for="maximum_amount">Maximum Amount</label>
                        <input type="number" class="form-control" id="maximum_amount" name="maximum_amount" required>
                    </div>

                    <!-- Fixed Charge Field -->
                    <div class="col-md-6 form-group">
                        <label for="fix_charge">Fixed Charge</label>
                        <input type="number" class="form-control" id="fix_charge" name="fix_charge" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="status">Status</label>
                        <select class="form-control" id="status" name="status">
                            <option value="1">Active</option>
                            <option value="2">Deactivate</option>
                        </select>
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="percentage_charge">Percentage Charge</label>
                        <input type="number" class="form-control" id="percentage_charge" name="percentage_charge" required>
                    </div>
                    <!-- Deposit Instruction Field -->
                    <div class="col-md-6 form-group">
                        <label for="deposite_instruction">Deposit Instruction</label>
                        <textarea class="form-control" id="deposite_instruction" name="deposite_instruction"></textarea>
                    </div>


                    <div class="col-md-6 form-group">
                        <label for="type">Type</label>
                        <select class="form-control" id="type" name="type">
                            <option value="0">Auto</option>
                            <option value="1">Manual</option>
                        </select>
                    </div>

                                            <!-- Status Field (Already included above) -->




                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@section('jslibrary')

<script src="{{asset('assets/vendors/datatables/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('assets/vendors/datatables/dataTables.bootstrap.min.js')}}"></script>
<script src="{{asset('assets/js/pages/form-validation.js')}}"></script>
<script type="text/javascript">
    $(function () {
        var table = $('#myTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.withdrawmethods.list') }}",
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex'},
                {data: 'name', name: 'name'},
                {data: 'currency', name: 'currency'},
                {data: 'status', name: 'status',
                    render: function ( data, type, full, meta ) {
                        if(data==1)
                            {
                                data = "<span class='badge badge-success'>Active</span>";
                            }
                            else
                            {
                                data = "<span class='badge badge-warning'>Not Active</span>";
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

    $( "#ceate_withdraw" ).validate({
        ignore: ':hidden:not(:checkbox)',
        errorElement: 'label',
        errorClass: 'is-invalid',
        validClass: 'is-valid',
        rules: {
            name: {
                required: true
            },
            currency: {
                required: true
            },
            rate: {
                required: true
            },
            minimum_amount: {
                    required: true,
                    number: true // Validating as a number
                },
                maximum_amount: {
                    required: true,
                    number: true // Validating as a number
                },
                fix_charge: {
                    required: true,
                    number: true // Validating as a number
                },
                percentage_charge: {
                    required: true,
                    number: true // Validating as a number
                },
                deposite_instruction: {
                    required: true
                },
                type: {
                    required: true
                },
                status: {
                    required: true
                },

        }
});
  </script>
@endsection
