@extends('layouts.master')

@section('title', __('Team Details'))

@section('main_content')
<div class="container-fluid">
    <div class="card shadow-sm">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h3>Team Details: {{ $team->name }}</h3>
            <div>
                @can('edit-team')
                    <a href="{{ route('admin.teams.edit', $team->id) }}" class="btn btn-primary">
                        <i class="fa fa-edit"></i> Edit Team
                    </a>
                @endcan
                <a href="{{ route('admin.teams.index') }}" class="btn btn-secondary ml-2">
                    <i class="fa fa-arrow-left"></i> Back to Teams
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <!-- Team Information -->
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5>Team Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-4"><strong>Team Logo:</strong></div>
                                <div class="col-md-8">
                                    @if($team->logo)
                                        <img src="{{ getMedia($team->logo) }}" alt="{{ $team->name }}" 
                                             width="80" height="80" style="object-fit: cover; border-radius: 5px;">
                                    @else
                                        <span class="badge badge-secondary">No Logo</span>
                                    @endif
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-4"><strong>Team Name:</strong></div>
                                <div class="col-md-8">{{ $team->name }}</div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-4"><strong>Game:</strong></div>
                                <div class="col-md-8">
                                    @if($team->game)
                                        <span class="badge badge-info">{{ $team->game->game_name }}</span>
                                    @else
                                        <span class="badge badge-secondary">No Game Assigned</span>
                                    @endif
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-4"><strong>Captain:</strong></div>
                                <div class="col-md-8">
                                    @if($team->captaindata)
                                        <span class="badge badge-success">{{ $team->captaindata->username }}</span>
                                        <small class="text-muted d-block">{{ $team->captaindata->email }}</small>
                                    @else
                                        <span class="badge badge-warning">No Captain Assigned</span>
                                    @endif
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-4"><strong>Created At:</strong></div>
                                <div class="col-md-8">{{ $team->created_at->format('Y-m-d H:i:s') }}</div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-4"><strong>Updated At:</strong></div>
                                <div class="col-md-8">{{ $team->updated_at->format('Y-m-d H:i:s') }}</div>
                            </div>
                            @if($team->about)
                                <div class="row mb-3">
                                    <div class="col-md-4"><strong>About:</strong></div>
                                    <div class="col-md-8">{{ $team->about }}</div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Team Members -->
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5>Team Members ({{ $team->teamMember->where('status', 1)->count() }})</h5>
                        </div>
                        <div class="card-body">
                            @if($team->teamMember->where('status', 1)->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Username</th>
                                                <th>Email</th>
                                                <th>Role</th>
                                                <th>Joined</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($team->teamMember->where('status', 1) as $member)
                                                @if($member->user)
                                                    <tr>
                                                        <td>{{ $member->user->username }}</td>
                                                        <td>{{ $member->user->email }}</td>
                                                        <td>
                                                            @if($member->user_id == $team->captain)
                                                                <span class="badge badge-warning">Captain</span>
                                                            @else
                                                                <span class="badge badge-info">Member</span>
                                                            @endif
                                                        </td>
                                                        <td>{{ $member->created_at->format('Y-m-d') }}</td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center text-muted">
                                    <i class="fa fa-users fa-3x mb-3"></i>
                                    <p>No active members found</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Team Statistics -->
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>Team Statistics</h5>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-md-3">
                                    <div class="card bg-primary text-white">
                                        <div class="card-body">
                                            <h4>{{ $team->teamMember->where('status', 1)->count() }}</h4>
                                            <p>Active Members</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card bg-info text-white">
                                        <div class="card-body">
                                            <h4>{{ $team->teamMember->where('status', 0)->count() }}</h4>
                                            <p>Pending Members</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card bg-success text-white">
                                        <div class="card-body">
                                            <h4>{{ $team->created_at->diffInDays(now()) }}</h4>
                                            <p>Days Active</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card bg-warning text-white">
                                        <div class="card-body">
                                            <h4>{{ $team->game ? $team->game->game_name : 'N/A' }}</h4>
                                            <p>Game Type</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection