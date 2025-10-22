@extends('front_end.layout.app')

@section('title', $course->title . ' - Learning - ' . getvalue('site_name', 'AI ESPORTS MASTERCUP'))

@section('content')
<div class="course-hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('learning.index') }}">Learning Center</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $course->title }}</li>
                    </ol>
                </nav>
                
                <h1 class="course-title" data-aos="fade-up">{{ $course->title }}</h1>
                <p class="course-description" data-aos="fade-up" data-aos-delay="100">
                    {{ $course->description }}
                </p>
                
                <div class="course-meta-info" data-aos="fade-up" data-aos-delay="200">
                    <div class="meta-item">
                        <i class="fas fa-signal"></i>
                        <span>{{ $course->level }}</span>
                    </div>
                    @if($course->duration)
                        <div class="meta-item">
                            <i class="fas fa-clock"></i>
                            <span>{{ $course->duration }}</span>
                        </div>
                    @endif
                </div>
            </div>
            <div class="col-lg-4" data-aos="fade-left" data-aos-delay="300">
                <div class="course-preview-card">
                    <div class="preview-image">
                        <img src="{{ $course->cover_image ? getMedia($course->cover_image) : asset('placeholder/logo.png') }}" 
                             alt="{{ $course->title }}" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="course-content-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="course-details-card">
                    <h2 class="section-title">Course Details</h2>
                    <div class="course-content">
                        <p>{{ $course->description }}</p>
                        
                        <h3>What You Will Learn</h3>
                        <ul class="learning-objectives">
                            <li>Master professional esports skills and strategies</li>
                            <li>Understand game mechanics and advanced techniques</li>
                            <li>Improve teamwork and communication skills</li>
                            <li>Learn competition psychology and stress management</li>
                        </ul>
                        
                        <h3>Course Features</h3>
                        <div class="course-features">
                            <div class="feature-item">
                                <i class="fas fa-video"></i>
                                <div>
                                    <h4>HD Video Teaching</h4>
                                    <p>Professionally recorded HD videos, clearly showing every operational detail</p>
                                </div>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-users"></i>
                                <div>
                                    <h4>Interactive Learning Community</h4>
                                    <p>Exchange experiences with other students and progress together</p>
                                </div>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-certificate"></i>
                                <div>
                                    <h4>Completion Certificate</h4>
                                    <p>Receive an official certification certificate upon course completion</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="instructor-card">
                    <div class="instructor-header">
                        <div class="instructor-avatar">
                            <img src="{{ $course->teacher_avatar ? getMedia($course->teacher_avatar) : asset('placeholder/logo.png') }}" 
                                 alt="{{ $course->teacher_name }}">
                        </div>
                        <div class="instructor-info">
                            <h3 class="instructor-name">{{ $course->teacher_name }}</h3>
                            <p class="instructor-title">{{ $course->teacher_title }}</p>
                        </div>
                    </div>
                    
                    <div class="instructor-bio">
                        <p>Professional esports coach with rich competition and teaching experience, dedicated to cultivating the next generation of esports talent.</p>
                    </div>
                    
                    <div class="instructor-stats">
                        <div class="stat-item">
                            <div class="stat-number">50+</div>
                            <div class="stat-label">Students</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">4.9</div>
                            <div class="stat-label">Rating</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">5+</div>
                            <div class="stat-label">Courses</div>
                        </div>
                    </div>
                </div>
                
                <div class="enrollment-card">
                    @auth
                        @if($isEnrolled)
                            <div class="alert alert-success mb-3">
                                <i class="fas fa-check-circle me-2"></i>You have successfully enrolled in this course
                            </div>
                            <a href="{{ route('dashboard.courses.index') }}" class="btn btn-success btn-enroll">
                                <i class="fas fa-check-circle me-2"></i>
                                Enrolled
                            </a>
                        @else
                            <form action="{{ route('learning.enroll', $course->id) }}" method="POST" class="enrollment-form">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-enroll">
                                    <i class="fas fa-user-plus me-2"></i>Enroll Course
                                </button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('register') }}" class="btn btn-primary btn-enroll">
                            <i class="fas fa-user-plus me-2"></i>Register to Start Learning
                        </a>
                    @endauth
                    
                    <div class="enrollment-features">
                        <div class="feature">
                            <i class="fas fa-infinity"></i>
                            <span>Lifetime Access</span>
                        </div>
                        <div class="feature">
                            <i class="fas fa-mobile-alt"></i>
                            <span>Mobile Learning</span>
                        </div>
                        <div class="feature">
                            <i class="fas fa-certificate"></i>
                            <span>Completion Certificate</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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

