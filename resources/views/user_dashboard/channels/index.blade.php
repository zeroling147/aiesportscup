@extends('layouts.userdashbaord')

@section('title', __('Channels Management'))

@section('main_content')
<div class="container-fluid user-dashboard-container">
    <div class="row">
        <div class="col-12">
            <div class="dashboard-header">
                <h2 class="dashboard-title">{{ __('Channels Management') }}</h2>
                <p class="dashboard-subtitle">{{ __('Manage your channels and livestreams') }}</p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="dashboard-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">{{ __('My Channels') }}</h5>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createChannelModal">
                        <i class="fas fa-plus me-2"></i>{{ __('Create Channel') }}
                    </button>
                </div>
                <div class="card-body">
                    @if($channels->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>{{ __('Logo') }}</th>
                                        <th>{{ __('Channel Name') }}</th>
                                        <th>{{ __('Organization') }}</th>
                                        <th>{{ __('Subscribers') }}</th>
                                        <th>{{ __('Status') }}</th>
                                        <th>{{ __('Created') }}</th>
                                        <th>{{ __('Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($channels as $channel)
                                    <tr>
                                        <td>
                                            @if($channel->logo)
                                                <img src="{{ getMedia($channel->logo) }}" alt="Logo" class="channel-logo" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                                            @else
                                                <div class="channel-logo-placeholder" style="width: 40px; height: 40px; border-radius: 50%; background: #f8f9fa; display: flex; align-items: center; justify-content: center;">
                                                    <i class="fas fa-tv text-muted"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="channel-info">
                                                <h6 class="mb-0">{{ $channel->name }}</h6>
                                                @if($channel->description)
                                                    <small class="text-muted">{{ Str::limit($channel->description, 50) }}</small>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            @if($channel->organization)
                                                <span class="badge bg-light text-dark">{{ $channel->organization->name }}</span>
                                            @else
                                                <span class="text-muted">{{ __('No Organization') }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $channel->follower_count ?? 0 }} {{ __('subscribers') }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-success">{{ __('Active') }}</span>
                                        </td>
                                        <td>
                                            <small class="text-muted">{{ $channel->created_at->format('M d, Y') }}</small>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-sm btn-outline-primary edit-channel-btn" 
                                                        data-channel-id="{{ $channel->id }}"
                                                        data-channel-name="{{ $channel->name }}"
                                                        data-channel-org="{{ $channel->org_id }}"
                                                        data-channel-description="{{ $channel->description }}"
                                                        title="{{ __('Edit') }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-success" title="{{ __('Go Live') }}">
                                                    <i class="fas fa-video"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger delete-channel-btn" 
                                                        data-channel-id="{{ $channel->id }}"
                                                        data-channel-name="{{ $channel->name }}"
                                                        title="{{ __('Delete') }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="empty-state text-center py-5">
                            <div class="empty-icon mb-3">
                                <i class="fas fa-tv fa-3x text-muted"></i>
                            </div>
                            <h5 class="text-muted">{{ __('No Channels Yet') }}</h5>
                            <p class="text-muted">{{ __('Create your first channel to start streaming and building your audience.') }}</p>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createChannelModal">
                                <i class="fas fa-plus me-2"></i>{{ __('Create Your First Channel') }}
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Create Channel Modal -->
<div class="modal fade" id="createChannelModal" tabindex="-1" aria-labelledby="createChannelModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createChannelModalLabel">{{ __('Create New Channel') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="createChannelForm">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="channelName" class="form-label">{{ __('Channel Name') }} <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="channelName" name="name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="organization" class="form-label">{{ __('Organization') }} <span class="text-danger">*</span></label>
                                <select class="form-select" id="organization" name="org_id" required>
                                    <option value="">{{ __('Select Organization') }}</option>
                                    @foreach($organizations as $org)
                                        <option value="{{ $org->id }}">{{ $org->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="channelDescription" class="form-label">{{ __('Description') }}</label>
                        <textarea class="form-control" id="channelDescription" name="description" rows="3" placeholder="{{ __('Describe your channel...') }}"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="channelLogo" class="form-label">{{ __('Channel Logo') }}</label>
                                <input type="file" class="form-control" id="channelLogo" name="logo" accept="image/*">
                                <small class="form-text text-muted">{{ __('Recommended size: 200x200px') }}</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="channelHeader" class="form-label">{{ __('Channel Header') }}</label>
                                <input type="file" class="form-control" id="channelHeader" name="header" accept="image/*">
                                <small class="form-text text-muted">{{ __('Recommended size: 1920x480px') }}</small>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                <button type="button" class="btn btn-primary" id="createChannelBtn">
                    <i class="fas fa-plus me-2"></i>{{ __('Create Channel') }}
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Channel Modal -->
<div class="modal fade" id="editChannelModal" tabindex="-1" aria-labelledby="editChannelModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editChannelModalLabel">{{ __('Edit Channel') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editChannelForm">
                    <input type="hidden" id="editChannelId" name="channel_id">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="editChannelName" class="form-label">{{ __('Channel Name') }} <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="editChannelName" name="name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="editOrganization" class="form-label">{{ __('Organization') }} <span class="text-danger">*</span></label>
                                <select class="form-select" id="editOrganization" name="org_id" required>
                                    <option value="">{{ __('Select Organization') }}</option>
                                    @foreach($organizations as $org)
                                        <option value="{{ $org->id }}">{{ $org->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="editChannelDescription" class="form-label">{{ __('Description') }}</label>
                        <textarea class="form-control" id="editChannelDescription" name="description" rows="3" placeholder="{{ __('Describe your channel...') }}"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="editChannelLogo" class="form-label">{{ __('Channel Logo') }}</label>
                                <input type="file" class="form-control" id="editChannelLogo" name="logo" accept="image/*">
                                <small class="form-text text-muted">{{ __('Recommended size: 200x200px') }}</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="editChannelHeader" class="form-label">{{ __('Channel Header') }}</label>
                                <input type="file" class="form-control" id="editChannelHeader" name="header" accept="image/*">
                                <small class="form-text text-muted">{{ __('Recommended size: 1920x480px') }}</small>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                <button type="button" class="btn btn-primary" id="updateChannelBtn">
                    <i class="fas fa-save me-2"></i>{{ __('Update Channel') }}
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Create channel
    $('#createChannelBtn').click(function() {
        var formData = new FormData($('#createChannelForm')[0]);
        
        $.ajax({
            url: '{{ route("dashboard.channels.create") }}',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if(response.status == 200) {
                    $('#createChannelModal').modal('hide');
                    toastr.success(response.message || 'Channel created successfully');
                    location.reload();
                } else {
                    toastr.error(response.message || 'Error creating channel');
                }
            },
            error: function(xhr) {
                console.error('Create channel error:', xhr);
                toastr.error('Error creating channel. Please try again.');
            }
        });
    });

    // Edit channel button click
    $('.edit-channel-btn').click(function() {
        var channelId = $(this).data('channel-id');
        var channelName = $(this).data('channel-name');
        var channelOrg = $(this).data('channel-org');
        var channelDescription = $(this).data('channel-description');
        
        $('#editChannelId').val(channelId);
        $('#editChannelName').val(channelName);
        $('#editOrganization').val(channelOrg);
        $('#editChannelDescription').val(channelDescription);
        
        $('#editChannelModal').modal('show');
    });

    // Update channel
    $('#updateChannelBtn').click(function() {
        var channelId = $('#editChannelId').val();
        var formData = new FormData($('#editChannelForm')[0]);
        
        $.ajax({
            url: '{{ url("dashboard/channels") }}/' + channelId + '/update',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if(response.status == 200) {
                    $('#editChannelModal').modal('hide');
                    toastr.success(response.message || 'Channel updated successfully');
                    location.reload();
                } else {
                    toastr.error(response.message || 'Error updating channel');
                }
            },
            error: function(xhr) {
                console.error('Update channel error:', xhr);
                toastr.error('Error updating channel. Please try again.');
            }
        });
    });

    // Delete channel button click
    $('.delete-channel-btn').click(function() {
        var channelId = $(this).data('channel-id');
        var channelName = $(this).data('channel-name');
        
        if(confirm('Are you sure you want to delete the channel "' + channelName + '"? This action cannot be undone.')) {
            $.ajax({
                url: '{{ url("dashboard/channels") }}/' + channelId,
                type: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if(response.status == 200) {
                        toastr.success(response.message || 'Channel deleted successfully');
                        location.reload();
                    } else {
                        toastr.error(response.message || 'Error deleting channel');
                    }
                },
                error: function(xhr) {
                    console.error('Delete channel error:', xhr);
                    toastr.error('Error deleting channel. Please try again.');
                }
            });
        }
    });
});
</script>
@endsection