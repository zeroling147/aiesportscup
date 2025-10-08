@extends('layouts.master')

@section('title', __('Edit Page'))

@section('extracsslibrary')
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
    <style>
        /* Editor container styles */
        .note-editor {
            margin-bottom: 20px;
            border: 1px solid #ced4da !important;
            box-shadow: none !important;
        }
        
        /* Toolbar styles */
        .note-toolbar {
            background-color: #f8f9fa !important;
            border-bottom: 1px solid #ced4da !important;
            padding: 5px !important;
        }
        
        /* Button styles */
        .note-btn {
            background-color: transparent !important;
            border: 1px solid #dee2e6 !important;
            padding: 5px 10px !important;
            font-size: 13px !important;
            color: #333 !important;
            border-radius: 3px !important;
            margin: 2px !important;
        }
        
        .note-btn:hover {
            background-color: #e9ecef !important;
            border-color: #ced4da !important;
        }
        
        /* Editing area styles */
        .note-editing-area {
            background-color: #fff !important;
        }
        
        .note-editable {
            background-color: #fff !important;
            color: #333 !important;
            padding: 15px !important;
            min-height: 400px !important;
            font-size: 14px !important;
            line-height: 1.6 !important;
        }
        
        /* Dropdown styles */
        .note-dropdown-menu {
            min-width: 100px !important;
            padding: 5px 0 !important;
            background-color: #fff !important;
            border: 1px solid rgba(0,0,0,.15) !important;
            border-radius: 4px !important;
        }
        
        /* Status bar styles */
        .note-statusbar {
            border-top: 1px solid #ced4da !important;
            background-color: #f8f9fa !important;
        }

        /* Modal styles */
        .note-modal-title {
            font-size: 18px !important;
            color: #333 !important;
        }
        
        /* Fix for scroll event warnings */
        .note-editing-area {
            -webkit-overflow-scrolling: touch;
        }
    </style>
@endsection

