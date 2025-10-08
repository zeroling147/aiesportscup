@extends('admin-layouts.layouts')
@section('extralibrary')

@endsection
@section('content')
<h2 class="header-title">Edit Withdraw Method</h2>
<div class="header-sub-title">
    {{-- <nav class="breadcrumb breadcrumb-dash">
        <a href="#" class="breadcrumb-item"><i class="anticon anticon-home m-r-5"></i>Home</a>
        <a class="breadcrumb-item" href="#">Components</a>
        <span class="breadcrumb-item active">Accordion</span>
    </nav> --}}
</div>
</div>
<div class="card p-3">


            <h3>Edit Withdraw Method</h3>
            <form action="{{ route('admin.withdrawmethods.update',$withdraw) }}" method="post" id="edit_withdraw">
                @csrf
                <div class="row">
                    <!-- Form fields here, structured with col-md-6 as per previous example -->
                    <div class="col-md-6 form-group">
                        <label for="name">Name</label>
                        <input type="text" class="form-control" id="name" name="name" required value="{{ $withdraw->name }}">
                    </div>
                                           <!-- Currency Field -->
                    <div class="col-md-6 form-group">
                        <label for="currency">Currency</label>
                        <input type="text" class="form-control" id="currency" name="currency" required value="{{ $withdraw->currency }}">
                    </div>

                <!-- Rate Field -->
                <div class="col-md-6 form-group">
                    <label for="rate">Rate</label>
                    <input type="number" class="form-control" id="rate" name="rate" required value="{{ $withdraw->rate }}">
                </div>

                <!-- Minimum Amount Field -->
                <div class="col-md-6 form-group">
                    <label for="minimum_amount">Minimum Amount</label>
                    <input type="number" class="form-control" id="minimum_amount" name="minimum_amount" required value="{{ $withdraw->minimum_amount }}">
                </div>

                                        <!-- Maximum Amount Field -->
                <div class="col-md-6 form-group">
                    <label for="maximum_amount">Maximum Amount</label>
                    <input type="number" class="form-control" id="maximum_amount" name="maximum_amount" required value="{{ $withdraw->maximum_amount }}">
                </div>

                <!-- Fixed Charge Field -->
                <div class="col-md-6 form-group">
                    <label for="fix_charge">Fixed Charge</label>
                    <input type="number" class="form-control" id="fix_charge" name="fix_charge" required value="{{ $withdraw->fix_charge }}">
                </div>
                <div class="col-md-6 form-group">
                    <label for="status">Status</label>
                    <select class="form-control" id="status" name="status">
                        <option value="1" {{ ($withdraw->status=='1')?'selected':'' }}>Active</option>
                        <option value="2" {{ ($withdraw->status=='2')?'selected':'' }}>Deactivate</option>
                    </select>
                </div>
                <div class="col-md-6 form-group">
                    <label for="percentage_charge">Percentage Charge</label>
                    <input type="number" class="form-control" id="percentage_charge" name="percentage_charge" required value="{{ $withdraw->percentage_charge }}">
                </div>
                <!-- Deposit Instruction Field -->
                <div class="col-md-6 form-group">
                    <label for="deposite_instruction">Deposit Instruction</label>
                    <textarea class="form-control" id="deposite_instruction" name="deposite_instruction">{{ $withdraw->deposite_instruction }}</textarea>
                </div>


                <div class="col-md-6 form-group">
                    <label for="type">Type</label>
                    <select class="form-control" id="type" name="type">
                        <option value="0">Auto</option>
                        <option value="1" {{ ($withdraw->type=='1')?'selected':'' }} >Manual</option>
                    </select>
                </div>

                                        <!-- Status Field (Already included above) -->




                </div>
                <button type="submit" class="btn btn-primary">Submit</button>
                <a href="{{ route('admin.withdrawmethods.index') }}" class="btn btn-danger"> <i class="anticon anticon-times"></i> Cancel </a>
            </form>
        </div>
    </div>
</div>
@endsection
@section('jslibrary')

<script>
      $( "#edit_withdraw" ).validate({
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
