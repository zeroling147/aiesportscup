@extends('layouts.userdashbaord')

@section('title', __('Match Details'))

@section('main_content')
<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="container-fluid">
    <div class="row">
        <div class="col-xxl-9 col-lg-10">
            <div class="card mb-4">
                <div class="card-header">
                    <h4 class="text-white">Match Details</h4>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <h5>Round {{ $match->round }}</h5>
                    </div>

                    @if ($tournament->format == 1)
                        <div class="row text-center align-items-center">
                            <div class="col-md-2">
                                @if (!empty($competetor_1))
                                    <img src="{{ getMedia($competetor_1->image, 'avatar') }}" class="img-fluid rounded-circle">
                                @endif
                            </div>
                            <div class="col-md-2">{{ $competetor_1->username ?? '' }}</div>
                            <div class="col-md-2">
                                <input type="number" class="form-control text-center fs-1" id="competeitor1_score" value="0">
                            </div>
                            <div class="col-md-2">
                                <input type="number" class="form-control text-center fs-1" id="competeitor2_score" value="0">
                            </div>
                            <div class="col-md-2">{{ $competetor_2->username ?? '' }}</div>
                            <div class="col-md-2">
                                @if (!empty($competetor_2))
                                    <img src="{{ getMedia($competetor_2->image, 'avatar') }}" class="img-fluid rounded-circle">
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="row text-center align-items-center">
                            <div class="col-md-2">
                                @if (!empty($team_1))
                                    <img src="{{ $team_1->logo }}" class="img-fluid rounded-circle">
                                @endif
                            </div>
                            <div class="col-md-2">{{ $team_1->name ?? '' }}</div>
                            <div class="col-md-2">
                                <input type="number" class="form-control text-center fs-1" id="competeitor1_score" value="0">
                            </div>
                            <div class="col-md-2">
                                <input type="number" class="form-control text-center fs-1" id="competeitor2_score" value="0">
                            </div>
                            <div class="col-md-2">{{ $team_2->name ?? '' }}</div>
                            <div class="col-md-2">
                                @if (!empty($team_2))
                                    <img src="{{ $team_2->logo }}" class="img-fluid rounded-circle">
                                @endif
                            </div>
                        </div>
                    @endif

                    @if ($can_update_score)
                        <div class="row mt-4">
                            <div class="col-md-4 offset-md-4">
                                <button class="btn btn-info w-100 updatescore">Update Score</button>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            @if ($can_update_score)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Match Conversation</h5>
                    </div>
                    <div class="card-body chatcontent custom-scrollbar" style="max-height: 400px; overflow-y: auto;"></div>
                    <div class="card-footer">
                        <form method="POST" id="sendMessageForm" enctype="multipart/form-data">
                            <div class="d-flex align-items-center gap-2">
                                <textarea class="form-control" name="message" rows="1" placeholder="Type a message"></textarea>
                                <label for="file" class="mb-0">
                                    <i class="bi bi-link-45deg fs-5"></i>
                                    <input type="file" id="file" name="media" accept="image/*" hidden>
                                </label>
                                <button class="btn btn-primary send_message d-flex align-items-center">
                                    <i class="bi bi-send"></i><span class="ms-1">Send</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        </div>

        {{-- Timer and Check-in --}}
        <div class="col-lg-2">
            @if ((Auth::id() === $match->competitor_1 && $match->c1_check_in != 1) || (Auth::id() === $match->competitor_2 && $match->c2_check_in != 1))
                <button class="btn btn-info w-100 checkin_match" id="joinButton" style="display: none;">Check In</button>
            @endif
            <div id="timer" class="mt-3 text-center text-muted small"></div>
        </div>
    </div>
</div>
@endsection

@section('extraJs')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const startTime = new Date("{{ formatUserSpecificTime(now()) }}");
    const endTime = new Date("{{ formatUserSpecificTime($match->end_checkin_time) }}");

    function updateTimer() {
        const now = new Date().getTime();
        const remaining = endTime - now;
        const el = document.getElementById('timer');

        if (remaining > 0) {
            const hrs = Math.floor(remaining / (1000 * 60 * 60));
            const mins = Math.floor((remaining / (1000 * 60)) % 60);
            const secs = Math.floor((remaining / 1000) % 60);
            el.textContent = `Time remaining: ${hrs}h ${mins}m ${secs}s`;
            // document.getElementById('joinButton')?.style.display = 'block';
        } else {
            el.textContent = "Check-in time expired.";
            // document.getElementById('joinButton')?.style.display = 'none';
        }
    }

    setInterval(updateTimer, 1000);
    updateTimer();
});

