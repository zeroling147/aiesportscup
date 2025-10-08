@extends('layouts.userdashbaord')

@section('title', __('Tournament Bracket'))
<style>
    #tournamentBracket {
        width: 100%;           
        height: 400px;        
        overflow: auto;         
    }
</style>
@section('main_content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="{{ asset('assets/css/jquery.bracket.min.css') }}">

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-body">
                    <span class="text-muted">{{ $tournament->dateIni }} / {{ $tournament->start_time }}</span>
                    <h4 class="mt-1">{{ $tournament->name }}</h4>
                    <hr>
                    <div class="mb-3 d-flex flex-wrap gap-2">
                        <a href="{{ url('dashboard/tournament-detail', $tournament->id) }}" class="btn btn-outline-secondary">
                            Overview <i class="bi bi-info-circle ms-1"></i>
                        </a>
                        <a href="{{ url('dashboard/tournament-detail_participants', $tournament->id) }}" class="btn btn-outline-secondary">
                            Participants <i class="bi bi-people-fill ms-1"></i>
                        </a>
                        <a href="{{ route('dashboard.tournament.detail.brackets', $tournament->id) }}" class="btn btn-primary">
                            {{ $tournament->bracket_format == 4 ? 'Matches' : 'Brackets' }} <i class="bi bi-grid-3x3-gap-fill ms-1"></i>
                        </a>
                    </div>

                    @if(count($matches) > 0)
                        @if($tournament->bracket_format == 4)
                            {{-- League Format --}}
                            <div class="table-responsive mb-4">
                                <table class="table table-bordered table-dark text-white">
                                    <thead>
                                        <tr>
                                            <th>Rank</th>
                                            <th>Participant</th>
                                            <th>Match (W-L-T)</th>
                                            <th>Points</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            usort($participants, fn($a, $b) => $b['points']->won_matches <=> $a['points']->won_matches);
                                        @endphp
                                        @foreach($participants as $single)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $single['name'] }}</td>
                                                <td>{{ $single['points']->won_matches }}-{{ $single['points']->lost_matches }}-0</td>
                                                <td>{{ $single['points']->won_matches * 3 + $single['points']->lost_matches * 1 }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            {{-- Matches Display --}}
                            @foreach($matches as $round => $roundMatches)
                                <h5 class="mt-4">Round {{ $round }}</h5>
                                <div class="row">
                                    @foreach($roundMatches as $match)
                                        <div class="col-md-6 mb-3">
                                            <div class="card">
                                                <a href="{{ route('dashboard.matchDetails', $match->id) }}">
                                                    <table class="table mb-0">
                                                        <tr>
                                                            <td>{{ $match->c1 }}</td>
                                                            <td class="text-end">
                                                                @if($match->winnerId == $match->competitor_1)
                                                                    <span class="badge bg-warning"><i class="bi bi-check"></i></span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>{{ $match->c2 }}</td>
                                                            <td class="text-end">
                                                                @if($match->winnerId == $match->competitor_2)
                                                                    <span class="badge bg-warning"><i class="bi bi-check"></i></span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        @else
                            {{-- Bracket Format --}}
                            <div id="tournamentBracket" class="demo"></div>
                        @endif
                    @else
                        <p class="text-muted">Matches have not been generated yet.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Right Sidebar --}}
        <div class="col-lg-4">
            <div class="card bg-dark text-white">
                <div class="card-body">
                    <h5>Required Participants: {{ $tournament->registration_participant_limit }}</h5>
                    <p>Joined Participants: {{ $tournament->joined_participent }}</p>
                    <hr>

                    @if($tournament->is_start == 0 && $tournament->user_id == Auth::id())
                        <button class="btn btn-success w-100 start_tournament" id="start_tournament">Start Tournament</button>
                    @elseif($tournament->is_start == 1)
                        <div class="alert alert-success mt-2">Tournament has started</div>
                    @endif

                    @if($is_joined == 1)
                        <div class="mt-3"><span class="badge bg-success">Already Joined</span></div>
                    @else
                        <div class="mt-3">
                            @if($tournament->registration_participant_limit > $tournament->joined_participent && $tournament->is_start == 0)
                                @if($is_able_to_join == 1)
                                    <button class="btn btn-info w-100 join_tournament" data-tournament_id="{{ $tournament->id }}">Join Tournament</button>
                                @else
                                    <p class="text-danger mt-2">Tournament is not available in your region.</p>
                                @endif
                            @elseif($tournament->registration_participant_limit == $tournament->joined_participent)
                                <div class="alert alert-warning">Participant limit reached.</div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal --}}
