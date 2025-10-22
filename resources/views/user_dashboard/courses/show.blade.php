@extends('layouts.userdashbaord')

@section('title', $enrollment->course->title . ' - Course Details')

@section('main_content')
<div class="container-fluid user-dashboard-container">
    <!-- Breadcrumb -->
    <div class="row">
        <div class="col-12">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard.index') }}">{{ __('Dashboard') }}</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard.courses.index') }}">{{ __('My Courses') }}</a>
                    </li>
                    <li class="breadcrumb-item active">{{ $enrollment->course->title }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Course Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="course-header-card">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="course-header-info">
                            <h1 class="course-title">{{ $enrollment->course->title }}</h1>
                            <p class="course-description">{{ $enrollment->course->description }}</p>
                            
                            <div class="course-badges">
                                <span class="badge badge-{{ $enrollment->status == 'active' ? 'success' : ($enrollment->status == 'completed' ? 'primary' : 'secondary') }}">
                                    <i class="fas fa-{{ $enrollment->status == 'active' ? 'play' : ($enrollment->status == 'completed' ? 'check' : 'pause') }} me-1"></i>
                                    {{ ucfirst($enrollment->status) }}
                                </span>
                                <span class="badge badge-info">
                                    <i class="fas fa-signal me-1"></i>{{ ucfirst($enrollment->course->level) }}
                                </span>
                                <span class="badge badge-warning">
                                    <i class="fas fa-clock me-1"></i>{{ $enrollment->course->duration }} {{ __('hours') }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="course-header-image">
                            @if($enrollment->course->cover_image)
                                <img src="{{ getMedia($enrollment->course->cover_image) }}" alt="{{ $enrollment->course->title }}" class="img-fluid rounded">
                            @else
                                <div class="course-placeholder">
                                    <i class="fas fa-graduation-cap"></i>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Course Content -->
    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Enrollment Details -->
            <div class="dashboard-card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-info-circle me-2"></i>{{ __('Enrollment Details') }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-item">
                                <label>{{ __('Enrollment Date') }}</label>
                                <p>{{ $enrollment->enrolled_at->format('F d, Y \a\t g:i A') }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label>{{ __('Status') }}</label>
                                <p>
                                    <span class="badge badge-{{ $enrollment->status == 'active' ? 'success' : ($enrollment->status == 'completed' ? 'primary' : 'secondary') }}">
                                        {{ ucfirst($enrollment->status) }}
                                    </span>
                                </p>
                            </div>
                        </div>
                        @if($enrollment->notes)
                            <div class="col-12">
                                <div class="info-item">
                                    <label>{{ __('Your Notes') }}</label>
                                    <p>{{ $enrollment->notes }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Course Description -->
            <div class="dashboard-card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-book me-2"></i>{{ __('Course Overview') }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="course-overview">
                        <p>{{ $enrollment->course->description }}</p>
                        
                        <div class="course-features mt-4">
                            <h6>{{ __('What you\'ll learn:') }}</h6>
                            <ul class="feature-list">
                                <li><i class="fas fa-check text-success me-2"></i>{{ __('Master advanced gaming strategies') }}</li>
                                <li><i class="fas fa-check text-success me-2"></i>{{ __('Improve your competitive skills') }}</li>
                                <li><i class="fas fa-check text-success me-2"></i>{{ __('Learn from professional players') }}</li>
                                <li><i class="fas fa-check text-success me-2"></i>{{ __('Get personalized feedback') }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Learning Progress -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-line me-2"></i>{{ __('Learning Progress') }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="progress-section">
                        <div class="progress-header">
                            <span>{{ __('Overall Progress') }}</span>
                            <span class="progress-percentage">{{ $enrollment->status == 'completed' ? '100' : '45' }}%</span>
                        </div>
                        <div class="progress mb-3">
                            <div class="progress-bar bg-success" style="width: {{ $enrollment->status == 'completed' ? '100' : '45' }}%"></div>
                        </div>
                        
                        <div class="progress-stats">
                            <div class="stat-item">
                                <div class="stat-number">{{ $enrollment->status == 'completed' ? $enrollment->course->duration : round($enrollment->course->duration * 0.45) }}</div>
                                <div class="stat-label">{{ __('Hours Completed') }}</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number">{{ $enrollment->course->duration - ($enrollment->status == 'completed' ? $enrollment->course->duration : round($enrollment->course->duration * 0.45)) }}</div>
                                <div class="stat-label">{{ __('Hours Remaining') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Instructor Info -->
            <div class="dashboard-card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-user-tie me-2"></i>{{ __('Instructor') }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="instructor-profile">
                        <div class="instructor-avatar">
                            @if($enrollment->course->teacher_avatar)
                                <img src="{{ getMedia($enrollment->course->teacher_avatar) }}" alt="{{ $enrollment->course->teacher_name }}" class="rounded-circle">
                            @else
                                <div class="avatar-placeholder">
                                    <i class="fas fa-user"></i>
                                </div>
                            @endif
                        </div>
                        <div class="instructor-info">
                            <h6>{{ $enrollment->course->teacher_name }}</h6>
                            <p class="text-muted">{{ $enrollment->course->teacher_title }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="dashboard-card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-bolt me-2"></i>{{ __('Quick Actions') }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="action-buttons">
                        <a href="{{ route('learning.show', $enrollment->course->id) }}" class="btn btn-success btn-block mb-2">
                            <i class="fas fa-play me-2"></i>{{ __('Continue Learning') }}
                        </a>
                        
                        @if($enrollment->status != 'completed')
                            <button class="btn btn-primary btn-block mb-2" onclick="markAsCompleted()">
                                <i class="fas fa-check me-2"></i>{{ __('Mark as Completed') }}
                            </button>
                        @endif
                        
                        <form action="{{ route('dashboard.courses.unenroll', $enrollment->course->id) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure you want to unenroll from this course?') }}')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-block">
                                <i class="fas fa-times me-2"></i>{{ __('Unenroll') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Course Stats -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-bar me-2"></i>{{ __('Course Stats') }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="stats-list">
                        <div class="stat-row">
                            <span class="stat-label">{{ __('Duration') }}</span>
                            <span class="stat-value">{{ $enrollment->course->duration }} {{ __('hours') }}</span>
                        </div>
                        <div class="stat-row">
                            <span class="stat-label">{{ __('Level') }}</span>
                            <span class="stat-value">{{ ucfirst($enrollment->course->level) }}</span>
                        </div>
                        <div class="stat-row">
                            <span class="stat-label">{{ __('Price') }}</span>
                            <span class="stat-value">${{ number_format($enrollment->course->price, 2) }}</span>
                        </div>
                        <div class="stat-row">
                            <span class="stat-label">{{ __('Enrolled') }}</span>
                            <span class="stat-value">{{ $enrollment->enrolled_at->format('M d, Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.course-header-card {
    background: linear-gradient(135deg, var(--gaming-surface) 0%, var(--gaming-card) 100%);
    border-radius: 12px;
    border: 1px solid var(--gaming-border);
    padding: 2rem;
    margin-bottom: 2rem;
}

.course-title {
    color: var(--gaming-text);
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 1rem;
}

.course-description {
    color: var(--gaming-text-secondary);
    font-size: 1.1rem;
    margin-bottom: 1.5rem;
    line-height: 1.6;
}

.course-badges {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.course-header-image {
    text-align: center;
}

.course-header-image img {
    max-width: 100%;
    height: auto;
    border-radius: 12px;
}

.course-placeholder {
    width: 200px;
    height: 150px;
    background: linear-gradient(135deg, var(--gaming-primary) 0%, var(--gaming-secondary) 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
    color: white;
    border-radius: 12px;
    margin: 0 auto;
}

.info-item {
    margin-bottom: 1rem;
}

.info-item label {
    font-weight: 600;
    color: var(--gaming-text);
    display: block;
    margin-bottom: 0.25rem;
}

.info-item p {
    color: var(--gaming-text-secondary);
    margin: 0;
}

.feature-list {
    list-style: none;
    padding: 0;
}

.feature-list li {
    padding: 0.5rem 0;
    color: var(--gaming-text-secondary);
}

.progress-section {
    padding: 1rem 0;
}

.progress-header {
    display: flex;
    justify-content: between;
    align-items: center;
    margin-bottom: 0.5rem;
}

.progress-percentage {
    font-weight: 600;
    color: var(--gaming-success);
}

.progress-stats {
    display: flex;
    gap: 2rem;
    margin-top: 1rem;
}

.progress-stats .stat-item {
    text-align: center;
}

.progress-stats .stat-number {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--gaming-text);
}

.progress-stats .stat-label {
    font-size: 0.85rem;
    color: var(--gaming-text-secondary);
}

.instructor-profile {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.instructor-avatar {
    width: 60px;
    height: 60px;
}

.instructor-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.avatar-placeholder {
    width: 60px;
    height: 60px;
    background: var(--gaming-primary);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
}

.instructor-info h6 {
    color: var(--gaming-text);
    margin-bottom: 0.25rem;
}

.action-buttons .btn {
    width: 100%;
}

.stats-list {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.stat-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem 0;
    border-bottom: 1px solid var(--gaming-border);
}

.stat-row:last-child {
    border-bottom: none;
}

.stat-label {
    color: var(--gaming-text-secondary);
    font-size: 0.9rem;
}

.stat-value {
    color: var(--gaming-text);
    font-weight: 600;
}
</style>

<script>
function markAsCompleted() {
    if (confirm('{{ __("Are you sure you want to mark this course as completed?") }}')) {
        // Here you would typically make an AJAX call to update the status
        alert('{{ __("Course marked as completed!") }}');
        location.reload();
    }
}
</script>
@endsection