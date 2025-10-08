@extends('layouts.userdashbaord')

@section('title', __('Notifications'))

@section('main_content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="dashboard-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="dashboard-card-title">Notifications</h2>
                    <div class="notification-filters">
                        <button class="btn btn-outline-primary active">All</button>
                        <button class="btn btn-outline-primary">Unread</button>
                    </div>
                </div>

                @if($notifications->count() > 0)
                    <div class="notifications-container">
                        @foreach($notifications as $notification)
                            <div class="notification-card p-3 mb-3 border rounded {{ $notification->is_read ? 'bg-light' : 'bg-white' }}">
                                <div class="d-flex">
                                    <div class="notification-avatar me-3">
                                        @if($notification->user && $notification->user->image)
                                            <img src="{{ $notification->user->image }}" 
                                                 alt="{{ $notification->user->first_name ?? 'User' }}"
                                                 class="rounded-circle" width="48" height="48">
                                        @else
                                            <div class="avatar-placeholder">
                                                <i class="fas fa-user fa-2x text-muted"></i>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="notification-content flex-grow-1">
                                        <div class="notification-header d-flex justify-content-between">
                                            <div class="text-dark fw-bold">
                                                @if($notification->user)
                                                    <a href="{{ route('user.profile', $notification->user->username) }}" class="text-decoration-none text-primary fw-bold">
                                                        {{ $notification->user->first_name ?? 'User' }} {{ $notification->user->last_name ?? '' }}
                                                    </a>
                                                @else
                                                    <span class="text-muted">Unknown User</span>
                                                @endif
                                                {{ ucfirst($notification->text) }}
                                                
                                                {{-- Display tournament information if available --}}
                                                @if($notification->tournament)
                                                    <div class="mt-1">
                                                        <small class="text-muted">Tournament: </small>
                                                        <a href="{{ route('tournaments.show', $notification->tournament->id) }}" class="text-decoration-none text-info fw-semibold">
                                                            {{ $notification->tournament->name }}
                                                        </a>
                                                    </div>
                                                @endif
                                            </div>
                                            <span class="notification-time text-muted">
                                                {{ \Carbon\Carbon::parse($notification->created_at)->diffForHumans() }}
                                            </span>
                                        </div>

                                     

                                        {{-- TEAM INVITATION ACTIONS --}}
                                        @if($notification->notification_type === 'invitation' && !$notification->is_read)
                                            <div class="notification-actions mt-3" data-team-id="{{ $notification->team_id }}" data-notification-id="{{ $notification->id }}">
                                                <div class="d-flex gap-2">
                                                    <button class="btn btn-success btn-sm" onclick="handleInvitation({{ $notification->id }}, {{ $notification->team_id }}, 'accept')">
                                                        <i class="fas fa-check me-1"></i>Accept
                                                    </button>
                                                    <button class="btn btn-danger btn-sm" onclick="handleInvitation({{ $notification->id }}, {{ $notification->team_id }}, 'reject')">
                                                        <i class="fas fa-times me-1"></i>Reject
                                                    </button>
                                                </div>
                                            </div>
                                        @elseif($notification->notification_type === 'invitation' && $notification->is_read)
                                            <div class="mt-2">
                                                <span class="badge bg-secondary">
                                                    <i class="fas fa-check-circle me-1"></i>Processed
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="d-flex justify-content-center mt-4">
                        {{ $notifications->links('pagination::bootstrap-5') }}
                    </div>
                @else
                    <div class="empty-state text-center py-5 text-muted">
                        <div class="empty-state-icon mb-3">
                            <i class="fas fa-bell-slash fa-3x"></i>
                        </div>
                        <div class="empty-state-text fs-5">No notifications found</div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('extraJs')
<meta name="csrf-token" content="{{ csrf_token() }}">
<script src="{{ asset('assets/jquery.validate.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function handleInvitation(notificationId, teamId, action) {
    console.log('Handling invitation:', { notificationId, teamId, action });
    
    if (!teamId) {
        Swal.fire({
            title: 'Error!',
            text: 'Team ID not found for this invitation.',
            icon: 'error'
        });
        return;
    }
    
    Swal.fire({
        title: 'Are you sure?',
        text: `Do you want to ${action} this team invitation?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: action === 'accept' ? '#10b981' : '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: `Yes, ${action} it!`
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '{{ route("webapi.teamInvitationAction") }}',
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                data: {
                    team_id: teamId,
                    status: action === 'accept' ? 1 : 2
                },
                success: function(response) {
                    Swal.fire({
                        title: 'Success!',
                        text: response.message || `Invitation ${action}ed successfully!`,
                        icon: 'success'
                    }).then(() => {
                        location.reload();
                    });
                },
                error: function(xhr) {
                    console.error('AJAX Error:', xhr);
                    Swal.fire({
                        title: 'Error!',
                        text: xhr.responseJSON?.message || 'Something went wrong!',
                        icon: 'error'
                    });
                }
            });
        }
    });
}
</script>
<style>
.notification-avatar img {
    border: 2px solid #ddd;
}
.notification-card {
    transition: background 0.3s, box-shadow 0.3s;
}
.notification-card:hover {
    background-color: #f8fafc;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}
.notification-header .text-dark {
    font-weight: 600;
}
.notification-actions .btn {
    font-size: 0.875rem;
    padding: 0.375rem 0.75rem;
}
</style>
@endsection
