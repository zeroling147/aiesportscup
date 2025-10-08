@extends('layouts.master')

@section('title')
    {{ __('Withdraw Request details ') }}

@endsection
@section('extracsslibrary')
    <link rel="stylesheet" href="{{asset('assets/js/bootstrap.bundle.min.js')}}">
@endsection
@section('main_content')
    <div class="container-fluid">
        <div class="card shadow-sm">
            <div class="row">

                <div class="col-md-4">

                    <div class=" ">
                        <div class="card-header">
                            <h4 class="card-title">User Details</h4>
                        </div>
                        <div class="card-body">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th >User Name </th>
                                        <th >{{ $withdraw->user->username }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <th>Amount</th>
                                        <td>{{ $withdraw->amount }}</td>
                                    </tr>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-8">

                    <div class="">
                         <div class="card-header">
                            <h3 class="card-title">Details</h3>
                        </div>
                        <div class="card-body">

                            <table class="table">
                            <tbody>
                                <tr>
                                    <th scope="col">User Name </th>
                                    <th scope="col">{{ $withdraw->user->username }}</th>
                                </tr>
                                <tr>
                                    <th>Withdraw via  </th>
                                    <td>{{ $withdraw->type}}</td>
                                </tr>
                                @if($withdraw->type=='Bank')
                                <tr>
                                    <th>Country</th>
                                    <td>{{ $withdraw->country }}</td>
                                </tr>
                                <tr>
                                    <th>Full Name</th>
                                    <td>{{ $withdraw->full_name }}</td>
                                </tr>
                                <tr>
                                    <th>IBAN</th>
                                    <td>{{ $withdraw->iban }}</td>
                                </tr>
                                <tr>
                                    <th>Swift Code</th>
                                    <td>{{ $withdraw->swift_code }}</td>
                                </tr>
                                <tr>
                                    <th>Bank Name</th>
                                    <td>{{ $withdraw->bank_name }}</td>
                                </tr>
                                <tr>
                                    <th>Bank Account No</th>
                                    <td>{{ $withdraw->bank_account_no }}</td>
                                </tr>
                                @else
                                <tr>
                                    <th>Paypal Email </th>
                                    <td>{{ $withdraw->paypal_email }}</td>
                                </tr>

                                @endif
                                @php
                                    $withdrawstatus = [
                                        1=>'Pending',
                                        2=>'Approve',
                                        3=>'Rejected',
                                    ];
                                    $withdraw_status_button = [
                                        1=>'warning',
                                        2=>'success',
                                        3=>'danger',
                                    ];
                                    $request_icon = [
                                        1=>'fas fa-spinner fa-spin',
                                        2=>'anticon anticon-check-circle"',
                                        3=>'anticon anticon-close-circle',
                                    ];
                                @endphp
                                 <tr>
                                    <th>Status </th>
                                    <td><button class="badge border-0 bg-{{ $withdraw_status_button[$withdraw->status] }} "><i class="{{ $request_icon[$withdraw->status] }}"></i> {{ $withdrawstatus[$withdraw->status] }}</button></td>
                                </tr>
                                @if($withdraw->status==1)
                                    <tr>
                                        <th>Action</th>
                                        <td>
                                            <form action="{{ route('admin.withdrawrequests.action', $withdraw->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" name="action" value="approve" class="btn btn-success text-light">
                                                    Approve
                                                </button>

                                                <button type="submit" name="action" value="reject" class="btn btn-danger text-light">
                                                    Reject
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('extraJs')
<script type="text/javascript" src="{{asset('assets/js/jquery.dataTables.min.js')}}" ></script>
<script src="{{asset('assets/js/form-validation.js')}}"></script>
    <script>

    </script>
@endsection
