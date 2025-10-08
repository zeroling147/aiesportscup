<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Swiss Tournament</title>
    <link rel="stylesheet" href="{{asset('assets_front/css/bootstrap.min.css')}}">
</head>

<body>
   <div class="container">
        <div class="row">
            <div class="col-md-12">
                <table class="table tabl-dark ">
                    <thead>
                        <tr>
                            <th>Rank </th>
                            <th>Participant </th>
                            <th>Match (W-L-T)</th>
                            <th>Points</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (count($participants)>0)
                            @php
                                usort($participants, function($a, $b) {
                                    return $b['points']->won_matches <=> $a['points']->won_matches;
                                });
                            @endphp
                            @foreach ($participants as $single)
                            <tr>
                                <td>{{$loop->iteration}} </td>
                                <td>{{$single['name']}} </td>
                                <td>{{$single['points']->won_matches}}-{{$single['points']->lost_matches}}-0</td>

                                <td>{{$single['points']->won_matches*3+$single['points']->lost_matches*1}}</td>
                            </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
        <div class="row">
            @foreach ($matches as $round =>$matches)
            <div class="round">
                <h2 class="mt-4 mb-2">Round {{ $round }}</h2>
                <div class="row">
                    @foreach ($matches as $match)
                    <div class="col-md-5 card mx-2 p-2 my-2" style="border-radius:5px;">
                        <span onclick="getMatchDetail({{$match->id}})" class="border-0 ">
                            <table class="my-2 table" >
                                <tr class="py-2 border-bottom">
                                    <td>{{$match->c1}}</td>
                                    <td>

                                        @if ($match->winnerId==$match->competitor_1)
                                            <button class="btn btn-success btn-xs p-1 px-2" style="float:right;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                                                    <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0m-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                                                </svg>
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                                <tr class="px-3 border-bottom">
                                    <td>{{$match->c2}}</td>
                                    <td class="text-center">
                                        @if ($match->winnerId==$match->competitor_2)
                                            <button class="btn btn-success btn-xs p-1 px-2" style="float:right;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                                                    <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0m-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                                                </svg>
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </span>
                    </div>

                    @endforeach
                </div>
            </div>
            @endforeach
        </div>

   </div>


    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script src="{{ asset('assets_front/js/jquery.min.js') }}"></script>


    <script>
        // Pass the tournament data from the controller to the view




        function (data) {
            try {
                Print.postMessage(data);
            } catch (error) {
                var url = "{{ route('dashboard.matchDetails', ':data') }}";
                // var data = data.replace(/Match /, "");
                url = url.replace(':data', data);

                window.location.href = url;
            }
        }
    </script>

</body>

</html>
