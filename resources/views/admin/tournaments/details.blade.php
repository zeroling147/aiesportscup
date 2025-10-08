@extends('layouts.master')

@section('title')
    {{ __('Tournament Details') }}
@endsection

@section('extracsslibrary')
    <link rel="stylesheet" href="{{ asset('assets/js/bootstrap.bundle.min.js') }}">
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
            <h3>Tournament Details</h3>
        </div>
        <div class="card-body">
            <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                @can('view-tournament-participants')
                    <li class="nav-item">
                        <a class="nav-link active" id="details-tab" data-bs-toggle="tab" href="#details" role="tab" aria-controls="details" aria-selected="true">Details</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="participants-tab" data-bs-toggle="tab" href="#participants" role="tab" aria-controls="participants" aria-selected="false">Participants</a>
                    </li>
                @endcan
            </ul>

            <div class="tab-content mt-3" id="myTabContent">
                <!-- Details Tab -->
                <div class="tab-pane fade show active" id="details" role="tabpanel" aria-labelledby="details-tab">
                    <div class="row">
                        <div class="col-md-5">
                            <img src="{{ getMedia($tournament->banner) }}" alt="Banner" width="100%">
                        </div>
                        <div class="col-md-7">
                            <h3>{{ $tournament->name }}</h3>
                            <p><b>Start Date:</b> {{ $tournament->dateIni }}</p>
                            <p><b>Start Time:</b> {{ $tournament->start_time }}</p>
                            <p><b>End Date:</b> {{ $tournament->dateFin }}</p>
                            <p><b>Region:</b> {{ $tournament->region->name ?? 'Unknown' }}</p>
                            <p>{{ $tournament->description }}</p>
                        </div>
                    </div>

                    @if (!empty($organization))
                        <div class="row mt-4">
                            <div class="col-md-5">
                                <img src="{{ getMedia($organization->logo) }}" alt="Organization Logo" width="100%">
                            </div>
                            <div class="col-md-7">
                                <h3>Organization Details</h3>
                                <p><b>Name:</b> {{ $organization->name }}</p>
                                <p><b>Email:</b> {{ $organization->email }}</p>
                                <p><b>Followers:</b> {{ $organization->followers_count }}</p>
                            </div>
                        </div>
                    @endif

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <h4>Rules</h4>
                            <p>{{ $tournament->rules }}</p>
                        </div>
                        <div class="col-md-6">
                            <h4>Critical Rules</h4>
                            <p>{{ $tournament->critical_rules }}</p>
                        </div>
                    </div>
                </div>

                <!-- Participants Tab -->
                <div class="tab-pane fade" id="participants" role="tabpanel" aria-labelledby="participants-tab">
                    @if ($tournament->format == 1 && count($tournament_users) > 0)
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Sr</th>
                                    <th>User Name</th>
                                    <th>Image</th>
                                    <th>Role</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($tournament_users as $user)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $user->username }}</td>
                                        <td><img src="{{ getMedia($user->image, 'avatar') }}" alt="{{ $user->name }}" width="50px"></td>
                                        <td>{{ $user->user_type }}</td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @elseif ($tournament->format == 2 && count($tournament_teams) > 0)
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Sr</th>
                                    <th>Team Name</th>
                                    <th>Logo</th>
                                    <th>Captain Name</th>
                                    <th>Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($tournament_teams as $team)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $team->name }}</td>
                                        <td><img src="{{ $team->logo }}" alt="{{ $team->name }}" width="50px"></td>
                                        <td>{{ $team->captaindata->username ?? 'Unknown' }}</td>
                                        <td><a href="{{ route('dashboard.teamdetails', $team->id) }}">View Team</a></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('extraJs')
<script type="text/javascript" src="{{ asset('assets/js/jquery.dataTables.min.js') }}"></script>
<script>
    $(document).ready(function () {
        $('#myTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.tournaments.list') }}",
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex'},
                {data: 'name', name: 'name'},
                {data: 'organization_name', name: 'organization_name'},
                {data: 'dateIni', name: 'dateIni'},
                {data: 'start_time', name: 'start_time'},
                {data: 'featured', name: 'featured'},
                {data: 'action', name: 'action'}
            ]
        });
    });
</script>
@endsection
