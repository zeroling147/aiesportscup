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
                    <h4 class="card-title ">Edit Organization</h4>
                </div>

                <div class="card-body">
                    <div class="container">
                       <div class="row">
                        <div class="col-md-8 offset-md-2">
                          
    
                            <form id="tournament-form" class="my-2 py-2">
                                @csrf
    
                                <!-- Step 1: Select Organization -->
                                <div class="form-section current" id="step-1">
                                   
                                    <div class="form-group mb-3">
                                        <label for="name">Organization Name</label>
                                        <input type="text" name="name" id="name" class="form-control" required value="{{$organization->name}}">
                                        <div class="invalid-feedback">Please enter an organization name.</div>
                                    </div>
                                    <input type="hidden" name="org_id" value="{{$organization->id}}">
                                    <div class="form-group mb-3">
                                        <label>Organization Type</label><br>
                                        <div class="form-check form-check-inline">
                                            <input type="radio" class="form-check-input" id="personal" name="type" value="1" required {{$organization->type=='1'?'checked':''}}>
                                            <label class="form-check-label" for="personal">Personal</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input type="radio" class="form-check-input" id="business" name="type" value="2" required {{$organization->type=='2'?'checked':''}}>
                                            <label class="form-check-label" for="business">Business</label>
                                        </div>
                                        <div class="invalid-feedback d-block" id="type-error"></div>
                                    </div>
    
                                    <div class="form-group mb-3">
                                        <label for="logo">Organization Logo</label>
                                        <input type="file" name="logo" id="logo" class="form-control" accept="image/*" >
                                        <div class="invalid-feedback">Please upload an organization logo.</div>
                                        @if (!empty($organization->logo))
                                            <img src="{{getMedia($organization->logo)}}" alt="" width="100%">
                                        @endif
                                    </div>
    
                                    <div class="form-group mb-3">
                                        <label for="description">Description</label>
                                        <textarea name="description" id="description" class="form-control" rows="4" required>{{$organization->description}}</textarea>
                                        <div class="invalid-feedback">Please provide a description.</div>
                                    </div>
                                  
                                    <button type="submit" class="btn w-100 btn-primary next-btn">Update</button>
                                </div>
    
                                <!-- Step 2: Select Game -->
                                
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

