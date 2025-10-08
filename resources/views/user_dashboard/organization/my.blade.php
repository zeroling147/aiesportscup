@extends('layouts.userdashbaord')

@section('title', __($page_title))

@section('main_content')
<div class="container-fluid">
    <!-- Breadcrumb -->
    <div class="row">
        <div class="col-12">
            <div class="card bg-light-info shadow-none position-relative overflow-hidden mb-4">
                <div class="card-body px-4 py-3">
                    <div class="row align-items-center">
                        <div class="col-9">
                            <h4 class="card-title fw-semibold mb-1">My Organizations</h4>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0 pb-0">
                                    <li class="breadcrumb-item">
                                        <a href="{{ route('dashboard.index') }}" class="text-muted">
                                            <i class="fas fa-home me-1"></i>Dashboard
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item text-primary active" aria-current="page">My Organizations</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="col-3 text-end">
                            <a href="{{ route('dashboard.createOrganization') }}" class="btn btn-primary">
                                <i class="fas fa-plus-circle me-2"></i>Create Organization
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow-sm">
                <div class="card-header pb-2 d-flex justify-content-between align-items-center bg-gradient-primary text-white">
                    <h4 class="fs-20 mb-0"><i class="fas fa-building me-2"></i> Organizations</h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center" style="width: 50px">#</th>
                                    <th class="text-center">Organization Name</th>
                                    <th class="text-center">Logo</th>
                                    <th class="text-center">Type</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($organizations as $organization)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ms-3">
                                                    <h6 class="mb-0">{{ $organization->name }}</h6>
                                                    <small class="text-muted">{{ Str::limit($organization->description, 50) }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <img src="{{ getMedia($organization->logo) }}" alt="{{ $organization->name }}" 
                                                class="rounded-circle" style="width: 50px; height: 50px; object-fit: cover;">
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-{{ $organization->type == 1 ? 'info' : 'primary' }}">
                                                {{ $organization->type == 1 ? 'Personal' : 'Business' }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-success">Active</span>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('dashboard.editOrganization', $organization->id) }}" 
                                                   class="btn btn-sm btn-primary" 
                                                   data-bs-toggle="tooltip" 
                                                   title="Edit Organization">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a type="button" 
                                                        class="btn btn-sm btn-danger delete_org" 
                                                        data-id="{{ $organization->id }}"
                                                        data-name="{{ $organization->name }}"
                                                        data-bs-toggle="tooltip" 
                                                        title="Delete Organization">
                                                    <i class="fas fa-trash"></i>
                                            </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <div class="d-flex flex-column align-items-center">
                                                <i class="fas fa-building fa-3x text-muted mb-3"></i>
                                                <h5 class="text-muted">No Organizations Found</h5>
                                                <p class="text-muted">Create your first organization to get started</p>
                                                <a href="{{ route('dashboard.createOrganization') }}" class="btn btn-primary">
                                                    <i class="fas fa-plus-circle me-2"></i>Create Organization
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('extraJs')
<script>
    $(document).ready(function() {
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });

        // Delete organization confirmation
        $('.delete_org').click(function() {
            var id = $(this).data('id');
            var name = $(this).data('name');

            Swal.fire({
                title: 'Delete Organization?',
                html: `Are you sure you want to delete <strong>${name}</strong>?<br>This action cannot be undone.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Add your delete AJAX call here
                    $.ajax({
                        url: "{{route('webapi.deleteOrganization')}}",
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            org_id:id
                        },
                        success: function(response) {
                            if(response.status == 200) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Deleted!',
                                    text: response.message,
                                    showConfirmButton: false,
                                    timer: 1500
                                }).then(() => {
                                    window.location.reload();
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error!',
                                    text: response.message
                                });
                            }
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: 'Something went wrong. Please try again.'
                            });
                        }
                    });
                }
            });
        });
    });
</script>
@endsection
