@extends('front_end.layout.app')

@section('title', 'Learning - ' . getvalue('site_name', 'AI ESPORTS MASTERCUP'))

@section('content')
<div class="learning-hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 mx-auto text-center">
                <h1 class="hero-title" data-aos="fade-up">Learning Center</h1>
                <p class="hero-subtitle" data-aos="fade-up" data-aos-delay="100">
                    Enhance your esports skills, learn professional knowledge, become an esports master
                </p>
            </div>
        </div>
    </div>
</div>

<div class="learning-content-section">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-header text-center mb-5" data-aos="fade-up">
                    <h2 class="section-title">Featured Courses</h2>
                    <p class="section-subtitle">Taught by professional coaches and top players</p>
                </div>
            </div>
        </div>

        @if($courses->count() > 0)
            <div class="row">
                @foreach($courses as $course)
                    <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                        <div class="course-card">
                            <div class="course-image">
                                <img src="{{ $course->cover_image ? getMedia($course->cover_image) : asset('placeholder/logo.png') }}" 
                                     alt="{{ $course->title }}" class="img-fluid">
                                <div class="course-overlay">
                                    <div class="course-level">{{ $course->level }}</div>
                                </div>
                            </div>
                            
                            <div class="course-content">
                                <h3 class="course-title">{{ $course->title }}</h3>
                                <p class="course-description">{{ Str::limit($course->description, 100) }}</p>
                                
                                <div class="course-meta">
                                    @if($course->duration)
                                        <div class="meta-item">
                                            <i class="fas fa-clock"></i>
                                            <span>{{ $course->duration }}</span>
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="course-instructor">
                                    <div class="instructor-avatar">
                                        <img src="{{ $course->teacher_avatar ? getMedia($course->teacher_avatar) : asset('placeholder/logo.png') }}" 
                                             alt="{{ $course->teacher_name }}">
                                    </div>
                                    <div class="instructor-info">
                                        <div class="instructor-name">{{ $course->teacher_name }}</div>
                                        <div class="instructor-title">{{ $course->teacher_title }}</div>
                                    </div>
                                </div>
                                
                                <div class="course-actions">
                                    <a href="{{ route('learning.show', $course->id) }}" class="btn btn-primary btn-course">
                                        <i class="fas fa-play me-2"></i>Start Learning
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="row">
                <div class="col-12">
                    <div class="empty-state text-center" data-aos="fade-up">
                        <div class="empty-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h3>No Courses Available</h3>
                        <p>Exciting courses are coming soon, stay tuned!</p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<style>
:root {
    --primary-color: #6366f1;
    --primary-hover: #5855eb;
    --secondary-color: #64748b;
    --success-color: #10b981;
    --warning-color: #f59e0b;
    --danger-color: #ef4444;
    --dark-color: #1e293b;
    --darker-color: #0f172a;
    --light-color: #f8fafc;
    --border-color: #e2e8f0;
    --text-muted: #64748b;
}

.learning-hero-section {
    background: linear-gradient(135deg, var(--darker-color) 0%, var(--dark-color) 100%);
    padding: 120px 0 80px;
    position: relative;
    overflow: hidden;
}

.learning-hero-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="%23ffffff" stroke-width="0.5" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
    opacity: 0.3;
}

.hero-title {
    font-size: 3.5rem;
    font-weight: 800;
    color: #ffffff;
    margin-bottom: 1.5rem;
    position: relative;
    z-index: 2;
}

.hero-subtitle {
    font-size: 1.25rem;
    color: rgba(255, 255, 255, 0.8);
    margin-bottom: 0;
    position: relative;
    z-index: 2;
}

.learning-content-section {
    padding: 80px 0;
    background-color: var(--light-color);
}

.section-header {
    margin-bottom: 4rem;
}

.section-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--dark-color);
    margin-bottom: 1rem;
}

.section-subtitle {
    font-size: 1.1rem;
    color: var(--text-muted);
    margin-bottom: 0;
}

.course-card {
    background: #ffffff;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
}

.course-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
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
    transition: transform 0.3s ease;
}

.course-card:hover .course-image img {
    transform: scale(1.05);
}

.course-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(to bottom, rgba(0,0,0,0.3) 0%, transparent 50%, rgba(0,0,0,0.7) 100%);
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 1rem;
}

.course-level {
    background: var(--primary-color);
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
}

.course-price {
    background: var(--success-color);
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.9rem;
    font-weight: 600;
}

.course-price.free {
    background: var(--warning-color);
}

.course-content {
    padding: 1.5rem;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.course-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--dark-color);
    margin-bottom: 0.75rem;
    line-height: 1.4;
}

.course-description {
    color: var(--text-muted);
    margin-bottom: 1rem;
    line-height: 1.6;
    flex: 1;
}

.course-meta {
    display: flex;
    align-items: center;
    margin-bottom: 1.5rem;
}

.meta-item {
    display: flex;
    align-items: center;
    color: var(--text-muted);
    font-size: 0.9rem;
}

.meta-item i {
    margin-right: 0.5rem;
    color: var(--primary-color);
}

.course-instructor {
    display: flex;
    align-items: center;
    margin-bottom: 1.5rem;
    padding: 1rem;
    background-color: var(--light-color);
    border-radius: 12px;
}

.instructor-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    overflow: hidden;
    margin-right: 1rem;
    flex-shrink: 0;
}

.instructor-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.instructor-info {
    flex: 1;
}

.instructor-name {
    font-weight: 600;
    color: var(--dark-color);
    margin-bottom: 0.25rem;
}

.instructor-title {
    font-size: 0.9rem;
    color: var(--text-muted);
}

.course-actions {
    margin-top: auto;
}

.btn-course {
    width: 100%;
    padding: 0.75rem 1.5rem;
    font-weight: 500;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.btn-primary {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
}

.btn-primary:hover {
    background-color: var(--primary-hover);
    border-color: var(--primary-hover);
    transform: translateY(-2px);
}

.empty-state {
    padding: 4rem 2rem;
}

.empty-icon {
    font-size: 4rem;
    color: var(--text-muted);
    margin-bottom: 1.5rem;
}

.empty-state h3 {
    color: var(--dark-color);
    margin-bottom: 1rem;
}

.empty-state p {
    color: var(--text-muted);
    font-size: 1.1rem;
}

@media (max-width: 768px) {
    .hero-title {
        font-size: 2.5rem;
    }
    
    .section-title {
        font-size: 2rem;
    }
    
    .learning-hero-section {
        padding: 80px 0 60px;
    }
    
    .learning-content-section {
        padding: 60px 0;
    }
}
</style>
@endsection