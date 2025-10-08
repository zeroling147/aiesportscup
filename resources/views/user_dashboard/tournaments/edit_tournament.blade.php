@extends('layouts.userdashbaord')

@section('title', __('Edit Organization'))
@section('extracsslibrary')
 
@endsection
@section('main_content')
<div class="container-fluid content-inner pb-0">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header border-bottom pb-3">
                    <h4 class="card-title ">Edit Tournament</h4>
                </div>

                <div class="card-body">
                    <div class="container">
                       <div class="row">
                            <div class="col-md-8 offset-md-2">
                          
    
                                <form action="{{ route('admin.tournaments.update', $tournament->id) }}" method="post" enctype="multipart/form-data" id="update_tournament">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="tournamentName">Tournament Name</label>
                                            <input type="text" class="form-control my-2" id="tournamentName" name="name" value="{{ $tournament->name }}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="banner">Banner</label>
                                            <input type="file" class="form-control" id="banner" name="banner">
                                            @if (!empty($tournament->banner))
                                                <a href="{{ getMedia($tournament->banner) }}" target="_blank">View Old Banner</a>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="row mt-3">
                                        <div class="col-md-6">
                                            <label for="startDate">Start Date</label>
                                            <input type="date" class="form-control" id="startDate" name="dateIni" required min="{{ date('Y-m-d') }}" value="{{ $tournament->dateIni }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="startTime">Start Time</label>
                                            <input type="time" class="form-control" id="startTime" name="start_time" required value="{{ $tournament->start_time }}">
                                        </div>
                                    </div>

                                    <div class="row mt-3">
                                        <div class="col-md-12">
                                            <label for="aboutSection">About Section</label>
                                            <textarea class="form-control" id="summernote" name="description" rows="5" required>{!! $tournament->description !!}</textarea>
                                        </div>
                                    </div>

                                    <div class="row mt-4">
                                        <div class="col-md-12">
                                            <button class="btn btn-success" type="submit">Update</button>
                                            {{-- <a href="{{ route('dashboard.my-tournaments') }}" class="btn btn-danger">Back</a> --}}
                                        </div>
                                    </div>
                                </form>
                            </div>
                       </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('extraJs')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function () {
        $('#tournament-form').submit(function (e) {
            e.preventDefault();
    
            // Disable button and show loading
            $('button[type="submit"]').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Updating...');
    
            // Clear previous validation styles
            $('input, textarea').removeClass('is-invalid');
            $('#type-error').text('');
    
            // Validate required fields
            const name = $('#name').val().trim();
            const description = $('#description').val().trim();
            const type = $('input[name="type"]:checked').val();
    
            if (name === '') {
                $('#name').addClass('is-invalid').focus();
                showError('Organization name is required');
                return restoreButton();
            }
    
            if (!type) {
                $('#type-error').text('Please select an organization type');
                showError('Organization type is required');
                return restoreButton();
            }
    
            if (description === '') {
                $('#description').addClass('is-invalid').focus();
                showError('Description is required');
                return restoreButton();
            }
    
            const formData = new FormData(this);
    
            Swal.fire({
                title: 'Updating Organization',
                text: 'Please wait...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });
    
            $.ajax({
                type: 'POST',
                url: "{{ route('webapi.updateorganization') }}", // ✅ Adjust this if dynamic
                data: formData,
                contentType: false,
                processData: false,
                success: function (response) {
                   if(response.status==200)
                   {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message || 'Organization updated successfully!',
                    }).then(() => {
                        window.location.href = "{{ route('dashboard.my-organizations') }}"; // ✅ Redirect
                    });
                   }
                   else
                   {
                    Swal.fire({
                        icon: 'error',
                        title: 'error',
                        text: response.message,
                    }).then(() => {
                        
                    });
                   }
                },
                error: function (xhr) {
                    console.error(xhr.responseText);
                    restoreButton();
    
                    try {
                        const res = JSON.parse(xhr.responseText);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: res.message || Object.values(res.errors)[0][0] || 'Something went wrong.'
                        });
                    } catch {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'An error occurred. Please try again.'
                        });
                    }
                }
            });
    
            // Utility
            function restoreButton() {
                $('button[type="submit"]').prop('disabled', false).text('Update');
                return false;
            }
    
            function showError(msg) {
                Swal.fire({ icon: 'error', title: 'Validation Error', text: msg });
            }
        });
    });
</script>
    
@endsection

