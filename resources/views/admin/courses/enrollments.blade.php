@extends('layouts.master')

@section('title', $pageTitle)

@section('main_content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="row">
        <div class="col-12">
            <div class="page-header d-flex justify-content-between align-items-center">
                <h3 class="page-title">{{ $pageTitle }}</h3>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard.index') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Course Enrollments</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Enrollments</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-graduation-cap fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Active Students</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['active'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Completed</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['completed'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-trophy fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Cancelled</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['cancelled'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-times-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Courses Grid -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Courses & Student Enrollments</h6>
                </div>
                <div class="card-body">
                    @if($courses->count() > 0)
                        <div class="row">
                            @foreach($courses as $course)
                                <div class="col-xl-4 col-lg-6 col-md-6 mb-4">
                                    <div class="card border-left-primary shadow h-100">
                                        <div class="card-body">
                                            <!-- Course Image -->
                                            <div class="text-center mb-3">
                                                @if($course->cover_image)
                                                    <img src="{{ getMedia($course->cover_image) }}" alt="{{ $course->title }}" class="img-fluid rounded" style="height: 120px; width: 100%; object-fit: cover;">
                                                @else
                                                    <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 120px;">
                                                        <i class="fas fa-book fa-3x text-gray-400"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            
                                            <!-- Course Info -->
                                            <h5 class="card-title text-primary">{{ $course->title }}</h5>
                                            <p class="card-text text-muted small">{{ Str::limit($course->description, 100) }}</p>
                                            
                                            <!-- Course Stats -->
                                            <div class="row text-center mb-3">
                                                <div class="col-6">
                                                    <div class="border-right">
                                                        <div class="h6 mb-0 text-primary">{{ $course->enrollments_count }}</div>
                                                        <small class="text-muted">Total</small>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="h6 mb-0 text-success">{{ $course->active_enrollments_count }}</div>
                                                    <small class="text-muted">Active</small>
                                                </div>
                                            </div>
                                            
                                            <!-- Status Badges -->
                                            <div class="mb-3">
                                                @if($course->active_enrollments_count > 0)
                                                    <span class="badge badge-success mr-1">{{ $course->active_enrollments_count }} Active</span>
                                                @endif
                                                @if($course->completed_enrollments_count > 0)
                                                    <span class="badge badge-info mr-1">{{ $course->completed_enrollments_count }} Completed</span>
                                                @endif
                                                @if($course->cancelled_enrollments_count > 0)
                                                    <span class="badge badge-warning mr-1">{{ $course->cancelled_enrollments_count }} Cancelled</span>
                                                @endif
                                            </div>
                                            
                                            <!-- Action Buttons -->
                                            <div class="text-center">
                                                <a href="{{ route('admin.courses.students.manage', $course->id) }}" class="btn btn-primary btn-sm">
                                                    <i class="fas fa-users mr-1"></i>View Students
                                                </a>
                                                <a href="{{ route('admin.courses.edit', $course->id) }}" class="btn btn-outline-secondary btn-sm">
                                                    <i class="fas fa-edit mr-1"></i>Edit Course
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-book fa-3x text-gray-400 mb-3"></i>
                            <h5 class="text-muted">No Courses Found</h5>
                            <p class="text-muted">Create your first course to start managing student enrollments.</p>
                            <a href="{{ route('admin.courses.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus mr-2"></i>Create Course
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Course Students Modal -->
<div class="modal fade" id="courseStudentsModal" tabindex="-1" role="dialog" aria-labelledby="courseStudentsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="courseStudentsModalLabel">Course Students</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="courseStudentsContent">
                    <div class="text-center">
                        <div class="spinner-border" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
$(document).ready(function() {
    console.log('Document ready, jQuery loaded:', typeof $ !== 'undefined');
});

function viewCourseStudents(courseId, courseTitle) {
    console.log('viewCourseStudents called with:', courseId, courseTitle);
    
    $('#courseStudentsModalLabel').text(courseTitle + ' - Students');
    $('#courseStudentsModal').modal('show');
    
    // Show loading
    $('#courseStudentsContent').html(`
        <div class="text-center">
            <div class="spinner-border" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
    `);
    
    // Fetch course students
    $.ajax({
        url: `/admin/courses/${courseId}/students`,
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'Accept': 'application/json'
        },
        beforeSend: function() {
            console.log('AJAX request starting...');
        },
        success: function(response) {
            console.log('AJAX success:', response);
            let content = '';
            
            if (response.enrollments && response.enrollments.length > 0) {
                content = `
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                    <th>Enrolled Date</th>
                                    <th>Notes</th>
                                </tr>
                            </thead>
                            <tbody>
                `;
                
                response.enrollments.forEach(function(enrollment) {
                    let statusBadge = '';
                    switch(enrollment.status) {
                        case 'active':
                            statusBadge = '<span class="badge badge-success">Active</span>';
                            break;
                        case 'completed':
                            statusBadge = '<span class="badge badge-info">Completed</span>';
                            break;
                        case 'cancelled':
                            statusBadge = '<span class="badge badge-danger">Cancelled</span>';
                            break;
                        default:
                            statusBadge = '<span class="badge badge-secondary">Unknown</span>';
                    }
                    
                    content += `
                        <tr>
                            <td>${enrollment.user ? enrollment.user.name : 'N/A'}</td>
                            <td>${enrollment.user ? enrollment.user.email : 'N/A'}</td>
                            <td>${statusBadge}</td>
                            <td>${enrollment.enrolled_at ? new Date(enrollment.enrolled_at).toLocaleDateString() : 'N/A'}</td>
                            <td>${enrollment.notes || 'No notes'}</td>
                        </tr>
                    `;
                });
                
                content += `
                            </tbody>
                        </table>
                    </div>
                `;
            } else {
                content = `
                    <div class="text-center py-4">
                        <i class="fas fa-users fa-3x text-gray-400 mb-3"></i>
                        <h5 class="text-muted">No Students Enrolled</h5>
                        <p class="text-muted">This course doesn't have any enrolled students yet.</p>
                    </div>
                `;
            }
            
            $('#courseStudentsContent').html(content);
        },
        error: function(xhr, status, error) {
            console.log('AJAX error:', xhr, status, error);
            $('#courseStudentsContent').html(`
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    Error loading student data. Please try again.
                </div>
            `);
        }
    });
}
</script>
@endsection