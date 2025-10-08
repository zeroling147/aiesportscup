@extends('layouts.userdashbaord')

@section('title', __('My Portfolio'))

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
                                <h4 class="card-title fw-semibold mb-1">Portfolio Management</h4>
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb mb-0 pb-0">
                                        <li class="breadcrumb-item">
                                            <a href="{{ route('dashboard.index') }}" class="text-muted">
                                                <i class="fas fa-home me-1"></i>Dashboard
                                            </a>
                                        </li>
                                        <li class="breadcrumb-item text-primary active" aria-current="page">My Portfolio</li>
                                    </ol>
                                </nav>
                            </div>
                            <div class="col-3">
                                <div class="text-end">
                                    <a href="{{ route('dashboard.createportfolio') }}" class="btn btn-primary">
                                        <i class="fas fa-plus-circle me-1"></i> Add New Portfolio
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Portfolio Section -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card shadow-sm">
                    <div class="card-header pb-2 d-flex justify-content-between align-items-center bg-gradient-primary text-white">
                        <h4 class="fs-20 mb-0"><i class="fas fa-images me-2"></i> My Portfolio</h4>
                    </div>
                    <div class="card-body pt-4">
                        <meta name="csrf-token" content="{{ csrf_token() }}">
                        
                        <!-- Filters -->
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-search"></i></span>
                                    <input type="text" class="form-control" id="portfolio-search" placeholder="Search portfolios...">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-filter"></i></span>
                                    <select class="form-select" id="type-filter">
                                        <option value="">All Types</option>
                                        <option value="1">Images</option>
                                        <option value="2">Videos</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Portfolio Table -->
                        <div class="table-responsive">
                            @if (!empty($portfolios) && count($portfolios) > 0)
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center" style="width: 100px;">Preview</th>
                                        <th>Title</th>
                                        <th>Type</th>
                                        <th>Description</th>
                                        <th class="text-center" style="width: 150px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="portfolio-table-body">
                                    @foreach ($portfolios as $portfolio)
                                    <tr class="portfolio-row" data-type="{{ $portfolio->media_type }}">
                                        <td class="text-center">
                                            <div class="media-preview-container bg-light rounded d-flex align-items-center justify-content-center mx-auto" style="width: 80px; height: 60px; overflow: hidden;">
                                                @if ($portfolio->media_type == 1)
                                                    <img src="{{ getMedia($portfolio->media) }}" alt="{{ $portfolio->title }}" class="img-fluid" style="max-height: 100%; width: 100%; object-fit: cover;">
                                                @else
                                                    <div class="position-relative w-100 h-100">
                                                        <img src="{{ getMedia($portfolio->thumbnail) }}" alt="{{ $portfolio->title }}" class="img-fluid" style="max-height: 100%; width: 100%; object-fit: cover;">
                                                        <div class="position-absolute top-50 start-50 translate-middle">
                                                            <i class="fas fa-play-circle text-white" style="font-size: 1.5rem;"></i>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <h6 class="mb-0">{{ $portfolio->title }}</h6>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">
                                                <i class="fas fa-{{ $portfolio->media_type == 1 ? 'image' : 'video' }} me-1"></i>
                                                {{ $portfolio->media_type == 1 ? 'Image' : 'Video' }}
                                            </span>
                                        </td>
                                        <td>
                                            <p class="mb-0 small text-muted">
                                                {{ Str::limit($portfolio->description, 100) ?: 'No description available' }}
                                            </p>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <a href="{{ route('dashboard.editportfolio', $portfolio) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button class="btn btn-sm btn-outline-danger deleteportfolio" data-portfolio_id="{{ $portfolio->id }}" title="Delete">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @else
                            <div class="text-center py-5">
                                <i class="fas fa-images text-muted" style="font-size: 4rem;"></i>
                                <h5 class="mt-3">No portfolio items found</h5>
                                <p class="text-muted">Start building your portfolio by adding your first item!</p>
                                <a href="{{ route('dashboard.createportfolio') }}" class="btn btn-primary mt-2">
                                    <i class="fas fa-plus-circle"></i> Add Your First Portfolio Item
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
    $(document).ready(function() {
        // Portfolio search functionality
        $("#portfolio-search").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $(".portfolio-row").filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });
        
        // Type filter
        $("#type-filter").on("change", function() {
            var selectedType = $(this).val();
            if (selectedType === "") {
                $(".portfolio-row").show();
            } else {
                $(".portfolio-row").hide();
                $(".portfolio-row[data-type='" + selectedType + "']").show();
            }
        });

        // Delete portfolio item
        $(".deleteportfolio").click(function(e) {
            e.preventDefault();
            var that = $(this);
            var portfolio_id = that.data('portfolio_id');

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel',
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: 'POST',
                        url: "{{ route('webapi.deleteportfolio') }}",
                        data: { portfolio_id: portfolio_id },
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            Swal.fire({
                                icon: "success",
                                title: "Deleted!",
                                text: response.message,
                                showConfirmButton: false,
                                timer: 3000
                            });
                            setTimeout(function() {
                                window.location.reload();
                            }, 3000);
                        },
                        error: function(xhr, status, error) {
                            console.error(xhr.responseText);
                            Swal.fire({
                                icon: "error",
                                title: "Error",
                                text: "Something went wrong! Portfolio item could not be deleted.",
                            });
                        }
                    });
                }
            });
        });
    });
</script>
@endsection
