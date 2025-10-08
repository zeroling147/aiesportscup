@extends('layouts.master')

@section('title', __('Edit Package'))

@section('main_content')
<div class="container-fluid">
    <div class="card shadow-sm">
        <div class="card-header bg-light">
            <h3>Edit Package</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <form id="edit-package" action="{{ route('admin.packages.update', $package->id) }}" method="post">
                        @csrf
                        <div class="row">

                            <div class="form-group col-md-6">
                                <label for="package_name">Package Name</label>
                                <input type="text" class="form-control" name="package_name" value="{{ old('package_name', $package->package_name) }}">
                                @error('package_name')
                                <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="package_price">Package Price</label>
                                <input type="number" step="0.01" class="form-control" name="package_price" value="{{ old('package_price', $package->package_price) }}" min="0">
                                @error('package_price')
                                <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="row">

                            <div class="form-group col-md-6">
                                <label for="live_stream">Live Stream Limit</label>
                                <input type="number" class="form-control" name="live_stream" value="{{ old('live_stream', $package->live_stream) }}">
                                @error('live_stream')
                                <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="time">Billing Cycle</label>
                                <select class="form-control" name="time">
                                    <option value="Month" {{ old('time', $package->time) == 'Month' ? 'selected' : '' }}>Monthly</option>
                                </select>
                                @error('time')
                                <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="portfolio_media">Portfolio Media</label>
                                <input type="number" class="form-control" name="portfolio_media" value="{{ old('portfolio_media', $package->portfolio_media) }}">
                                @error('portfolio_media')
                                <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="tournament_limit">Tournament Limit</label>
                                <input type="number" class="form-control" name="tournament_limit" value="{{ old('tournament_limit', $package->tournament_limit) }}">
                                @error('tournament_limit')
                                <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <div class="mt-3">
                                    <input type="checkbox" id="month_year_switch" name="month_year_switch" value="1" {{ old('month_year_switch', $package->month_year_switch) ? 'checked' : '' }}>
                                    <label for="month_year_switch">Enable Yearly Pricing</label>
                                </div>
                            </div>

                            <div class="col-md-6 form-group" id="yearPriceField" style="display: {{ old('month_year_switch', $package->month_year_switch) ? 'block' : 'none' }};">
                                <label for="year_price">Year Price</label>
                                <input type="number" name="year_price" class="form-control" value="{{ old('year_price', $package->year_price) }}">
                                @error('year_price')
                                <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>



                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="row">
                            <div class="form-group col-md-6">
                                <button type="submit" class="btn btn-success">Update Package</button>
                                <a href="{{ route('admin.packages.index') }}" class="btn btn-danger">Back</a>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('extraJs')
<script>
    document.getElementById('month_year_switch').addEventListener('change', function() {
        var yearPriceField = document.getElementById('yearPriceField');
        yearPriceField.style.display = this.checked ? 'block' : 'none';
    });

    $(document).ready(function () {
        $('#edit-package').validate({
            ignore: ':hidden:not(:checkbox)',
            errorElement: 'label',
            errorClass: 'is-invalid',
            validClass: 'is-valid',
            rules: {
                package_name: {
                    required: true
                },
                package_price: {
                    required: true,
                    number: true
                },
                time: {
                    required: true
                },
                year_price: {
                    required: function() {
                        return $('#month_year_switch').is(':checked');
                    },
                    number: true
                },
                portfolio_media: {
                    required: true,
                    digits: true
                },
                tournament_limit: {
                    required: true,
                    digits: true
                },
                live_stream: {
                    required: true,
                    digits: true
                }
            },
            messages: {
                package_name: {
                    required: "Please enter package name"
                },
                package_price: {
                    required: "Please enter package price",
                    number: "Please enter a valid number"
                },
                time: {
                    required: "Please select a time"
                },
                year_price: {
                    required: "Please enter year price",
                    number: "Please enter a valid number"
                },
                portfolio_media: {
                    required: "Please enter portfolio media",
                    digits: "Please enter a valid number"
                },
                tournament_limit: {
                    required: "Please enter tournament limit",
                    digits: "Please enter a valid number"
                },
                live_stream: {
                    required: "Please enter live stream limit",
                    digits: "Please enter a valid number"
                }
            }
        });
    });
</script>
@endsection
