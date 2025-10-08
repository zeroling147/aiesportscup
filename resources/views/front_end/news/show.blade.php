@extends('front_end.layout.app')

@section('title', $blog->title)
@section('meta_description', Str::limit(strip_tags($blog->descriptions), 160))
@section('meta_keywords', $blog->tags)
@section('og_title', $blog->title)
@section('og_description', Str::limit(strip_tags($blog->descriptions), 160))
@section('og_image', asset($blog->image))
@section('twitter_card', 'summary_large_image')

@section('content')
    <!-- Hero Section -->
    <section class="hero-news-section position-relative">
        <div class="overlay bg-dark opacity-75"></div>
        @if($blog->image)
            <div class="hero-bg" style="background-image: url('{{ asset($blog->image) }}');"></div>
        @endif
        <div class="container position-relative">
            <div class="row min-vh-50 align-items-center">
                <div class="col-12 text-center text-white">
                    <div class="hero-content py-5">
                        <h2 class="fw-bold mb-3 text-gradient">{{ $blog->title }}</h2>
                        
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Blog Detail Section -->
    <section class="blog-detail-section py-5 bg-dark">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-8">
                <nav aria-label="breadcrumb">
                            <ol class="breadcrumb justify-content-center">
                                <li class="breadcrumb-item"><a href="{{ url('home') }}" class="text-white">Home</a></li>
                                <li class="breadcrumb-item"><a href="{{ url('news.index') }}" class="text-white">Blog</a></li>
                                <li class="breadcrumb-item active text-white" aria-current="page">{{ Str::limit($blog->title, 30) }}</li>
                            </ol>
                        </nav>
                    <article class="blog-detail-container bg-dark-light rounded-4 shadow-lg p-4 border border-dark">
                        @if($blog->image)
                            <div class="blog-detail-banner mb-4 position-relative">
                                <img src="{{ asset($blog->image) }}" 
                                     alt="{{ $blog->title }}" 
                                     class="img-fluid rounded-4 w-100"
                                     loading="lazy"
                                     width="800"
                                     height="400">
                                <div class="image-overlay"></div>
                            </div>
                        @endif

                        <h2 class="fw-bold mb-3 text-gradient">{{ $blog->title }}</h2>
                        <div class="blog-detail-meta d-flex flex-wrap align-items-center gap-3 mb-4 pb-3 border-bottom border-secondary">
                            <div class="blog-detail-date text-light">
                                <i class="fas fa-calendar-alt me-2"></i> 
                                <time datetime="{{ $blog->created_at }}">{{ \Carbon\Carbon::parse($blog->created_at)->format('M d, Y') }}</time>
                            </div>
                            
                            @if($blog->tags)
                                <div class="blog-detail-tags">
                                    <i class="fas fa-tags me-2 text-primary"></i> 
                                    @foreach(explode(',', $blog->tags) as $tag)
                                        <a href="{{ route('news.index', ['search' => trim($tag)]) }}" 
                                           class="badge bg-primary text-decoration-none me-1">
                                            {{ trim($tag) }}
                                        </a>
                                    @endforeach
                                </div>
                            @endif

                            <div class="blog-share-buttons ms-auto">
                                <span class="text-light me-2">Share:</span>
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" 
                                   class="btn btn-sm btn-outline-primary me-2" 
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   aria-label="Share on Facebook">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($blog->title) }}" 
                                   class="btn btn-sm btn-outline-info me-2" 
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   aria-label="Share on Twitter">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(url()->current()) }}&title={{ urlencode($blog->title) }}" 
                                   class="btn btn-sm btn-outline-secondary" 
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   aria-label="Share on LinkedIn">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                            </div>
                        </div>

                        <div class="blog-detail-content prose prose-lg prose-dark">
                            {!! $blog->descriptions !!}
                        </div>

                        @if($blog->tags)
                            <div class="blog-detail-tags-section mt-5 pt-4 border-top border-secondary">
                                <h4 class="h5 mb-3 text-light">Tags</h4>
                                <div class="tags d-flex flex-wrap gap-2">
                                    @foreach(explode(',', $blog->tags) as $tag)
                                        <a href="{{ route('news.index', ['search' => trim($tag)]) }}" 
                                           class="badge bg-primary text-decoration-none">
                                            {{ trim($tag) }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </article>

                    @if(isset($relatedBlogs) && count($relatedBlogs) > 0)
                        <div class="related-posts-section mt-5">
                            <h3 class="h4 mb-4 text-light">Related Posts</h3>
                            <div class="row g-4">
                                @foreach($relatedBlogs as $relatedBlog)
                                    <div class="col-md-6">
                                        <article class="card h-100 border-0 bg-dark-light shadow-lg rounded-4 overflow-hidden">
                                            <div class="card-img-top position-relative">
                                                @if($relatedBlog->image)
                                                    <img src="{{ asset($relatedBlog->image) }}" 
                                                         alt="{{ $relatedBlog->title }}" 
                                                         class="img-fluid"
                                                         loading="lazy"
                                                         width="400"
                                                         height="250">
                                                @else
                                                    <img src="{{ asset('assets_front/images/blog-placeholder.jpg') }}" 
                                                         alt="{{ $relatedBlog->title }}" 
                                                         class="img-fluid"
                                                         loading="lazy"
                                                         width="400"
                                                         height="250">
                                                @endif
                                                <div class="image-overlay"></div>
                                            </div>
                                            <div class="card-body">
                                                <div class="card-meta text-light small mb-2">
                                                    <i class="fas fa-calendar-alt me-1"></i> 
                                                    <time datetime="{{ $relatedBlog->created_at }}">
                                                        {{ \Carbon\Carbon::parse($relatedBlog->created_at)->format('M d, Y') }}
                                                    </time>
                                                </div>
                                                <h4 class="card-title h5">
                                                    <a href="{{ route('news.show', $relatedBlog->slug) }}" 
                                                       class="text-decoration-none text-light">
                                                        {{ $relatedBlog->title }}
                                                    </a>
                                                </h4>
                                                <p class="card-text text-light-50">
                                                    {{ Str::limit(strip_tags($relatedBlog->descriptions), 100) }}
                                                </p>
                                                <a href="{{ route('news.show', $relatedBlog->slug) }}" 
                                                   class="btn btn-primary">
                                                    Read More
                                                </a>
                                            </div>
                                        </article>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <div class="col-lg-4">
                    <aside class="sidebar">
                        <div class="widget bg-dark-light rounded-4 shadow-lg p-4 mb-4 border border-dark">
                            <h4 class="widget-title h5 mb-4 text-light">Recent Posts</h4>
                            <div class="recent-posts">
                                @php
                                    $recentBlogs = \App\Models\Blog::where('status', 1)
                                        ->latest()
                                        ->take(5)
                                        ->get();
                                @endphp
                                @foreach($recentBlogs as $recentBlog)
                                    <article class="recent-post-item d-flex gap-3 mb-3 pb-3 border-bottom border-secondary">
                                        <div class="post-image flex-shrink-0">
                                            @if($recentBlog->image)
                                                <img src="{{ asset($recentBlog->image) }}" 
                                                     alt="{{ $recentBlog->title }}"
                                                     class="rounded-3"
                                                     width="80"
                                                     height="80"
                                                     loading="lazy">
                                            @else
                                                <img src="{{ asset('assets_front/images/blog-placeholder.jpg') }}" 
                                                     alt="{{ $recentBlog->title }}"
                                                     class="rounded-3"
                                                     width="80"
                                                     height="80"
                                                     loading="lazy">
                                            @endif
                                        </div>
                                        <div class="post-info">
                                            <h5 class="h6 mb-1">
                                                <a href="{{ route('news.show', $recentBlog->slug) }}" 
                                                   class="text-decoration-none text-light">
                                                    {{ Str::limit($recentBlog->title, 40) }}
                                                </a>
                                            </h5>
                                            <time class="text-light-50 small" datetime="{{ $recentBlog->created_at }}">
                                                <i class="fas fa-calendar-alt me-1"></i>
                                                {{ \Carbon\Carbon::parse($recentBlog->created_at)->format('M d, Y') }}
                                            </time>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </div>

                        <div class="widget bg-dark-light rounded-4 shadow-lg p-4 mb-4 border border-dark">
                            <h4 class="widget-title h5 mb-4 text-light">Popular Tags</h4>
                            <div class="tags-widget d-flex flex-wrap gap-2">
                                @php
                                    $allTags = \App\Models\Blog::where('status', 1)
                                        ->pluck('tags')
                                        ->filter()
                                        ->map(function($tags) {
                                            return explode(',', $tags);
                                        })
                                        ->flatten()
                                        ->map(function($tag) {
                                            return trim($tag);
                                        })
                                        ->filter()
                                        ->countBy(function($tag) {
                                            return $tag;
                                        })
                                        ->sortDesc();
                                @endphp
                                
                                @foreach($allTags->take(15) as $tag => $count)
                                    <a href="{{ route('news.index', ['search' => $tag]) }}" 
                                       class="badge bg-primary text-decoration-none">
                                        {{ $tag }} 
                                        <span class="text-light-50">({{ $count }})</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                        
                        <div class="widget bg-dark-light rounded-4 shadow-lg p-4 border border-dark">
                            <h4 class="widget-title h5 mb-3 text-light">Newsletter Signup</h4>
                            <p class="text-light-50 mb-3">Stay updated with our latest news and updates by subscribing to our newsletter.</p>
                            <form action="{{ route('newsletter') }}" method="POST" class="newsletter-form">
                                @csrf
                                <div class="mb-3">
                                    <input type="email" 
                                           name="email" 
                                           class="form-control bg-dark border-secondary text-light" 
                                           placeholder="Your Email Address" 
                                           required
                                           aria-label="Email Address">
                                </div>
                                <button type="submit" class="btn btn-primary w-100">
                                    Subscribe
                                </button>
                            </form>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </section>

    @push('styles')
    <style>
      
        .bg-dark-light {
            background-color: var(--dark-light);
        }

        .bg-dark-lighter {
            background-color: var(--dark-lighter);
        }

        .text-light-50 {
            color: var(--text-light-50);
        }

        .hero-news-section {
            position: relative;
            min-height: 50vh;
            background-color: var(--dark-bg);
        }

        .hero-bg {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-size: cover;
            background-position: center;
            filter: blur(8px);
            transform: scale(1.1);
        }

        .image-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, rgba(0,0,0,0.2), rgba(0,0,0,0.8));
        }

      
        .prose {
            max-width: 65ch;
            color: var(--text-light);
        }

        .prose p {
            margin-bottom: 1.25em;
            line-height: 1.75;
        }

        .prose h2 {
            font-size: 1.5em;
            margin-top: 2em;
            margin-bottom: 1em;
            font-weight: 700;
            color: var(--text-light);
        }

        .prose h3 {
            font-size: 1.25em;
            margin-top: 1.6em;
            margin-bottom: 0.6em;
            font-weight: 600;
            color: var(--text-light);
        }

        .prose ul, .prose ol {
            margin-top: 1.25em;
            margin-bottom: 1.25em;
            padding-left: 1.625em;
            color: var(--text-light);
        }

        .prose li {
            margin-top: 0.5em;
            margin-bottom: 0.5em;
        }

        .prose blockquote {
            font-weight: 500;
            font-style: italic;
            color: var(--text-light);
            border-left-width: 0.25rem;
            border-left-color: var(--primary-color);
            padding-left: 1em;
            margin-top: 1.6em;
            margin-bottom: 1.6em;
        }

        .prose a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .prose a:hover {
            color: #0056b3;
        }

        .prose img {
            margin-top: 2em;
            margin-bottom: 2em;
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .prose code {
            color: var(--text-light);
            background-color: var(--dark-lighter);
            padding: 0.2em 0.4em;
            border-radius: 0.25rem;
            font-size: 0.875em;
        }

        .prose pre {
            color: var(--text-light);
            background-color: var(--dark-lighter);
            overflow-x: auto;
            font-size: 0.875em;
            line-height: 1.7142857;
            margin-top: 1.7142857em;
            margin-bottom: 1.7142857em;
            border-radius: 0.5rem;
            padding: 0.8571429em 1.1428571em;
        }

        .prose pre code {
            background-color: transparent;
            padding: 0;
        }

        .prose hr {
            border-color: var(--secondary-color);
            margin-top: 3em;
            margin-bottom: 3em;
        }

        .prose table {
            width: 100%;
            table-layout: auto;
            text-align: left;
            margin-top: 2em;
            margin-bottom: 2em;
            font-size: 0.875em;
            line-height: 1.7142857;
            color: var(--text-light);
        }

        .prose thead {
            color: var(--text-light);
            font-weight: 600;
            border-bottom-width: 1px;
            border-bottom-color: var(--secondary-color);
        }

        .prose tbody tr {
            border-bottom-width: 1px;
            border-bottom-color: var(--secondary-color);
        }

        .prose tbody tr:last-child {
            border-bottom-width: 0;
        }

        .prose tbody td {
            vertical-align: top;
            padding: 0.5714286em;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .badge {
            transition: transform 0.2s ease;
        }

        .badge:hover {
            transform: translateY(-2px);
        }

        .form-control:focus {
            background-color: var(--dark-lighter);
            border-color: var(--primary-color);
            color: var(--text-light);
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        .card {
            transition: transform 0.2s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        @media (max-width: 768px) {
            .hero-news-section {
                min-height: 30vh;
            }
        }
    </style>
    @endpush
@endsection

