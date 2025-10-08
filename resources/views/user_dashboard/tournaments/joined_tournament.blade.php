@extends('layouts.userdashbaord')

@section('title', __('Add New Game'))
@section('extracsslibrary')
<style>
     .tournament-card {
    
      border-radius: 15px;
      margin-bottom: 20px;
      padding: 20px;
      border: 1px solid
    }

    .tournament-img {
      width: 100px;
      height: auto;
      border-radius: 10px;
    }

    .status-complete {
      text-transform: lowercase;
     
      font-weight: bold;
    }

    .btn-detail {
      background-color: #d000ff;
    
      border: none;
    }

    .btn-started {
      background-color: #10c951;
     
      border: none;
    }

    .tournament-title {
      font-size: 1.2rem;
      font-weight: bold;
    }

    .create-btn {
      
  
      border: none;
    }

   
</style>
@endsection
@section('main_content')
<div class="container-fluid content-inner pb-0">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header border-bottom pb-3">
                    <h4 class="card-title ">My Tournaments</h4>
                </div>

                <div class="card-body">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-8 offset-md-2">
                                <a href="{{route('dashboard.createTournament')}}" class="btn btn-info text-light float-end my-4">Create Tournament </a>
                            </div>
                        </div>
                        @if (count($tournaments) > 0) 
                     
                            @foreach ($tournaments as $tournament )
                            <div class="row">
                                <div class="col-md-8 offset-md-2">
                                    <div class="tournament-card d-flex justify-content-between align-items-center">
                                        <div class="d-flex gap-3 align-items-center">
                                        <img src="{{getMedia($tournament->banner)}}" alt="Tournament Image" class="tournament-img">
                                        <div>
                                            <div class="tournament-title">{{$tournament->name}}</div>
                                            <div class="">📅 2024-06-13 🕛 00:00:00</div>
                                            <div class="">🌍 Regions: {{ $tournament->region ? $tournament->region->name : 'N/A' }}</div>
                                            <div class="">Required participants = {{$tournament->registration_participant_limit}}<br></div>
                                            <div >Joined  participants = {{($tournament->joined_participent!=0)?$tournament->joined_participent:'No user join this tournament yet'}}<br></div>

                                        </div>
                                        </div>
                                        <div class="text-end">
                                        <div class="status-complete">complete</div>
                                        <button class="btn btn-detail mt-2">Tournament Detail</button><br>
                                        <button class="btn btn-started mt-2">Tournament Is Started</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                            
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
@section('extraJs')
@section('extra_js')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>

        const custom_wizard = new window.Zangdar('#custom-wizard-form', {
            onStepChange: () => {
                onStepChange(custom_wizard, 'steps');
            },
            customValidation,
            onSubmit(e) {
                e.preventDefault(); // Prevent the default form submission
                let first_prize = $('#firstPrize').val();
                let second_prize = $('#secondPrize').val();
                let reward_sum = parseInt(first_prize) + parseInt(second_prize);
                let available_balance= {{ $user_balance }};


                if(parseInt(reward_sum)>parseInt(available_balance))
                {
                    Swal.fire({
                                icon: "error",
                                title: "Error",
                                text: "Your balance is not enough to cover the amount you are awarding.",
                                showConfirmButton: true,
                            });
                            return ;
                }
                let registration_participant_limit = $('#registration_participant_limit').val();
                if ((registration_participant_limit >= 120 || registration_participant_limit < 0) || registration_participant_limit == null || registration_participant_limit === "") {
                    alert('Participant limit must be a number between 0 and 120.');
                    $('#round').focus();
                    return ;
                }
                let bracketFormat = $('#bracketFormat').val();
                let format = $('#format').val();

                let round = $('#round').val();
                let minimum_team_players = $('#minimum_team_players').val();

                if (( bracketFormat==4) && (round == null || round === "")) {
                    alert('Number of round can not be empty when tournament is swiss tournament ');
                    return ;
                }
                if (( format==2) && (minimum_team_players == null || minimum_team_players === "")) {
                    alert('Minimum player in required to join tournament is required when tournament format is team vs team ');
                    return ;
                }
                // Create a FormData object and append all form fields
                var formElement = document.getElementById('custom-wizard-form');
                var formData = new FormData(formElement);
                console.log(formData);
                // Append additional data if necessary
                formData.append('_token', '{{ csrf_token() }}');

                // AJAX request to submit the form data
                $.ajax({
                    type: 'POST',
                    url: "{{ route('webapi.createtournament') }}",
                    data: formData,
                    contentType: false, // This is required for FormData
                    processData: false, // This is required for FormData
                    success: function(response) {
                        if (response.status == '200') {
                            var baseUrl = "{{ route('tournament_detail', ['id' => 'PLACEHOLDER']) }}";
                            Swal.fire({
                                icon: "success",
                                title: "Success",
                                text: response.message,
                                showConfirmButton: false,
                            });

                            setTimeout(function() {
                                // Replace 'PLACEHOLDER' with the actual ID from the response
                                var detailUrl = baseUrl.replace('PLACEHOLDER', response.data.id);
                                window.location.href = detailUrl;
                            }, 2000); // Adjust time as needed
                        } else {
                            Swal.fire({
                                icon: "error",
                                title: "Error while creating tournament",
                                text: response.message,
                                showConfirmButton: true,
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        // Handle error. For example, you can show an error message
                        console.error("Error creating tournament: ", xhr.responseText);
                        alert("Error creating tournament. Please try again.");
                    }
                });
            },
            onValidation(step, fields, form) {
                if (step.hasErrors()) {
                    // ...
                }
                // Here a treatment after HTML native validation...
            },
            customValidation(step, fields, form) {
                const formData = new FormData(form);

                 if (step.labeled('Add Info')) {
            const requiredFields = [
                { name: 'name', message: 'Tournament name is required.' },
                { name: 'dateIni', message: 'Start date is required.' },
                { name: 'start_time', message: 'Start time is required.' },
                { name: 'description', message: 'About section is required.' },
                { name: 'region_id', message: 'Region is required.' },
                { name: 'contact_option', message: 'How will your players contact you is required.' },
                { name: 'contact_value', message: 'Enter contact info is required.' },
            ];

            for (let field of requiredFields) {
                if (!formData.has(field.name) || !formData.get(field.name).trim()) {
                    alert(field.message);
                    return false; // Stop the form submission
                }
            }
            const regionSelectBox = document.getElementById('multipleregions');
            const isSelectedRegionCheckbox = document.getElementById('isSelectedRegion');
            const isSelectedRegionChecked = isSelectedRegionCheckbox ? isSelectedRegionCheckbox.checked : false;
            const selectedRegions = regionSelectBox ? regionSelectBox.selectedOptions : [];
            if(isSelectedRegionChecked && selectedRegions.length==0)
            {
                alert('Please select atleast region');
                return false;
            }
            return true;

            console.log("All required fields for 'Add Info' are valid.");
            // Proceed with form submission or further steps
        }
                // Validation for the "Select Organization" step
                else if (step.labeled('Select Organization')) {
                    if (!formData.has('org_id') || !formData.get('org_id')) {
                        alert("Please select an organization.");
                        return false;
                    }
                    return true;
                }
                // Validation for the "Select Game" step
                else if (step.labeled('Select Game')) {
                    if (!formData.has('game_id') || !formData.get('game_id')) {
                        alert("Please select a game.");
                        return false;
                    }
                    return true;
                } else {
                    return true;
                }
            }






        });
        $(document).ready(function() {
            $('#bracketFormat').on('change', function() {
                var that = $(this);
                var value = that.val();
                // Get the CSRF token from the meta tag
                if(value==4)
                {
                    $('.swissRound').removeClass('d-none');
                }
                else
                {
                    $('.swissRound').addClass('d-none');

                }
            });
        });
        $(document).ready(function() {
            $('#format').on('change', function() {
                var that = $(this);
                var value = that.val();
                // Get the CSRF token from the meta tag
                if(value==2)
                {
                    $('.minimumplayerdiv').removeClass('d-none');
                }
                else
                {
                    $('.minimumplayerdiv').addClass('d-none');

                }
            });
        });
        buildStepsBreadcrumb(custom_wizard, 'steps', custom_wizard.getBreadcrumb());
        $('.timezone').select2();

        function onStepChange(wizard, selector) {
            const steps = wizard.getBreadcrumb();
            buildStepsBreadcrumb(wizard, selector, steps);
        }

        function buildStepsBreadcrumb(wizard, element, steps) {
            const $steps = document.getElementById(element);
            $steps.innerHTML = '';
            var flag = 1;
            for (let label in steps) {
                if (steps.hasOwnProperty(label)) {
                    const $step = document.createElement('div');
                    $step.classList.add('step');
                    if (steps[label].active) {
                        $step.classList.add('active');
                    } else {
                        $step.classList.add('passive');
                    }

                    const $stepLeft = document.createElement('div');
                    $stepLeft.classList.add('step-left');

                    const $circle = document.createElement('div');
                    $circle.classList.add('circle');
                    $circle.textContent = flag++;

                    $stepLeft.appendChild($circle);

                    const $stepRight = document.createElement('div');
                    $stepRight.classList.add('step-right');

                    const $title = document.createElement('span');
                    $title.classList.add('title');
                    $title.textContent = steps[label].active ? label : label;

                    const $description = document.createElement('span');
                    $description.classList.add('description');
                    $description.textContent = steps[label].active ? "(Current Step)" : "Required";

                    $stepRight.appendChild($title);
                    $stepRight.appendChild($description);

                    $step.appendChild($stepLeft);
                    $step.appendChild($stepRight);

                    $steps.appendChild($step);
                }
            }
        }



        function customValidation(step, fields, form) {
            // Implement custom validation logic here
            return true; // Return true if validation passes, false otherwise
        }

        $(document).ready(function() {

            $('textarea').summernote({
                placeholder: 'Enter Details here',
                tabsize: 2,
                height: 120,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'underline', 'clear']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ]
            });

            $('.tournament-card').click(function() {
                var radioValue = $(this).data('radio');
                var that = $(this);


                var $checkbox = that.find('input[type="radio"]');


                if ($checkbox.length > 0) {

                    $checkbox.prop('checked', !$checkbox.prop('checked'));
                    console.log('Checkbox checked:', $checkbox.prop('checked'));
                } else {
                    console.log('Checkbox not found.');
                }
            });


            $('.game-card').click(function() {
                var radioValue = $(this).data('radio');
                var that = $(this);


                var $checkbox = that.find('input[type="radio"]');


                if ($checkbox.length > 0) {

                    $checkbox.prop('checked', !$checkbox.prop('checked'));
                    console.log('Checkbox checked:', $checkbox.prop('checked'));
                } else {
                    console.log('Checkbox not found.');
                }
            });


            $('input.starttime').timepicker({});


            $('#isReward').change(function() {
                if ($(this).is(':checked')) {
                    $('#prizeFields').slideDown();
                } else {
                    $('#prizeFields').slideUp();
                }
            });
            $('#isSelectedRegion').change(function() {
                if ($(this).is(':checked')) {
                    $('#selectedRegionData').slideDown();
                    $('#select2').select2();


                } else {
                    $('#selectedRegionData').slideUp();
                }
            });
            $('#select2').on('change', function() {
            var selectedValues = $(this).val();
            var selectedString = selectedValues ? selectedValues.join(', ') : '';
            $('#registeration_regions').val(selectedString);
        });
        });
    </script>
@endsection
@endsection
