@extends('layouts.master')

@section('title', 'Manage Course Students')

@section('main_content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-users mr-2"></i>Manage Students - {{ $course->title }}
        </h1>
        <a href="{{ route('admin.courses.enrollments') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i>Back to Courses
        </a>
    </div>

    <!-- Course Info Card -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Course Information</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h5 class="text-primary">{{ $course->title }}</h5>
                            <p class="text-muted">{{ $course->description }}</p>
                            <div class="row">
                                <div class="col-md-3">
                                    <small class="text-muted">Total Students:</small>
                                    <div class="h5 text-info">{{ $course->enrollments->count() }}</div>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted">Active:</small>
                                    <div class="h5 text-success">{{ $course->enrollments->where('status', 'active')->count() }}</div>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted">Completed:</small>
                                    <div class="h5 text-primary">{{ $course->enrollments->where('status', 'completed')->count() }}</div>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted">Cancelled:</small>
                                    <div class="h5 text-warning">{{ $course->enrollments->where('status', 'cancelled')->count() }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-right">
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addStudentModal">
                                <i class="fas fa-plus mr-1"></i>Add Student
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Students List -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Enrolled Students</h6>
        </div>
        <div class="card-body">
            @if($course->enrollments->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered" id="studentsTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Enrolled Date</th>
                                <th>Notes</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($course->enrollments as $enrollment)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="mr-3">
                                            @if($enrollment->user->avatar)
                                                <img src="{{ getMedia($enrollment->user->avatar) }}" alt="{{ $enrollment->user->name }}" class="rounded-circle" width="40" height="40">
                                            @else
                                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                    <span class="text-white font-weight-bold">{{ substr($enrollment->user->name, 0, 1) }}</span>
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="font-weight-bold">{{ $enrollment->user->name }}</div>
                                            <small class="text-muted">ID: {{ $enrollment->user->id }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $enrollment->user->email }}</td>
                                <td>
                                    @switch($enrollment->status)
                                        @case('active')
                                            <span class="badge badge-success">Active</span>
                                            @break
                                        @case('completed')
                                            <span class="badge badge-info">Completed</span>
                                            @break
                                        @case('cancelled')
                                            <span class="badge badge-danger">Cancelled</span>
                                            @break
                                        @default
                                            <span class="badge badge-secondary">Unknown</span>
                                    @endswitch
                                </td>
                                <td>{{ $enrollment->enrolled_at ? $enrollment->enrolled_at->format('M d, Y') : 'N/A' }}</td>
                                <td>{{ $enrollment->notes ?: 'No notes' }}</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="editStudent({{ $enrollment->id }}, '{{ $enrollment->status }}', '{{ addslashes($enrollment->notes) }}')">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeStudent({{ $enrollment->id }}, '{{ $enrollment->user->name }}')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-users fa-3x text-gray-400 mb-3"></i>
                    <h5 class="text-muted">No Students Enrolled</h5>
                    <p class="text-muted">This course doesn't have any enrolled students yet.</p>
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addStudentModal">
                        <i class="fas fa-plus mr-1"></i>Add First Student
                    </button>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Add Student Modal -->
<div class="modal fade" id="addStudentModal" tabindex="-1" role="dialog" aria-labelledby="addStudentModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{ route('admin.courses.students.add', $course->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="addStudentModalLabel">Add Student to Course</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="user_id">Select Student</label>
                        <select class="form-control" id="user_id" name="user_id" required>
                            <option value="">Choose a student...</option>
                            <!-- This would be populated via AJAX or server-side -->
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select class="form-control" id="status" name="status" required>
                            <option value="active">Active</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="notes">Notes (Optional)</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Add any notes about this enrollment..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Student</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Student Modal -->
<div class="modal fade" id="editStudentModal" tabindex="-1" role="dialog" aria-labelledby="editStudentModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form id="editStudentForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title" id="editStudentModalLabel">Edit Student Information</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="edit_status">Status</label>
                        <select class="form-control" id="edit_status" name="status" required>
                            <option value="active">Active</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="edit_notes">Notes</label>
                        <textarea class="form-control" id="edit_notes" name="notes" rows="3" placeholder="Add any notes about this enrollment..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Student</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Initialize DataTable
    $('#studentsTable').DataTable({
        "pageLength": 25,
        "order": [[ 3, "desc" ]], // Sort by enrolled date
        "columnDefs": [
            { "orderable": false, "targets": 5 } // Disable sorting for actions column
        ]
    });
    
    // Load users for add student dropdown
    loadUsers();
});

function loadUsers() {
    const courseId = {{ $course->id }};
    
    $.ajax({
        url: `/admin/courses/${courseId}/available-users`,
        method: 'GET',
        success: function(users) {
            let options = '<option value="">Choose a student...</option>';
            users.forEach(function(user) {
                options += `<option value="${user.id}">${user.name} (${user.email})</option>`;
            });
            $('#user_id').html(options);
        },
        error: function() {
            $('#user_id').html('<option value="">Error loading users</option>');
        }
    });
}

function editStudent(enrollmentId, status, notes) {
    $('#editStudentForm').attr('action', `/admin/courses/enrollments/${enrollmentId}/update`);
    $('#edit_status').val(status);
    $('#edit_notes').val(notes);
    $('#editStudentModal').modal('show');
}

function removeStudent(enrollmentId, studentName) {
    if (confirm(`Are you sure you want to remove ${studentName} from this course?`)) {
        // Create a form and submit it
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/courses/enrollments/${enrollmentId}/remove`;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = $('meta[name="csrf-token"]').attr('content');
        
        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        
        form.appendChild(csrfToken);
        form.appendChild(methodField);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endsection