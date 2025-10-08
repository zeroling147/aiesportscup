@extends('front_end.layout.app')

@section('title', $page->meta_title ?: $page->title)

@section('meta')
<meta name="description" content="{{ $page->meta_description }}">
@if($page->meta_keywords)
<meta name="keywords" content="{{ $page->meta_keywords }}">
@endif
@endsection

@section('content')
<div class="hero-section">
    <div class="hero-background-overlay"></div>
    <div class="hero-content">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h1 class="hero-title text-white mb-4">{{ $page->title }}</h1>
                    @if($page->parent)
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb hero-breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('page.show', $page->parent->slug) }}">{{ $page->parent->title }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ $page->title }}</li>
                        </ol>
                    </nav>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="hero-shape"></div>
</div>

<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <div class="content-card">
                <div class="page-body animated-content">
                    {!! $page->content !!}
                </div>
                
                @if($page->children->isNotEmpty())
                <div class="related-pages-section mt-5 pt-5">
                    <div class="section-header text-center mb-5">
                        <h2 class="section-title">Related Pages</h2>
                        <p class="section-subtitle">Explore more content related to this topic</p>
                    </div>
                    <div class="row">
                        @foreach($page->children->where('status', 1) as $childPage)
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="related-page-card">
                                <div class="card-icon">
                                    <i class="fas fa-file-alt"></i>
                                </div>
                                <h4 class="card-title">{{ $childPage->title }}</h4>
                                <p class="card-excerpt">{{ Str::limit(strip_tags($childPage->content), 100) }}</p>
                                <a href="{{ route('page.show', $childPage->slug) }}" class="card-link">
                                    Read More <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Modern Full-width Template Styles */
    .hero-section {
        position: relative;
        background-color: var(--darker);
        background-image: linear-gradient(135deg, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.5) 100%), url('/assets/images/pattern-bg.jpg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        min-height: 400px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        padding: 100px 0 60px;
        color: #fff;
    }
    
    .hero-background-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, var(--darker) 0%, transparent 100%);
        opacity: 0.85;
        z-index: 1;
    }
    
    .hero-content {
        position: relative;
        z-index: 2;
        width: 100%;
    }
    
    .hero-title {
        font-size: 3.5rem;
        font-weight: 800;
        text-shadow: 0 4px 12px rgba(0,0,0,0.3);
        margin-bottom: 1.5rem;
        background: linear-gradient(45deg, var(--primary) 0%, #ffffff 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        letter-spacing: -0.5px;
        animation: fadeInDown 1s ease-out;
    }
    
    .hero-shape {
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 100%;
        height: 80px;
        background-color: var(--dark);
        clip-path: polygon(0 100%, 100% 100%, 100% 0, 0 100%);
        z-index: 2;
    }
    
    .hero-breadcrumb {
        background-color: rgba(255,255,255,0.1);
        display: inline-flex;
        padding: 12px 25px;
        border-radius: 50px;
        backdrop-filter: blur(5px);
        animation: fadeInUp 1s ease-out;
    }
    
    .hero-breadcrumb .breadcrumb-item {
        font-weight: 500;
    }
    
    .hero-breadcrumb .breadcrumb-item a {
        color: var(--primary);
        transition: all 0.3s ease;
    }
    
    .hero-breadcrumb .breadcrumb-item a:hover {
        color: #fff;
        text-decoration: none;
    }
    
    .hero-breadcrumb .breadcrumb-item.active {
        color: rgba(255,255,255,0.8);
    }
    
    .hero-breadcrumb .breadcrumb-item+.breadcrumb-item::before {
        color: rgba(255,255,255,0.5);
    }
    
    .content-card {
        background-color: var(--dark);
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        padding: 40px;
        margin-top: -50px;
        position: relative;
        z-index: 10;
        color: #fff;
        border: 1px solid rgba(255,255,255,0.05);
    }
    
    .animated-content {
        animation: fadeIn 0.8s ease-out;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes fadeInDown {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .page-body {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #e1e1e1;
    }
    
    .page-body h2, .page-body h3, .page-body h4 {
        color: var(--primary);
        margin-top: 2.5rem;
        margin-bottom: 1.2rem;
        font-weight: 700;
    }
    
    .page-body p {
        margin-bottom: 1.5rem;
    }
    
    .page-body a {
        color: var(--primary);
        text-decoration: none;
        position: relative;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    
    .page-body a:hover {
        color: #fff;
    }
    
    .page-body ul, .page-body ol {
        margin-bottom: 1.5rem;
        padding-left: 1.2rem;
    }
    
    .page-body ul li, .page-body ol li {
        margin-bottom: 0.8rem;
    }
    
    .page-body img {
        max-width: 100%;
        height: auto;
        border-radius: 10px;
        margin: 2rem 0;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .page-body img:hover {
        transform: scale(1.02);
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }
    
    .page-body blockquote {
        border-left: 4px solid var(--primary);
        padding: 1rem 0 1rem 2rem;
        margin: 2rem 0;
        font-style: italic;
        color: #ccc;
        background-color: rgba(255,255,255,0.03);
        border-radius: 0 10px 10px 0;
    }
    
    .page-body table {
        width: 100%;
        border-collapse: collapse;
        margin: 2rem 0;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid rgba(255,255,255,0.1);
    }
    
    .page-body table th {
        background-color: var(--darker);
        color: var(--primary);
        font-weight: 600;
        text-align: left;
        padding: 1rem;
    }
    
    .page-body table td {
        padding: 1rem;
        border-top: 1px solid rgba(255,255,255,0.1);
    }
    
    .page-body table tr:nth-child(even) {
        background-color: rgba(255,255,255,0.03);
    }
    
    /* Form styling */
    .page-body form .form-control {
        background-color: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.1);
        color: #fff;
        border-radius: 8px;
        padding: 12px 15px;
        margin-bottom: 1rem;
        transition: all 0.3s ease;
    }
    
    .page-body form .form-control:focus {
        background-color: rgba(255,255,255,0.08);
        border-color: var(--primary);
        box-shadow: 0 0 0 0.25rem rgba(var(--primary-rgb), 0.25);
    }
    
    .page-body form .btn {
        padding: 12px 30px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 1px;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    
    .page-body form .btn-primary {
        background-color: var(--primary);
        border-color: var(--primary);
    }
    
    .page-body form .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 15px rgba(var(--primary-rgb), 0.3);
    }
    
    /* Related Pages Section */
    .related-pages-section {
        border-top: 1px solid rgba(255,255,255,0.1);
    }
    
    .section-header {
        margin-bottom: 3rem;
    }
    
    .section-title {
        color: var(--primary);
        font-weight: 700;
        font-size: 2.2rem;
        margin-bottom: 1rem;
        position: relative;
        display: inline-block;
    }
    
    .section-title::after {
        content: '';
        position: absolute;
        left: 50%;
        bottom: -15px;
        width: 80px;
        height: 3px;
        background: var(--primary);
        transform: translateX(-50%);
    }
    
    .section-subtitle {
        color: #aaa;
        font-size: 1.1rem;
        max-width: 600px;
        margin: 0 auto;
    }
    
    .related-page-card {
        background-color: rgba(255,255,255,0.03);
        border-radius: 15px;
        padding: 30px 25px;
        height: 100%;
        transition: all 0.4s ease;
        border: 1px solid rgba(255,255,255,0.05);
        position: relative;
        overflow: hidden;
    }
    
    .related-page-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(var(--primary-rgb), 0.1) 0%, transparent 100%);
        z-index: 0;
    }
    
    .related-page-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        background-color: rgba(255,255,255,0.05);
    }
    
    .card-icon {
        width: 60px;
        height: 60px;
        background-color: rgba(var(--primary-rgb), 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.5rem;
        font-size: 1.5rem;
        color: var(--primary);
        transition: all 0.3s ease;
        position: relative;
        z-index: 1;
    }
    
    .related-page-card:hover .card-icon {
        background-color: var(--primary);
        color: #fff;
        transform: rotateY(180deg);
    }
    
    .card-title {
        color: #fff;
        font-weight: 600;
        margin-bottom: 1rem;
        font-size: 1.3rem;
        position: relative;
        z-index: 1;
    }
    
    .card-excerpt {
        color: #aaa;
        margin-bottom: 1.5rem;
        font-size: 0.95rem;
        position: relative;
        z-index: 1;
    }
    
    .card-link {
        color: var(--primary);
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        position: relative;
        z-index: 1;
        transition: all 0.3s ease;
    }
    
    .card-link i {
        margin-left: 6px;
        transition: transform 0.3s ease;
    }
    
    .card-link:hover {
        color: #fff;
    }
    
    .card-link:hover i {
        transform: translateX(5px);
    }
    
    @media (max-width: 991px) {
        .hero-title {
            font-size: 2.5rem;
        }
        
        .content-card {
            padding: 30px;
            margin-top: -30px;
        }
        
        .hero-section {
            min-height: 300px;
            padding: 80px 0 50px;
        }
    }
    
    @media (max-width: 767px) {
        .hero-title {
            font-size: 2rem;
        }
        
        .content-card {
            padding: 25px;
            margin-top: -20px;
        }
        
        .page-body {
            font-size: 1rem;
        }
        
        .hero-section {
            min-height: 250px;
            padding: 60px 0 40px;
        }
        
        .hero-shape {
            height: 50px;
        }
        
        .section-title {
            font-size: 1.8rem;
        }
    }
</style>
@endpush 