// Update Score
$('.updatescore').click(function (e) {
    e.preventDefault();
    const score1 = $('#competeitor1_score').val();
    const score2 = $('#competeitor2_score').val();
    if (score1 === '' || score2 === '') return alert('Both scores are required');
    if (score1 == score2) return alert('Scores cannot be the same.');

    $.post("{{ route('webapi.updatescore') }}", {
        _token: '{{ csrf_token() }}',
        match_id: {{ $match->id }},
        competitor1_score: score1,
        competitor2_score: score2,
    }, function (res) {
        alert(res.message);
        window.location = "{{ route('dashboard.tournament.detail.brackets', $match->tournament_id) }}";
    }).fail(() => alert('Match already completed.'));
});

// Check-In
$('.checkin_match').click(function (e) {
    e.preventDefault();
    $.post("{{ route('webapi.checkin_match') }}", {
        _token: '{{ csrf_token() }}',
        match_id: {{ $match->id }},
    }, function (res) {
        if (res.status === 200) {
            Swal.fire("Success", res.message, "success");
            setTimeout(() => location.reload(), 3000);
        } else {
            Swal.fire("Error", res.message, "error");
        }
    });
});

// Chat
$(document).ready(function() {
    $('#sendMessageForm').submit(function(e) {
        e.preventDefault();

        let formData = new FormData(this); // Get form data including files
       // Get the message
            formData.append('tournament_id', '{{ $match->tournament_id }}');
            formData.append('match_id', '{{ $match->id }}');
            formData.append('media_type', '1');
            formData.append('type', '2');

            $.ajax({
                type: 'POST',
                url: "{{ route('webapi.sendMessage') }}",
                data: formData,
                contentType: false,
                processData: false, // Ensure jQuery doesn't process the formData
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    // Handle success response
                    // console.log(response);
                    appendmessage(response.data);
                },
                error: function(xhr, status, error) {
                    // Handle error response
                    alert("Match is Completed, cannot update again and again");
                }
            });

    });

    // Event listener for file input change
    $('#file').on('change', function() {
        let fileName = $(this).val(); // Get the selected file name
        console.log('File selected:', fileName);

        // You can perform additional actions here, such as displaying the file name or validating the file type/size
    });
});
$('textarea[name="message"]').keypress(function(e) {
        if (e.which === 13 && !e.shiftKey) { // Check for Enter key without Shift
            e.preventDefault(); // Prevent default behavior of adding a new line
            $('#sendMessageForm').submit(); // Submit the form
        }
    });

$(document).ready(function() {
    getchat();
    setInterval(getchat, 6000);
});
function getchat()
{
    let tournament_id = {{ $match->tournament_id }};
        let match_id = {{ $match->id }};
            $.ajax({
                type: 'POST',
                url: "{{ route('webapi.tournamentchat') }}",
                data: {tournament_id:tournament_id,match_id:match_id,limit:1000},
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    // Handle success response
                  compilechat(response.data);

                },
                error: function(xhr, status, error) {
                    // Handle error response
                    alert("Match is Completed can not update again and again");
                }
            });
}
function appendmessage(message) {
    // Convert the `created_at` time to a Date object
    let createdAtDate = new Date(message.created_at);

    // Extract date and time components
    let hours = createdAtDate.getHours();
    let minutes = createdAtDate.getMinutes();
    let ampm = hours >= 12 ? 'PM' : 'AM';
    hours = hours % 12;
    hours = hours ? hours : 12; // Handle 0 as 12 AM
    minutes = minutes < 10 ? '0' + minutes : minutes;
    let formattedTime = hours + ':' + minutes + ' ' + ampm;

    // Handle the message content
    let usermessage = message.message == null ? "" : message.message;

    // Handle image content
    let imagedata = "";
    if (message.media && message.media.trim() !== "") {
        imagedata = `<img src="${message.media}" class="img-fluid rounded message-image" width="200px" height="100px">`;
    }

    // Set user avatar and username
    let useravatar = '';
    let username = '';

    if (message.user && message.user.profile_image) {
        useravatar = `
            <div class="flex-shrink-0 avatar avatar-xs ms-2">
                <img class="avatar-img rounded-circle" height="35px" width="35px" src="${message.user.profile_image}" alt="">
            </div>`;
    }

    if (message.user && message.user.username) {
        username = `<strong>${message.user.username}</strong>`;
    }

    // Compile the message HTML - always aligned to the right
    let messageHtml = `
        <div class="d-flex mb-1 justify-content-end">
            <div class="flex-grow-1 text-end">
                ${username}
                <div class="d-flex flex-column align-items-end">
                    ${imagedata}
                    <div class="p-2 px-3 rounded-2 bg-dark text-light mx-1">${usermessage}</div>
                    <div class="small my-2 text-muted">${formattedTime}</div>
                </div>
            </div>
            ${useravatar}
        </div>
    `;

    // Append the message to the chat content
    $('.chatcontent').append(messageHtml);

    // Reset the message form
    $('#sendMessageForm')[0].reset();
}

