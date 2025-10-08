@extends('front_end.layout.app')

@section('title', $page->meta_title ?: $page->title)

@section('meta')
<meta name="description" content="{{ $page->meta_description }}">
@if($page->meta_keywords)
<meta name="keywords" content="{{ $page->meta_keywords }}">
@endif
@endsection

@section('content')
<div class="page-header py-5 bg-gradient-dark">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 mx-auto text-center">
                <h1 class="page-title text-white mb-3 text-gradient">{{ $page->title }}</h1>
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
        <div class="col-lg-8">
            <div class="content-card">
                <div class="page-body animated-content">
                    {!! $page->content !!}
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="sidebar-wrapper">
                @php
                    $sidebarPages = \App\Models\Page::where('category', $page->category)
                        ->where('status', 1)
                        ->orderBy('order')
                        ->orderBy('title')
                        ->get();
                @endphp
                
                <div class="sidebar-card mb-4">
                    <div class="sidebar-card-header">
                        <h5 class="m-0">{{ ucfirst($page->category) }} Pages</h5>
                    </div>
                    <div class="sidebar-card-body p-0">
                        <ul class="sidebar-nav-list">
                            @foreach($sidebarPages as $sidebarPage)
                                <li class="sidebar-nav-item {{ $sidebarPage->id == $page->id ? 'active' : '' }}">
                                    <a href="{{ route('page.show', $sidebarPage->slug) }}" class="sidebar-nav-link">
                                        <i class="fas fa-chevron-right"></i>
                                        <span>{{ $sidebarPage->title }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                
                @if($page->children->isNotEmpty())
                <div class="sidebar-card">
                    <div class="sidebar-card-header">
                        <h5 class="m-0">Related Pages</h5>
                    </div>
                    <div class="sidebar-card-body">
                        <ul class="related-pages-list">
                            @foreach($page->children->where('status', 1) as $childPage)
                                <li class="related-page-item">
                                    <a href="{{ route('page.show', $childPage->slug) }}" class="related-page-link">
                                        <div class="related-page-icon">
                                            <i class="fas fa-file-alt"></i>
                                        </div>
                                        <div class="related-page-content">
                                            <h6 class="related-page-title">{{ $childPage->title }}</h6>
                                            <p class="related-page-excerpt">{{ Str::limit(strip_tags($childPage->content), 60) }}</p>
                                        </div>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                @endif

                <div class="sidebar-card mt-4">
                    <div class="sidebar-card-header">
                        <h5 class="m-0">Need Help?</h5>
                    </div>
                    <div class="sidebar-card-body">
                        <div class="support-card">
                            <div class="support-icon">
                                <i class="fas fa-headset"></i>
                            </div>
                            <h5 class="support-title">Contact Support</h5>
                            <p class="support-text">Have questions? Our support team is here to help you.</p>
                            <a href="/contact" class="btn btn-primary btn-sm btn-pill">Contact Us</a>
                        </div>
                    </div>
                </div>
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
        font-size: 2.5rem;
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
    
    .content-card {
        background-color: var(--dark);
        border-radius: 15px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        color: #fff;
        border: 1px solid rgba(255, 255, 255, 0.05);
        animation: fadeIn 0.5s ease-out;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .page-body {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #e1e1e1;
    }
    
    .page-body h2, .page-body h3, .page-body h4 {
        color: var(--primary);
        margin-top: 2rem;
        margin-bottom: 1rem;
        font-weight: 600;
        position: relative;
        padding-bottom: 10px;
    }
    
    .page-body h2::after, .page-body h3::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 60px;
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
        bottom: 0;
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
    
    /* Sidebar Styles */
    .sidebar-wrapper {
        position: relative;
        margin-top: 0;
    }
    
    .sidebar-card {
        background-color: var(--dark);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 15px;
        overflow: hidden;
        margin-bottom: 25px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        animation: fadeIn 0.5s ease-out;
        animation-delay: 0.2s;
        animation-fill-mode: both;
    }
    
    .sidebar-card-header {
        background: linear-gradient(45deg, var(--primary) 0%, rgba(var(--primary-rgb), 0.7) 100%);
        padding: 15px 20px;
        border-bottom: none;
        color: #fff;
        font-weight: 600;
        display: flex;
        align-items: center;
    }
    
    .sidebar-card-header h5 {
        font-weight: 600;
        margin: 0;
        font-size: 1.1rem;
    }
    
    .sidebar-card-body {
        padding: 20px;
        color: #fff;
    }
    
    .sidebar-nav-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .sidebar-nav-item {
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        transition: all 0.3s ease;
    }
    
    .sidebar-nav-item:last-child {
        border-bottom: none;
    }
    
    .sidebar-nav-item.active {
        background-color: rgba(var(--primary-rgb), 0.1);
        border-left: 3px solid var(--primary);
    }
    
    .sidebar-nav-link {
        display: flex;
        align-items: center;
        padding: 12px 20px;
        color: #e1e1e1;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .sidebar-nav-link i {
        color: var(--primary);
        margin-right: 10px;
        font-size: 0.75rem;
        transition: transform 0.3s ease;
    }
    
    .sidebar-nav-item.active .sidebar-nav-link {
        color: #fff;
    }
    
    .sidebar-nav-link:hover {
        background-color: rgba(255, 255, 255, 0.05);
        color: #fff;
    }
    
    .sidebar-nav-link:hover i {
        transform: translateX(3px);
    }
    
    .related-pages-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .related-page-item {
        margin-bottom: 15px;
        transition: all 0.3s ease;
    }
    
    .related-page-item:last-child {
        margin-bottom: 0;
    }
    
    .related-page-link {
        display: flex;
        text-decoration: none;
        color: #e1e1e1;
        transition: all 0.3s ease;
    }
    
    .related-page-link:hover {
        color: #fff;
    }
    
    .related-page-icon {
        width: 40px;
        height: 40px;
        min-width: 40px;
        background-color: rgba(var(--primary-rgb), 0.1);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        color: var(--primary);
        transition: all 0.3s ease;
    }
    
    .related-page-link:hover .related-page-icon {
        background-color: var(--primary);
        color: #fff;
    }
    
    .related-page-content {
        flex: 1;
    }
    
    .related-page-title {
        font-weight: 600;
        margin-bottom: 5px;
        font-size: 0.95rem;
        color: #fff;
    }
    
    .related-page-excerpt {
        font-size: 0.85rem;
        color: #aaa;
        margin: 0;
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
    
    /* Support Card */
    .support-card {
        text-align: center;
        padding: 10px;
    }
    
    .support-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(45deg, var(--primary) 0%, rgba(var(--primary-rgb), 0.7) 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        font-size: 1.8rem;
        color: #fff;
    }
    
    .support-title {
        font-weight: 600;
        margin-bottom: 10px;
        color: #fff;
    }
    
    .support-text {
        color: #aaa;
        margin-bottom: 15px;
        font-size: 0.9rem;
    }
    
    @media (max-width: 991px) {
        .sidebar-wrapper {
            margin-top: 30px;
        }
        
        .page-title {
            font-size: 2rem;
        }
        
        .page-header {
            padding: 60px 0 40px;
        }
    }
    
    @media (max-width: 767px) {
        .page-title {
            font-size: 1.8rem;
        }
        
        .page-body {
            font-size: 1rem;
        }
        
        .content-card, .sidebar-card {
            padding: 20px;
        }
    }
</style>
@endpush 