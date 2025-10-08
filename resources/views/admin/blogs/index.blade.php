@extends('layouts.master')

@section('title')
    {{ __($pageTitle) }}
@endsection

@section('extracsslibrary')
    <link rel="stylesheet" href="{{asset('assets/js/bootstrap.bundle.min.js')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        #myTable_filter {
            float: right;
        }
        .blog-stats {
            padding: 20px 0;
        }
        
        /* Stats Cards */
        .stats-card {
            background: #fff;
            border-radius: 15px;
            padding: 30px 25px;
            height: 100%;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            border: 1px solid #f0f0f0;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        
        .stats-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: #e9ecef;
            transition: all 0.3s ease;
        }
        
        .stats-card.stats-primary::before {
            background: linear-gradient(135deg, #007bff, #0056b3);
        }
        
        .stats-card.stats-success::before {
            background: linear-gradient(135deg, #28a745, #1e7e34);
        }
        
        .stats-card.stats-warning::before {
            background: linear-gradient(135deg, #ffc107, #e0a800);
        }
        
        .stats-card.stats-info::before {
            background: linear-gradient(135deg, #17a2b8, #117a8b);
        }
        
        .stats-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            font-size: 1.8rem;
            color: white;
            position: relative;
        }
        
        .stats-primary .stats-icon {
            background: linear-gradient(135deg, #007bff, #0056b3);
        }
        
        .stats-success .stats-icon {
            background: linear-gradient(135deg, #28a745, #1e7e34);
        }
        
        .stats-warning .stats-icon {
            background: linear-gradient(135deg, #ffc107, #e0a800);
        }
        
        .stats-info .stats-icon {
            background: linear-gradient(135deg, #17a2b8, #117a8b);
        }
        
        .stats-content {
            text-align: left;
        }
        
        .stats-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #2c3e50;
            margin: 0 0 8px 0;
            line-height: 1;
        }
        
        .stats-label {
            font-size: 1rem;
            color: #6c757d;
            font-weight: 500;
            margin: 0 0 15px 0;
        }
        
        .stats-progress {
            height: 4px;
            background: #f8f9fa;
            border-radius: 2px;
            overflow: hidden;
            margin-top: 15px;
        }
        
        .progress-bar {
            height: 100%;
            border-radius: 2px;
            transition: width 1.5s ease;
            width: 0%;
        }
        
        .progress-bar.bg-primary {
            background: linear-gradient(135deg, #007bff, #0056b3);
        }
        
        .progress-bar.bg-success {
            background: linear-gradient(135deg, #28a745, #1e7e34);
        }
        
        .progress-bar.bg-warning {
            background: linear-gradient(135deg, #ffc107, #e0a800);
        }
        
        .progress-bar.bg-info {
            background: linear-gradient(135deg, #17a2b8, #117a8b);
        }
        
        /* Animation */
        .stats-card.animate {
            animation: slideInUp 0.6s ease forwards;
        }
        
        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .stats-card {
                padding: 25px 20px;
                margin-bottom: 20px;
            }
            
            .stats-number {
                font-size: 2rem;
            }
            
            .stats-icon {
                width: 50px;
                height: 50px;
                font-size: 1.5rem;
            }
        }
        .img-thumbnail {
            border-radius: 8px;
            object-fit: cover;
        }
        .table-hover tbody tr:hover {
            background-color: rgba(0,0,0,0.02);
        }
        .actions-btns {
            display: flex;
            gap: 5px;
        }
        .actions-btns a {
            padding: 5px 10px;
            border-radius: 5px;
            color: white;
            text-decoration: none;
        }
        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.765rem;
            border-radius: 0.2rem;
        }
        .dataTables_wrapper .dataTables_length, 
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 15px;
        }
        .filter-card {
            margin-bottom: 20px;
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 10px;
            padding: 15px;
            transition: all 0.3s ease;
        }
        .filter-card.border-primary {
            border-color: #007bff !important;
            background: #f8fbff;
        }
        .filter-card.border-light {
            border-color: #e9ecef !important;
        }
        .blog-title {
            font-weight: 600;
            color: #333;
        }
        .blog-title a {
            color: #333;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .blog-title a:hover {
            color: #2c7be5;
        }
    </style>
@endsection

@section('main_content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0 text-gray-800">Blog Management</h1>
           @can('add-blog')
                <a href="{{route('admin.blogs.create')}}" class="btn btn-primary text-white">
                    <i class="fas fa-plus-circle mr-1"></i> Create New Blog
                </a>
           @endcan
        </div>

        <!-- Blog Stats Row -->
        <div class="row blog-stats">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stats-card stats-primary">
                    <div class="stats-icon">
                        <i class="fas fa-blog"></i>
                    </div>
                    <div class="stats-content">
                        <h3 class="stats-number" data-count="{{ \App\Models\Blog::count() }}">0</h3>
                        <p class="stats-label">Total Blogs</p>
                        <div class="stats-progress">
                            <div class="progress-bar bg-primary"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stats-card stats-success">
                    <div class="stats-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stats-content">
                        <h3 class="stats-number" data-count="{{ \App\Models\Blog::where('status', 1)->count() }}">0</h3>
                        <p class="stats-label">Published</p>
                        <div class="stats-progress">
                            <div class="progress-bar bg-success"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stats-card stats-warning">
                    <div class="stats-icon">
                        <i class="fas fa-edit"></i>
                    </div>
                    <div class="stats-content">
                        <h3 class="stats-number" data-count="{{ \App\Models\Blog::where('status', 0)->count() }}">0</h3>
                        <p class="stats-label">Drafts</p>
                        <div class="stats-progress">
                            <div class="progress-bar bg-warning"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stats-card stats-info">
                    <div class="stats-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="stats-content">
                        <h3 class="stats-number" data-count="{{ \App\Models\Blog::whereMonth('created_at', date('m'))->count() }}">0</h3>
                        <p class="stats-label">This Month</p>
                        <div class="stats-progress">
                            <div class="progress-bar bg-info"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Advanced Filter Section -->
        <div class="card shadow-sm mb-4 filter-card">
        <h5 class="card-title p-3 mb-1 border-bottom">Advanced Filters</h5>
            <div class="card-body">
                
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="status-filter">Status</label>
                            <select id="status-filter" class="form-control">
                                <option value="">All</option>
                                <option value="1">Published</option>
                                <option value="0">Draft</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="date-filter">Date Range</label>
                            <select id="date-filter" class="form-control">
                                <option value="">All Time</option>
                                <option value="today">Today</option>
                                <option value="week">This Week</option>
                                <option value="month">This Month</option>
                                <option value="year">This Year</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="tag-filter">Search by Tag</label>
                            <input type="text" id="tag-filter" class="form-control" placeholder="Enter tag...">
                        </div>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <div class="w-100">
                            <button id="apply-filters" class="btn btn-primary w-100 mb-2">
                                <i class="fas fa-filter mr-1"></i> Apply Filters
                            </button>
                            <button id="clear-filters" class="btn btn-outline-secondary w-100">
                                <i class="fas fa-times mr-1"></i> Clear Filters
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Blog Table Card -->
        <div class="card shadow-sm">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <h3 class="mb-0"><i class="fas fa-list mr-2"></i> All Blog Posts</h3>
                <div class="btn-group">
                    <button type="button" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-file-excel mr-1"></i> Export
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="refresh-table">
                        <i class="fas fa-sync-alt mr-1"></i> Refresh
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="myTable" class="table table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th width="5%">#</th>
                                <th width="25%">Title</th>
                                <th width="15%">Image</th>
                                <th width="10%">Author</th>
                                <th width="10%">Status</th>
                                <th width="15%">Created At</th>
                                <th width="15%">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- DataTables will fill this -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('extraJs')
<script type="text/javascript" src="{{asset('assets/js/jquery.dataTables.min.js')}}"></script>
<script>
    $(document).ready(function () {
        // Initialize DataTable
        var table = $('#myTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('admin.blogs.list') }}",
                error: function(xhr, error, thrown) {
                    console.log('DataTables error:', error);
                    // Show friendly message to user
                    $('#myTable_processing').html('<div class="alert alert-danger">Error loading data. Please try refreshing the page.</div>');
                }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex' },
                { 
                    data: 'title', 
                    name: 'title',
                    render: function (data, type, row) {
                        return '<div class="blog-title">' + 
                               '<a href="' + "{{ route('admin.blogs.edit', '') }}/" + row.id + '">' + data + '</a>' +
                               '</div>';
                    }
                },
                { 
                    data: 'image', 
                    name: 'image',
                    render: function (data, type, full, meta) {
                        return data;
                    }
                },
                { data: 'author', name: 'author' },
                { 
                    data: 'status', 
                    name: 'status',
                    render: function (data, type, full, meta) {
                        return data;
                    }
                },
                { data: 'created_at', name: 'created_at' },
                { 
                    data: 'action', 
                    name: 'action', 
                    orderable: false, 
                    searchable: false
                }
            ],
            order: [[5, 'desc']], // Order by created_at desc by default
            language: {
                search: "<i class='fas fa-search'></i>",
                searchPlaceholder: "Search blogs...",
                processing: "<div class='spinner-border text-primary' role='status'><span class='sr-only'>Loading...</span></div>",
                paginate: {
                    first: '<i class="fas fa-angle-double-left"></i>',
                    previous: '<i class="fas fa-angle-left"></i>',
                    next: '<i class="fas fa-angle-right"></i>',
                    last: '<i class="fas fa-angle-double-right"></i>'
                }
            }
        });

        // Refresh button
        $('#refresh-table').on('click', function() {
            table.ajax.reload();
        });

        // Apply filters
        $('#apply-filters').on('click', function() {
            var statusFilter = $('#status-filter').val();
            var dateFilter = $('#date-filter').val();
            var tagFilter = $('#tag-filter').val();
            
            // Show loading state
            $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Applying...');
            
            // Update the AJAX URL with filter parameters
            table.ajax.url("{{ route('admin.blogs.list') }}" + 
                "?status_filter=" + encodeURIComponent(statusFilter) +
                "&date_filter=" + encodeURIComponent(dateFilter) +
                "&tag_filter=" + encodeURIComponent(tagFilter)
            ).load(function() {
                // Reset button state
                $('#apply-filters').prop('disabled', false).html('<i class="fas fa-filter mr-1"></i> Apply Filters');
                
                // Show filter indicator if any filters are active
                var hasActiveFilters = statusFilter || dateFilter || tagFilter;
                if (hasActiveFilters) {
                    $('.filter-card').addClass('border-primary').removeClass('border-light');
                    $('.card-title').html('Advanced Filters <span class="badge bg-primary">Active</span>');
                } else {
                    $('.filter-card').removeClass('border-primary').addClass('border-light');
                    $('.card-title').html('Advanced Filters');
                }
            });
        });

        // Clear filters
        $('#clear-filters').on('click', function() {
            // Reset all filter inputs
            $('#status-filter').val('');
            $('#date-filter').val('');
            $('#tag-filter').val('');
            
            // Show loading state
            $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Clearing...');
            
            // Reset table to original URL without parameters
            table.ajax.url("{{ route('admin.blogs.list') }}").load(function() {
                // Reset button state
                $('#clear-filters').prop('disabled', false).html('<i class="fas fa-times mr-1"></i> Clear Filters');
                
                // Remove filter indicator
                $('.filter-card').removeClass('border-primary').addClass('border-light');
                $('.card-title').html('Advanced Filters');
            });
        });

        // Allow Enter key to apply filters in tag input
        $('#tag-filter').on('keypress', function(e) {
            if (e.which === 13) { // Enter key
                e.preventDefault();
                $('#apply-filters').click();
            }
        });

        // Animate stat numbers and progress bars on page load
        function animateStats() {
            $('.stats-number').each(function(index) {
                const $this = $(this);
                const $card = $this.closest('.stats-card');
                const $progressBar = $card.find('.progress-bar');
                const countTo = parseInt($this.attr('data-count')) || 0;
                
                // Add animate class for card slide-in effect
                setTimeout(function() {
                    $card.addClass('animate');
                    
                    // Animate the number counter
                    $({ counter: 0 }).animate({ counter: countTo }, {
                        duration: 1500,
                        easing: 'swing',
                        step: function() {
                            $this.text(Math.ceil(this.counter));
                        },
                        complete: function() {
                            $this.text(countTo);
                        }
                    });
                    
                    // Animate the progress bar
                    setTimeout(function() {
                        $progressBar.css('width', '100%');
                    }, 500);
                    
                }, index * 150); // 150ms delay between each card
            });
        }

        // Trigger animation when page loads
        setTimeout(function() {
            animateStats();
        }, 300);
    });
</script>
@endsection 