function compilechat(data) {
    if (data.length != 0) {
        data = data.reverse(); // Reverse the data to show the most recent message last
    }

    let allmessagehtml = ''; // Initialize the variable to store all messages
    let currentDate = null;  // Track the current date for date dividers
    let alignmessage = '';
    let bgcolor = '';

    $.each(data, function(index, message) {
        // Determine the alignment and color based on whether it's the user's message
        if (message.my_message == 1) {
            alignmessage = 'end';
            bgcolor = 'bg-dark text-light'; // User's message style
        } else {
            alignmessage = 'start';
            bgcolor = 'bg-dark text-light'; // Other user's message style
        }

        // Extract date and time information
        let messageDate = message.created_at.substr(0, 10); // Get the date
        let messageTime = message.created_at.substr(11, 5); // Get the time in HH:MM format

        // Convert time to AM/PM format
        let timeParts = messageTime.split(':');
        let hours = parseInt(timeParts[0], 10);
        let minutes = parseInt(timeParts[1], 10);
        let ampm = hours >= 12 ? 'PM' : 'AM';
        hours = hours % 12;
        hours = hours ? hours : 12; // Handle midnight (00:00) as 12 AM
        let formattedTime = hours + ':' + (minutes < 10 ? '0' : '') + minutes + ' ' + ampm;

        // Check if the date is different from the last message's date to display a date divider
        if (messageDate !== currentDate) {
            currentDate = messageDate; // Update the current date
            allmessagehtml += `<div class="date-divider text-center my-2"><small>${currentDate}</small></div>`; // Display date divider
        }

        // Set the user information (avatar and username) for each message
        let useravatar = '';
        let username = '';

        if (message.user && message.user.profile_image) {
            useravatar = `
                <div class="flex-shrink-0 avatar avatar-xs me-2">
                    <img class="avatar-img rounded-circle" height="35px" width="35px" src="${message.user.profile_image}" alt="">
                </div>`;
        }

        if (message.user && message.user.username) {
            username = `<strong>${message.user.username}</strong>`;
        }

        // Check if the message contains any text
        let usermessage = (message.message == null) ? "" : message.message;

        // Check if the message contains any media (image)
        let imagedata = "";
        if (message.media && message.media.trim() !== "") {
            imagedata = `<img src="${message.media}" class="img-fluid rounded message-image" width="200px" height="100px">`;
        }

        // Compile the HTML for each message
        allmessagehtml += `
        <div class="d-flex mb-1 ${alignmessage == 'end' ? 'justify-content-end' : ''}">
            ${alignmessage == 'start' ? useravatar : ''}
            <div class="flex-grow-1 ${alignmessage == 'end' ? 'text-end' : ''}">
                ${username} <!-- Username is shown for both sent and received messages -->
                <div class="d-flex flex-column align-items-${alignmessage}">
                    ${imagedata}
                    <div class=" rounded-2 ${bgcolor}">${usermessage}</div>
                    <div class="small my-2 text-muted">${formattedTime}</div> <!-- Display formatted time in AM/PM format -->
                </div>
            </div>
            ${alignmessage == 'end' ? useravatar : ''}
        </div>
        `;
    });

    // After processing all the messages, update the chat content
    $('.chatcontent').html(allmessagehtml);
}
</script>
@endsection
