@extends('front_end.layout.app')

@section('title', $page->meta_title ?: $page->title)

@section('meta')
<meta name="description" content="{{ $page->meta_description }}">
@if($page->meta_keywords)
<meta name="keywords" content="{{ $page->meta_keywords }}">
@endif
@endsection

@section('content')
<div class="page-header py-5 bg-gradient-dark mt-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 mx-auto text-center">
                <h1 class="page-title display-4 text-white mb-3 text-gradient">{{ $page->title }}</h1>
                @if($page->parent)
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('page.show', $page->parent->slug) }}">{{ $page->parent->title }}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $page->title }}</li>
                    </ol>
                </nav>
                @endif
                <div class="header-shape"></div>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <div class="page-content">
                <div class="page-body animated-content">
                    {!! $page->content !!}
                </div>
                
                @if($page->children->isNotEmpty())
                <div class="page-children mt-5 pt-4">
                    <h3 class="section-title text-center mb-4"><span>Related Pages</span></h3>
                    <div class="row">
                        @foreach($page->children->where('status', 1) as $childPage)
                        <div class="col-md-4 mb-4">
                            <div class="card h-100 card-hover">
                                <div class="card-body">
                                    <h5 class="card-title"><i class="fas fa-file-alt me-2 text-primary"></i> {{ $childPage->title }}</h5>
                                    <p class="card-text text-muted">{{ Str::limit(strip_tags($childPage->content), 100) }}</p>
                                </div>
                                <div class="card-footer bg-transparent border-0 text-center">
                                    <a href="{{ route('page.show', $childPage->slug) }}" class="btn btn-primary btn-sm btn-pill px-4">Read More</a>
                                </div>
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
    /* Modern UI Styles */
    .bg-gradient-dark {
        background: linear-gradient(135deg, var(--darker) 0%, var(--dark) 100%);
        position: relative;
        overflow: hidden;
        padding: 80px 0 60px;
    }
    
    .page-header {
        position: relative;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }
    
    .header-shape {
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 100%;
        height: 60px;
        background-color: var(--dark);
        clip-path: polygon(0 100%, 100% 100%, 100% 0);
        z-index: 1;
    }
    
    .page-title {
        font-weight: 700;
        margin-bottom: 20px;
        position: relative;
        text-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    }
    
    .text-gradient {
        background: linear-gradient(45deg, var(--primary) 0%, #fff 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    
    .breadcrumb {
        background-color: rgba(0,0,0,0.2);
        padding: 12px 20px;
        border-radius: 30px;
        display: inline-flex;
    }
    
    .breadcrumb-item a {
        color: var(--primary);
        font-weight: 500;
    }
    
    .breadcrumb-item.active {
        color: rgba(255, 255, 255, 0.8);
    }
    
    .page-content {
        color: #fff;
        position: relative;
    }
    
    .page-body {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #e1e1e1;
    }
    
    .animated-content {
        animation: fadeIn 0.5s ease-out;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .page-body h2, .page-body h3, .page-body h4 {
        color: var(--primary);
        margin-top: 40px;
        margin-bottom: 20px;
        font-weight: 600;
        position: relative;
        padding-bottom: 10px;
    }
    
    .page-body h2::after, .page-body h3::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 80px;
        height: 3px;
        background: linear-gradient(to right, var(--primary), transparent);
    }
    
    .page-body a {
        color: var(--primary);
        text-decoration: none;
        position: relative;
        font-weight: 500;
    }
    
    .page-body a::after {
        content: '';
        position: absolute;
        width: 100%;
        height: 1px;
        bottom: -2px;
        left: 0;
        background-color: var(--primary);
        transform: scaleX(0);
        transform-origin: bottom right;
        transition: transform 0.3s ease-out;
    }
    
    .page-body a:hover::after {
        transform: scaleX(1);
        transform-origin: bottom left;
    }
    
    .page-body ul, .page-body ol {
        margin-bottom: 20px;
        padding-left: 20px;
    }
    
    .page-body ul li, .page-body ol li {
        margin-bottom: 10px;
    }
    
    .page-body img {
        max-width: 100%;
        height: auto;
        border-radius: 8px;
        margin: 30px 0;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .page-body img:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }
    
    .page-body table {
        width: 100%;
        border-collapse: collapse;
        margin: 30px 0;
        border-radius: 8px;
        overflow: hidden;
    }
    
    .page-body table th, .page-body table td {
        padding: 12px 15px;
        border: 1px solid #444;
    }
    
    .page-body table th {
        background-color: var(--darker);
        color: var(--primary);
        font-weight: 600;
    }
    
    .page-body table tr:nth-child(even) {
        background-color: rgba(255, 255, 255, 0.05);
    }
    
    .section-title {
        position: relative;
        padding-bottom: 15px;
        margin-bottom: 30px;
        color: var(--primary);
    }
    
    .section-title::before {
        content: '';
        position: absolute;
        left: 50%;
        bottom: 0;
        width: 80px;
        height: 3px;
        background: linear-gradient(to right, var(--primary), transparent);
        transform: translateX(-50%);
    }
    
    .section-title span {
        position: relative;
        z-index: 1;
    }
    
    .page-children {
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .card-hover {
        background-color: var(--darker);
        border: none;
        border-radius: 12px;
        transition: all 0.3s ease;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
    
    .card-hover:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
    }
    
    .card-hover .card-title {
        color: var(--primary);
        font-weight: 600;
    }
    
    .btn-pill {
        border-radius: 30px;
        padding: 8px 20px;
        font-weight: 500;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
    }
    
    .btn-pill:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(var(--primary-rgb), 0.3);
    }
    
    @media (max-width: 768px) {
        .page-title {
            font-size: 2rem;
        }
        
        .page-header {
            padding: 60px 0 40px;
        }
        
        .page-body {
            font-size: 1rem;
        }
    }
</style>
@endpush 