@section('main_content')
<div class="container-fluid">
    <div class="card shadow-sm">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h3>Edit Page: {{ $page->title }}</h3>
            <div>
                <a href="{{ route('page.show', $page->slug) }}" class="btn btn-info text-light me-2" target="_blank">
                    <i class="fa fa-eye"></i> View Page
                </a>
                <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary text-light">
                    <i class="fa fa-arrow-left"></i> Back to Pages
                </a>
            </div>
        </div>
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.pages.update', $page->id) }}" method="POST" id="edit-page-form">
                @csrf
                @method('PUT')
                
                <div class="row mb-3">
                    <div class="col-md-8">
                        <div class="form-group mb-3">
                            <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $page->title) }}" required>
                            <small class="form-text text-muted">The title of the page.</small>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="slug" class="form-label">Slug</label>
                            <input type="text" name="slug" id="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $page->slug) }}">
                            <small class="form-text text-muted">The URL-friendly version of the title. Leave blank to auto-generate from title.</small>
                            @error('slug')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                <option value="1" {{ old('status', $page->status) == 1 ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('status', $page->status) == 0 ? 'selected' : '' }}>Inactive</option>
                            </select>
                            <small class="form-text text-muted">Whether the page is publicly visible.</small>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
                            <select name="category" id="category" class="form-control @error('category') is-invalid @enderror" required>
                                @foreach($categories as $category)
                                    <option value="{{ $category }}" {{ old('category', $page->category) == $category ? 'selected' : '' }}>{{ ucfirst($category) }}</option>
                                @endforeach
                            </select>
                            <small class="form-text text-muted">The page category determines where it appears.</small>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="template" class="form-label">Template <span class="text-danger">*</span></label>
                            <select name="template" id="template" class="form-control @error('template') is-invalid @enderror" required>
                                @foreach($templates as $template)
                                    <option value="{{ $template }}" {{ old('template', $page->template) == $template ? 'selected' : '' }}>{{ ucfirst(str_replace('-', ' ', $template)) }}</option>
                                @endforeach
                            </select>
                            <small class="form-text text-muted">The layout template for this page.</small>
                            @error('template')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="order" class="form-label">Order</label>
                            <input type="number" name="order" id="order" class="form-control @error('order') is-invalid @enderror" value="{{ old('order', $page->order) }}" min="0">
                            <small class="form-text text-muted">Pages with lower order values appear first.</small>
                            @error('order')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="parent_id" class="form-label">Parent Page</label>
                            <select name="parent_id" id="parent_id" class="form-control @error('parent_id') is-invalid @enderror">
                                <option value="">None (Top Level)</option>
                                @foreach($pages as $parentPage)
                                    <option value="{{ $parentPage->id }}" {{ old('parent_id', $page->parent_id) == $parentPage->id ? 'selected' : '' }}>{{ $parentPage->title }}</option>
                                @endforeach
                            </select>
                            <small class="form-text text-muted">Optional parent page for hierarchy.</small>
                            @error('parent_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">Created</label>
                            <p class="form-control-static">{{ $page->created_at->format('Y-m-d H:i') }}</p>
                            <p class="text-muted small">by {{ $page->creator->name ?? 'Unknown' }}</p>
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">Last Updated</label>
                            <p class="form-control-static">{{ $page->updated_at->format('Y-m-d H:i') }}</p>
                            <p class="text-muted small">by {{ $page->updater->name ?? 'Unknown' }}</p>
                        </div>
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label for="content" class="form-label">Content <span class="text-danger">*</span></label>
                    <textarea name="content" id="contentdata" class="form-control @error('content') is-invalid @enderror">{{ old('content', $page->content) }}</textarea>
                    <small class="form-text text-muted">The main content of the page.</small>
                    @error('content')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">SEO Settings</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label for="meta_title" class="form-label">Meta Title</label>
                                    <input type="text" name="meta_title" id="meta_title" class="form-control @error('meta_title') is-invalid @enderror" value="{{ old('meta_title', $page->meta_title) }}">
                                    <small class="form-text text-muted">Custom title for SEO (defaults to page title if empty).</small>
                                    @error('meta_title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="meta_description" class="form-label">Meta Description</label>
                                    <textarea name="meta_description" id="meta_description" class="form-control @error('meta_description') is-invalid @enderror" rows="3">{{ old('meta_description', $page->meta_description) }}</textarea>
                                    <small class="form-text text-muted">Short description for search engines (recommended 150-160 characters).</small>
                                    @error('meta_description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="meta_keywords" class="form-label">Meta Keywords</label>
                                    <input type="text" name="meta_keywords" id="meta_keywords" class="form-control @error('meta_keywords') is-invalid @enderror" value="{{ old('meta_keywords', $page->meta_keywords) }}">
                                    <small class="form-text text-muted">Keywords separated by commas.</small>
                                    @error('meta_keywords')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group mt-4">
                    <button type="submit" class="btn btn-success text-light">
                        <i class="fa fa-save"></i> Update Page
                    </button>
                    <a href="{{ route('admin.pages.index') }}" class="btn btn-danger text-light">
                        <i class="fa fa-times"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('extraJs')
    <!-- jQuery (required for Summernote) -->
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#contentdata').summernote({
                height:'800px',
            });

            // Auto-generate slug from title
            $('#title').on('blur', function() {
                const titleValue = $(this).val();
                const slugField = $('#slug');
                const originalSlug = "{{ $page->slug }}";
                
                // Only auto-generate if slug field is empty or matches the original value
                if (slugField.val() === '' || slugField.val() === originalSlug) {
                    const slug = titleValue
                        .toLowerCase()
                        .replace(/[^\w\s-]/g, '')
                        .replace(/\s+/g, '-')
                        .replace(/-+/g, '-')
                        .trim();
                    
                    slugField.val(slug);
                }
            });

            // Update meta title based on page title if empty
            $('#title').on('blur', function() {
                const titleValue = $(this).val();
                const metaTitleField = $('#meta_title');
                
                if (metaTitleField.val() === '') {
                    metaTitleField.val(titleValue);
                }
            });
        });
    </script>
@endsection