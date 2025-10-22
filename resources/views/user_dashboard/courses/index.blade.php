@extends('layouts.userdashbaord')

@section('title', __('My Courses'))

@section('main_content')
<div class="container-fluid user-dashboard-container">
    <!-- Header Section -->
    <div class="row">
        <div class="col-12">
            <div class="dashboard-header">
                <h2 class="dashboard-title">{{ __('My Courses') }}</h2>
                <p class="dashboard-subtitle">{{ __('Manage your enrolled courses and track your learning progress') }}</p>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
            <div class="stat-card-modern">
                <div class="stat-card-icon bg-primary-soft">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="stat-card-info">
                    <h3 class="stat-value">{{ $stats['total'] }}</h3>
                    <p class="stat-label">{{ __('Total Courses') }}</p>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
            <div class="stat-card-modern">
                <div class="stat-card-icon bg-success-soft">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-card-info">
                    <h3 class="stat-value">{{ $stats['active'] }}</h3>
                    <p class="stat-label">{{ __('Active Courses') }}</p>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
            <div class="stat-card-modern">
                <div class="stat-card-icon bg-info-soft">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-card-info">
                    <h3 class="stat-value">{{ $stats['total_hours'] }}</h3>
                    <p class="stat-label">{{ __('Total Hours') }}</p>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
            <div class="stat-card-modern">
                <div class="stat-card-icon bg-warning-soft">
                    <i class="fas fa-trophy"></i>
                </div>
                <div class="stat-card-info">
                    <h3 class="stat-value">{{ $stats['completed'] }}</h3>
                    <p class="stat-label">{{ __('Completed') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Courses Grid -->
    <div class="row">
        <div class="col-12">
            <div class="dashboard-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">{{ __('Enrolled Courses') }}</h5>
                    <a href="{{ route('learning.index') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>{{ __('Browse More Courses') }}
                    </a>
                </div>
                <div class="card-body">
                    @if($enrollments->count() > 0)
                        <div class="row">
                            @foreach($enrollments as $enrollment)
                                <div class="col-xl-4 col-lg-6 col-md-6 mb-4">
                                    <div class="course-card">
                                        <div class="course-image">
                                            @if($enrollment->course->cover_image)
                                                <img src="{{ getMedia($enrollment->course->cover_image) }}" alt="{{ $enrollment->course->title }}" class="img-fluid">
                                            @else
                                                <div class="course-placeholder">
                                                    <i class="fas fa-graduation-cap"></i>
                                                </div>
                                            @endif
                                            <div class="course-status">
                                                <span class="badge badge-{{ $enrollment->status == 'active' ? 'success' : ($enrollment->status == 'completed' ? 'primary' : 'secondary') }}">
                                                    {{ ucfirst($enrollment->status) }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="course-content">
                                            <h5 class="course-title">{{ $enrollment->course->title }}</h5>
                                            <p class="course-description">{{ Str::limit($enrollment->course->description, 100) }}</p>
                                            
                                            <div class="course-meta">
                                                <div class="meta-item">
                                                    <i class="fas fa-user"></i>
                                                    <span>{{ $enrollment->course->teacher_name }}</span>
                                                </div>
                                                <div class="meta-item">
                                                    <i class="fas fa-clock"></i>
                                                    <span>{{ $enrollment->course->duration }} {{ __('hours') }}</span>
                                                </div>
                                                <div class="meta-item">
                                                    <i class="fas fa-signal"></i>
                                                    <span>{{ ucfirst($enrollment->course->level) }}</span>
                                                </div>
                                            </div>
                                            
                                            <div class="enrollment-info">
                                                <small class="text-muted">
                                                    {{ __('Enrolled on') }}: {{ $enrollment->enrolled_at->format('M d, Y') }}
                                                </small>
                                            </div>
                                            
                                            <div class="course-actions">
                                                <a href="{{ route('dashboard.courses.show', $enrollment->course->id) }}" class="btn btn-primary btn-sm">
                                                    <i class="fas fa-eye me-1"></i>{{ __('View Details') }}
                                                </a>
                                                <a href="{{ route('learning.show', $enrollment->course->id) }}" class="btn btn-success btn-sm">
                                                    <i class="fas fa-play me-1"></i>{{ __('Continue Learning') }}
                                                </a>
                                                <form action="{{ route('dashboard.courses.unenroll', $enrollment->course->id) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ __('Are you sure you want to unenroll from this course?') }}')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        <i class="fas fa-times me-1"></i>{{ __('Unenroll') }}
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <!-- Pagination -->
                        <div class="d-flex justify-content-center">
                            {{ $enrollments->links() }}
                        </div>
                    @else
                        <div class="empty-state">
                            <div class="empty-icon">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <h4>{{ __('No Courses Enrolled') }}</h4>
                            <p>{{ __('You haven\'t enrolled in any courses yet. Browse our course catalog to start learning!') }}</p>
                            <a href="{{ route('learning.index') }}" class="btn btn-primary">
                                <i class="fas fa-search me-2"></i>{{ __('Browse Courses') }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.course-card {
    background: linear-gradient(135deg, var(--gaming-surface) 0%, var(--gaming-card) 100%);
    border-radius: 12px;
    border: 1px solid var(--gaming-border);
    overflow: hidden;
    transition: all 0.3s ease;
    height: 100%;
}

.course-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
}

.course-image {
    position: relative;
    height: 200px;
    overflow: hidden;
}

.course-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.course-placeholder {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, var(--gaming-primary) 0%, var(--gaming-secondary) 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
    color: white;
}

.course-status {
    position: absolute;
    top: 10px;
    right: 10px;
}

.course-content {
    padding: 1.5rem;
}

.course-title {
    color: var(--gaming-text);
    font-weight: 600;
    margin-bottom: 0.5rem;
    font-size: 1.1rem;
}

.course-description {
    color: var(--gaming-text-secondary);
    font-size: 0.9rem;
    margin-bottom: 1rem;
    line-height: 1.5;
}

.course-meta {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    margin-bottom: 1rem;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.85rem;
    color: var(--gaming-text-secondary);
}

.meta-item i {
    width: 16px;
    color: var(--gaming-primary);
}

.enrollment-info {
    margin-bottom: 1rem;
    padding-top: 0.5rem;
    border-top: 1px solid var(--gaming-border);
}

.course-actions {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.course-actions .btn {
    flex: 1;
    min-width: 100px;
}

.empty-state {
    text-align: center;
    padding: 3rem 1rem;
}

.empty-icon {
    font-size: 4rem;
    color: var(--gaming-text-secondary);
    margin-bottom: 1rem;
}

.empty-state h4 {
    color: var(--gaming-text);
    margin-bottom: 0.5rem;
}

.empty-state p {
    color: var(--gaming-text-secondary);
    margin-bottom: 2rem;
}

.badge-success {
    background-color: var(--gaming-success);
}

.badge-primary {
    background-color: var(--gaming-primary);
}

.badge-secondary {
    background-color: var(--gaming-text-secondary);
}
</style>
@endsection