.course-hero-section {
    background: linear-gradient(135deg, var(--darker-color) 0%, var(--dark-color) 100%);
    padding: 120px 0 80px;
    color: white;
}

.breadcrumb {
    background: rgba(255, 255, 255, 0.1);
    border-radius: 8px;
    padding: 0.75rem 1rem;
}

.breadcrumb-item a {
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
}

.breadcrumb-item.active {
    color: white;
}

.course-title {
    font-size: 3rem;
    font-weight: 800;
    margin-bottom: 1.5rem;
    line-height: 1.2;
}

.course-description {
    font-size: 1.25rem;
    margin-bottom: 2rem;
    opacity: 0.9;
    line-height: 1.6;
}

.course-meta-info {
    display: flex;
    flex-wrap: wrap;
    gap: 2rem;
}

.meta-item {
    display: flex;
    align-items: center;
    color: rgba(255, 255, 255, 0.9);
}

.meta-item i {
    margin-right: 0.5rem;
    color: var(--primary-color);
}

.course-preview-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
}

.preview-image img {
    width: 100%;
    height: 250px;
    object-fit: cover;
}

.course-content-section {
    padding: 80px 0;
    background-color: var(--light-color);
}

.course-details-card {
    background: white;
    border-radius: 16px;
    padding: 2.5rem;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    margin-bottom: 2rem;
}

.section-title {
    font-size: 2rem;
    font-weight: 700;
    color: var(--dark-color);
    margin-bottom: 2rem;
}

.course-content {
    color: #333333;
}

.course-content p {
    color: #333333;
}

.course-content h3 {
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--dark-color);
    margin: 2rem 0 1rem;
}

.learning-objectives {
    list-style: none;
    padding: 0;
}

.learning-objectives li {
    padding: 0.75rem 0;
    border-bottom: 1px solid var(--border-color);
    position: relative;
    padding-left: 2rem;
    color: #333333;
}

.learning-objectives li:before {
    content: '✓';
    position: absolute;
    left: 0;
    color: var(--success-color);
    font-weight: bold;
}

.course-features {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.feature-item {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
}

.feature-item i {
    font-size: 1.5rem;
    color: var(--primary-color);
    margin-top: 0.25rem;
}

.feature-item h4 {
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--dark-color);
    margin-bottom: 0.5rem;
}

.feature-item p {
    color: #333333;
    margin: 0;
}

.instructor-card {
    background: white;
    border-radius: 16px;
    padding: 2rem;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    margin-bottom: 2rem;
}

.instructor-header {
    display: flex;
    align-items: center;
    margin-bottom: 1.5rem;
}

.instructor-avatar {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    overflow: hidden;
    margin-right: 1rem;
}

.instructor-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.instructor-name {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--dark-color);
    margin-bottom: 0.25rem;
}

.instructor-title {
    color: var(--text-muted);
    margin: 0;
}

.instructor-bio {
    margin-bottom: 2rem;
    color: #333333;
    line-height: 1.6;
}

.instructor-stats {
    display: flex;
    justify-content: space-around;
    text-align: center;
}

.stat-item {
    flex: 1;
}

.stat-number {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--primary-color);
}

.stat-label {
    font-size: 0.9rem;
    color: var(--text-muted);
}

.enrollment-card {
    background: white;
    border-radius: 16px;
    padding: 2rem;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    text-align: center;
}

.price-section {
    margin-bottom: 2rem;
}

.current-price {
    font-size: 2.5rem;
    font-weight: 800;
    color: var(--primary-color);
}

.current-price.free {
    color: var(--success-color);
}

.btn-enroll {
    width: 100%;
    padding: 1rem 2rem;
    font-size: 1.1rem;
    font-weight: 600;
    border-radius: 12px;
    margin-bottom: 2rem;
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

.enrollment-features {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.feature {
    display: flex;
    align-items: center;
    justify-content: center;
    color: #333333;
}

.feature i {
    margin-right: 0.5rem;
    color: var(--success-color);
}

@media (max-width: 768px) {
    .course-title {
        font-size: 2rem;
    }
    
    .course-meta-info {
        flex-direction: column;
        gap: 1rem;
    }
    
    .course-hero-section {
        padding: 80px 0 60px;
    }
    
    .course-content-section {
        padding: 60px 0;
    }
    
    .course-details-card {
        padding: 1.5rem;
    }
    
    .instructor-card {
        padding: 1.5rem;
    }
    
    .enrollment-card {
        padding: 1.5rem;
    }
}
</style>
@endsection