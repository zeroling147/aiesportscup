@extends('layouts.userdashbaord')

@section('title', __('My Tournaments'))

@section('main_content')
    <!-- Main Container -->
    <div class="container-fluid">
        <!-- Breadcrumb -->
        <div class="row">
            <div class="col-12">
                <div class="card bg-light-info shadow-none position-relative overflow-hidden mb-4">
                    <div class="card-body px-4 py-3">
                        <div class="row align-items-center">
                            <div class="col-9">
                                <h4 class="card-title fw-semibold mb-1">Tournaments Management</h4>
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb mb-0 pb-0">
                                        <li class="breadcrumb-item">
                                            <a href="{{ route('dashboard.index') }}" class="text-muted">
                                                <i class="fas fa-home me-1"></i>Dashboard
                                            </a>
                                        </li>
                                        <li class="breadcrumb-item text-primary active" aria-current="page">My Tournaments</li>
                                    </ol>
                                </nav>
                            </div>
                            <div class="col-3">
                                <div class="text-end">
                                    <a href="{{route('dashboard.createTournament')}}" class="btn btn-primary">
                                        <i class="fas fa-plus-circle me-1"></i> Create Tournament
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tournaments Section -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card shadow-sm">
                    <div class="card-header pb-2 d-flex justify-content-between align-items-center bg-gradient-primary text-white">
                        <h4 class="fs-20 mb-0"><i class="fas fa-trophy me-2"></i> My Tournaments</h4>
                    </div>
                    <div class="card-body pt-4">
                        <meta name="csrf-token" content="{{ csrf_token() }}">
                        
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-search"></i></span>
                                    <input type="text" class="form-control" id="tournament-search" placeholder="Search tournaments...">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-gamepad"></i></span>
                                    <select class="form-select" id="status-filter">
                                        <option value="">All Status</option>
                                        <option value="active">Active</option>
                                        <option value="upcoming">Upcoming</option>
                                        <option value="completed">Completed</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="tournament-container">
                            @if (!empty($tournaments) && count($tournaments) > 0)
                            <div class="row" id="tournament-cards">
                                @foreach ($tournaments as $tournament)
                                <div class="col-xl-4 col-lg-6 col-md-6 mb-4 tournament-card" data-status="{{ $tournament->is_start == 1 ? 'active' : 'upcoming' }}">
                                    <div class="card h-100 border-0 shadow-sm hover-shadow">
                                        <div class="tournament-banner bg-light d-flex justify-content-center align-items-center position-relative" style="height: 160px;">
                                            <img src="{{ getMedia($tournament->banner) }}" alt="{{ $tournament->name }}" class="img-fluid" style="max-height: 140px; max-width: 90%;">
                                            @if($tournament->is_start == 1)
                                                <div class="position-absolute top-0 end-0 m-2">
                                                    <span class="badge bg-success">
                                                        <i class="fas fa-play-circle me-1"></i> Active
                                                    </span>
                                                </div>
                                            @else
                                                <div class="position-absolute top-0 end-0 m-2">
                                                    <span class="badge bg-warning text-dark">
                                                        <i class="fas fa-clock me-1"></i> Upcoming
                                                    </span>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="card-body">
                                            <h5 class="card-title text-truncate">{{ $tournament->name }}</h5>
                                            <p class="card-text small mb-2">
                                                <span class="badge bg-info">
                                                    <i class="fas fa-calendar me-1"></i> {{ $tournament->dateIni }}
                                                </span>
                                                <span class="badge bg-secondary">
                                                    <i class="fas fa-clock me-1"></i> {{ $tournament->start_time }}
                                                </span>
                                            </p>
                                            <p class="card-text small mb-1">
                                                <i class="fas fa-globe-americas text-muted me-1"></i> Region: {{ $tournament->region ? $tournament->region->name : 'N/A' }}
                                            </p>
                                            <p class="card-text small mb-1">
                                                <i class="fas fa-users text-muted me-1"></i> Required: {{ $tournament->registration_participant_limit }} participants
                                            </p>
                                            <p class="card-text small mb-1">
                                                <i class="fas fa-user-check text-muted me-1"></i> Joined: 
                                                {{ ($tournament->joined_participent != 0) ? $tournament->joined_participent : 'No participants yet' }}
                                            </p>
                                        </div>
                                        <div class="card-footer border-0">
                                            <div class="btn-group w-100">
                                                <a href="{{ route('dashboard.tournament.detail', $tournament->id) }}" class="btn btn-sm btn-outline-info">
                                                    <i class="fas fa-eye"></i> Details
                                                </a>
                                                @if ($tournament->is_start == 0)
                                                {{-- <a href="{{route('')}}" class="btn btn-sm btn-outline-primary edit-tournament" data-tournament-id="{{ $tournament->id }}">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a> --}}
                                                @endif
                                                <button class="btn btn-sm btn-outline-danger deletetournament" data-tournament_id="{{ $tournament->id }}">
                                                    <i class="fas fa-trash-alt"></i> Delete
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <div class="mt-4">
                                {{ $tournaments->links('pagination::bootstrap-5') }}
                            </div>
                            @else
                            <div class="text-center py-5">
                                <i class="fas fa-trophy text-muted" style="font-size: 4rem;"></i>
                                <h5 class="mt-3">No tournaments found</h5>
                                <p class="text-muted">Create a new tournament to get started!</p>
                                <a href="{{route('dashboard.createTournament')}}" class="btn btn-primary mt-2">
                                    <i class="fas fa-plus-circle"></i> Create Your  Tournament
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('extraJs')
<script>
$(document).ready(function(){
    // Tournament search functionality
    $("#tournament-search").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $(".tournament-card").filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });
    
    // Status filter
    $("#status-filter").on("change", function() {
        var selectedStatus = $(this).val();
        if (selectedStatus === "") {
            $(".tournament-card").show();
        } else {
            $(".tournament-card").hide();
            $(".tournament-card[data-status='" + selectedStatus + "']").show();
        }
    });

    // Delete tournament functionality
    $('.deletetournament').click(function() {
        var that = $(this);
        var tournament_id = that.data('tournament_id');

        Swal.fire({
            title: '<i class="fas fa-trash-alt me-2"></i> Delete Tournament',
            text: "Are you sure you want to delete this tournament? This action cannot be undone.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: '<i class="fas fa-trash-alt"></i> Yes, delete it!',
            cancelButtonText: '<i class="fas fa-times-circle"></i> Cancel',
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading state
                that.html('<i class="fas fa-spinner fa-spin"></i>').prop('disabled', true);
                
                $.ajax({
                    type: "POST",
                    url: '{{ route("webapi.deleteTournament") }}',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        tournament_id: tournament_id
                    },
                    success: function(response) {
                        if (response.status == 200) {
                            Swal.fire({
                                icon: "success",
                                title: "Success",
                                text: response.message,
                                showConfirmButton: true,
                                timer: 3000
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: "error",
                                title: "Error while deleting tournament",
                                text: response.message,
                                showConfirmButton: true,
                                timer: 3000
                            });
                            // Reset button
                            that.html('<i class="fas fa-trash-alt"></i> Delete').prop('disabled', false);
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire({
                            icon: "error",
                            title: "Server Error",
                            text: "An error occurred. Please try again.",
                            showConfirmButton: true
                        });
                        // Reset button
                        that.html('<i class="fas fa-trash-alt"></i> Delete').prop('disabled', false);
                    }
                });
            }
        });
    });

    // Edit tournament button click handler
   
});
</script>
@endsection
