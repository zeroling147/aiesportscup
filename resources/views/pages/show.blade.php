@extends('front_end.layout.app')

@section('title', $page->meta_title ?: $page->title)

@section('meta')
<meta name="description" content="{{ $page->meta_description }}">
@if($page->meta_keywords)
<meta name="keywords" content="{{ $page->meta_keywords }}">
@endif
@endsection

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-12">
            <div class="page-content">
                @if($page->parent)
                <div class="page-breadcrumb mb-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('page.show', $page->parent->slug) }}">{{ $page->parent->title }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ $page->title }}</li>
                        </ol>
                    </nav>
                </div>
                @endif
                
                <div class="mb-4">
                    <h1 class="page-title">{{ $page->title }}</h1>
                    <hr>
                </div>
                
                <div class="page-body">
                    {!! $page->content !!}
                </div>
                
                @if($page->children->isNotEmpty())
                <div class="page-children mt-5">
                    <h4 class="mb-3">Related Pages</h4>
                    <div class="row">
                        @foreach($page->children->where('status', 1) as $childPage)
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title">{{ $childPage->title }}</h5>
                                    <p class="card-text">{{ Str::limit(strip_tags($childPage->content), 100) }}</p>
                                </div>
                                <div class="card-footer bg-transparent border-0">
                                    <a href="{{ route('page.show', $childPage->slug) }}" class="btn btn-primary">Read More</a>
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
    .page-content {
        background-color: var(--dark);
        border-radius: 10px;
        padding: 30px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        color: #fff;
    }
    
    .page-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 20px;
        color: var(--primary);
    }
    
    .page-body {
        font-size: 1.1rem;
        line-height: 1.7;
    }
    
    .page-body h2, .page-body h3, .page-body h4 {
        color: var(--primary);
        margin-top: 30px;
        margin-bottom: 15px;
    }
    
    .page-body a {
        color: var(--primary);
        text-decoration: none;
    }
    
    .page-body a:hover {
        text-decoration: underline;
    }
    
    .page-body ul, .page-body ol {
        margin-bottom: 20px;
    }
    
    .page-body img {
        max-width: 100%;
        height: auto;
        border-radius: 5px;
        margin: 20px 0;
    }
    
    .page-body table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
    }
    
    .page-body table th, .page-body table td {
        padding: 10px;
        border: 1px solid #444;
    }
    
    .page-body table th {
        background-color: var(--darker);
    }
    
    .breadcrumb {
        background-color: rgba(0,0,0,0.2);
        padding: 10px 15px;
        border-radius: 5px;
    }
    
    .breadcrumb-item a {
        color: var(--primary);
    }
    
    .breadcrumb-item.active {
        color: #fff;
    }
    
    .page-children .card {
        background-color: var(--darker);
        border: none;
        border-radius: 8px;
        transition: transform 0.3s ease;
    }
    
    .page-children .card:hover {
        transform: translateY(-5px);
    }
    
    .page-children .card-title {
        color: var(--primary);
    }
    
    .page-children .card-text {
        color: #ccc;
    }
    
    @media (max-width: 768px) {
        .page-title {
            font-size: 2rem;
        }
        
        .page-content {
            padding: 20px;
        }
    }
</style>
@endpush 