<div class="modal fade" id="exampleModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content generatematch_form">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Generate Match</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-12">
                    <label>Seeding Type</label>
                    <select name="seeding_type" class="form-control">
                        <option value="auto">Auto Seeding</option>
                        <option value="">Seeding By Join Order</option>
                    </select>
                    <input type="hidden" name="tournament_id" value="{{ $tournament->id }}">
                </div>

                @if ($tournament->barcket_format == 4)
                    <div class="col-12">
                        <label>Rounds</label>
                        @php $round = count($tournament_users) / 2; @endphp
                        <select name="round" class="form-control">
                            @for ($i = 1; $i <= $round; $i *= 2)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </div>

                    <div class="col-12">
                        <label>Group Size</label>
                        @php $group = count($tournament_users) / 2; @endphp
                        <select name="group_size" class="form-control">
                            @for ($i = 1; $i <= $group; $i *= 2)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button class="btn btn-primary">Save changes</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('extraJs')
<script src="{{ asset('assets/js/jquery.bracket.min.js') }}"></script>
<script>
    const tournamentData = @json($tournamentData);

    function onclick(data) {
        try {
            Print.postMessage(data);
        } catch (e) {
            const id = data.replace("Match ", "");
            window.location.href = `{{ route('dashboard.matchDetails', ':id') }}`.replace(':id', id);
        }
    }

    function onhover(data, hover) {
        $('#matchCallback').text(`onhover(data: '${data}', hover: ${hover})`);
    }

    if ($('#tournamentBracket').length) {
        $('#tournamentBracket').bracket({
            init: tournamentData,
            teamWidth: 90,
            onMatchClick: onclick,
            onMatchHover: onhover
        });
    }

    // Join Tournament
    $('.join_tournament').click(function (e) {
        e.preventDefault();
        const btn = $(this);
        $.ajax({
            type: 'POST',
            url: "{{ route('webapi.join-tournament') }}",
            data: { tournament_id: btn.data('tournament_id') },
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function (res) {
                Swal.fire({
                    icon: res.status === 200 ? 'success' : 'error',
                    title: res.status === 200 ? 'Joined' : 'Error',
                    text: res.message,
                    timer: 4000,
                    showConfirmButton: false
                }).then(() => {
                    if (res.status === 200) location.reload();
                });
            }
        });
    });

    // Start Tournament
    let isRequestInProgress = false;
    $('.start_tournament').click(function (e) {
        e.preventDefault();
        if (isRequestInProgress) return;
        isRequestInProgress = true;

        const btn = $(this);
        btn.html('<span class="spinner-border spinner-border-sm"></span> Processing');

        $.ajax({
            type: 'POST',
            url: "{{ route('webapi.startTournament') }}",
            data: { tournament_id: {{ $tournament->id }} },
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function (res) {
                Swal.fire({
                    icon: res.status === 200 ? 'success' : 'error',
                    title: res.status === 200 ? 'Started' : 'Error',
                    text: res.message,
                    timer: 5000
                }).then(() => {
                    if (res.status === 200) location.reload();
                });
            },
            complete: function () {
                isRequestInProgress = false;
                btn.text('Start Tournament');
            }
        });
    });
</script>
@endsection
