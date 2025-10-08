@extends('front_end.layout.app')

@section('title', 'News & Updates')

@section('content')
<!-- Hero Section with Background Image -->
<div class="hero-news-section">
    <div class="overlay"></div>
    <div class="hero-content">
        <h1>News & Updates</h1>
        <div class="search-container">
            <form action="{{ route('news.index') }}" method="GET" class="search-form">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Search news..." name="search" value="{{ $search }}">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<section class="news-container">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="row">
                    @forelse($blogs as $blog)
                        <div class="col-md-6 mb-4">
                            <div class="news-card">
                                <div class="news-image-container">
                                   
                                    @if(!empty($blog->image))
                                        <img src="{{ $blog->image }}" alt="{{ $blog->title }}" class="news-image">
                                    @else
                                        <img src="{{ asset('assets_front/images/news-placeholder.jpg') }}" alt="{{ $blog->title }}" class="news-image">
                                    @endif
                                    <div class="news-overlay"></div>
                                </div>
                                <div class="news-content">
                                    <div class="news-meta">
                                        <span class="news-date"><i class="far fa-calendar-alt"></i> {{ \Carbon\Carbon::parse($blog->created_at)->format('M d, Y') }}</span>
                                        @if($blog->tags)
                                            <span class="news-category ms-3">
                                                <i class="fas fa-tag"></i> {{ explode(',', $blog->tags)[0] }}
                                            </span>
                                        @endif
                                    </div>
                                    <h3 class="news-title">
                                        <a href="{{ route('news.show', $blog->slug) }}">{{ $blog->title }}</a>
                                    </h3>
                                    <p class="news-excerpt">{{ \Illuminate\Support\Str::limit(strip_tags($blog->description), 120) }}</p>
                                    <a href="{{ route('news.show', $blog->slug) }}" class="btn btn-sm btn-primary">Read More</a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i> No news articles found.
                            </div>
                        </div>
                    @endforelse
                </div>
                
                <!-- Pagination -->
                @if($lastPage > 1)
                    <div class="pagination-container">
                        <ul class="pagination">
                            @if($currentPage > 1)
                                <li class="prev">
                                    <a href="{{ route('news.index', ['page' => $currentPage - 1, 'search' => $search]) }}">
                                        <i class="fas fa-chevron-left"></i> Prev
                                    </a>
                                </li>
                            @endif
                            
                            @for($i = 1; $i <= $lastPage; $i++)
                                <li class="{{ $i == $currentPage ? 'active' : '' }}">
                                    <a href="{{ route('news.index', ['page' => $i, 'search' => $search]) }}">{{ $i }}</a>
                                </li>
                            @endfor
                            
                            @if($currentPage < $lastPage)
                                <li class="next">
                                    <a href="{{ route('news.index', ['page' => $currentPage + 1, 'search' => $search]) }}">
                                        Next <i class="fas fa-chevron-right"></i>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>
                @endif
            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Search Widget -->
                <div class="sidebar-widget">
                    <div class="widget-title">
                        <h4>Search</h4>
                    </div>
                    <div class="search-widget">
                        <form action="{{ route('news.index') }}" method="GET">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Search news..." name="search" value="{{ $search }}">
                                <div class="input-group-append">
                                    <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Recent Posts Widget -->
                <div class="sidebar-widget">
                    <div class="widget-title">
                        <h4>Recent Posts</h4>
                    </div>
                    <div class="recent-posts">
                        @php
                            $recentBlogs = \App\Models\Blog::latest()->take(5)->get();
                        @endphp
                        
                        @forelse($recentBlogs as $recentBlog)
                            <div class="recent-post-item">
                                <div class="post-image">
                                    <a href="{{ route('news.show', $recentBlog->slug) }}">
                                        @if(!empty($recentBlog->image) && file_exists(public_path($recentBlog->image)))
                                            <img src="{{ $recentBlog->image }}" alt="{{ $recentBlog->title }}">
                                        @else
                                            <img src="{{ asset('assets_front/images/news-placeholder.jpg') }}" alt="{{ $recentBlog->title }}">
                                        @endif
                                    </a>
                                </div>
                                <div class="post-info">
                                    <h5><a href="{{ route('news.show', $recentBlog->slug) }}">{{ \Illuminate\Support\Str::limit($recentBlog->title, 40) }}</a></h5>
                                    <span><i class="far fa-calendar-alt"></i> {{ \Carbon\Carbon::parse($recentBlog->created_at)->format('M d, Y') }}</span>
                                </div>
                            </div>
                        @empty
                            <p>No recent posts found.</p>
                        @endforelse
                    </div>
                </div>
                
                <!-- Popular Tags Widget -->
                <div class="sidebar-widget">
                    <div class="widget-title">
                        <h4>Popular Tags</h4>
                    </div>
                    <div class="tags-widget">
                        <div class="tags">
                            @php
                                $allTags = \App\Models\Blog::pluck('tags')->filter()->map(function($tags) {
                                    return explode(',', $tags);
                                })->flatten()->map(function($tag) {
                                    return trim($tag);
                                })->countBy()->sortDesc()->take(10);
                            @endphp
                            
                            @forelse($allTags as $tag => $count)
                                <a href="{{ route('news.index', ['search' => $tag]) }}" class="tag">{{ $tag }} <span class="tag-count">{{ $count }}</span></a>
                            @empty
                                <p>No tags found.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Newsletter Signup Widget -->
                <div class="sidebar-widget">
                    <div class="widget-title">
                        <h4>Newsletter</h4>
                    </div>
                    <div class="newsletter-widget">
                        <p>Subscribe to our newsletter to receive updates and news directly to your inbox.</p>
                        <form action="{{ route('newsletter') }}" method="POST" class="newsletter-form">
                            @csrf
                            <div class="form-group mb-3">
                                <input type="email" name="email" class="form-control" placeholder="Your email address" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Subscribe</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    /* Sidebar Styles */
    .sidebar-widget {
        background: rgba(26, 26, 46, 0.6);
        border-radius: 10px;
        padding: 25px;
        margin-bottom: 30px;
        border: 1px solid var(--border);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
    
    .widget-title {
        position: relative;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .widget-title h4 {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 0;
        color: var(--primary);
    }
    
    .widget-title::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: -1px;
        width: 50px;
        height: 3px;
        background: var(--primary);
    }
    
    /* Recent Posts Widget */
    .recent-post-item {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 20px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .recent-post-item:last-child {
        margin-bottom: 0;
        padding-bottom: 0;
        border-bottom: none;
    }
    
    .post-image {
        width: 80px;
        height: 80px;
        border-radius: 8px;
        overflow: hidden;
        flex-shrink: 0;
        margin-right: 15px;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .post-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s;
    }
    
    .post-image:hover img {
        transform: scale(1.05);
    }
    
    .post-info {
        flex: 1;
    }
    
    .post-info h5 {
        font-size: 1rem;
        font-weight: 500;
        line-height: 1.4;
        margin-bottom: 8px;
    }
    
    .post-info h5 a {
        color: #fff;
        text-decoration: none;
        transition: color 0.3s;
    }
    
    .post-info h5 a:hover {
        color: var(--primary);
    }
    
    .post-info span {
        font-size: 0.85rem;
        color: rgba(255, 255, 255, 0.6);
        display: block;
    }
    
    .post-info span i {
        color: var(--primary);
        margin-right: 5px;
    }
    
    /* Tags Widget */
    .tags {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }
    
    .tag {
        display: flex;
        align-items: center;
        background: rgba(255, 255, 255, 0.05);
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.85rem;
        padding: 6px 12px;
        border-radius: 50px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: all 0.3s ease;
        text-decoration: none;
    }
    
    .tag:hover {
        background: var(--primary);
        color: #fff;
        border-color: var(--primary);
    }
    
    .tag-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 20px;
        height: 20px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        font-size: 0.7rem;
        margin-left: 8px;
    }
    
    /* Newsletter Widget */
    .newsletter-widget p {
        color: rgba(255, 255, 255, 0.7);
        margin-bottom: 15px;
        font-size: 0.95rem;
    }
    
    .newsletter-form .form-control {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: #fff;
        border-radius: 8px;
        padding: 12px 15px;
    }

    .newsletter-form .form-control::placeholder {
        color: rgba(255, 255, 255, 0.6); /* Light placeholder for dark background */
        opacity: 1; /* Ensures full visibility */
    }
        
    .newsletter-form .form-control:focus {
        background: rgba(255, 255, 255, 0.1);
        border-color: var(--primary);
        box-shadow: 0 0 0 0.25rem rgba(140, 94, 255, 0.25);
    }
    
    .newsletter-form .btn {
        padding: 10px;
        border-radius: 8px;
        font-weight: 500;
    }
    
    /* Missing Image Placeholder */
    .news-image-container {
        position: relative;
    }
    
    .news-image-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(10, 10, 20, 0.3);
        z-index: 1;
        opacity: 0;
        transition: opacity 0.3s;
    }
    
    .news-card:hover .news-image-container::before {
        opacity: 1;
    }
</style>
@endpush