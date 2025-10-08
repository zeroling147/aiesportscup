@extends('layouts.master')

@section('title')
    {{ __('All Pages') }}
@endsection

@section('extracsslibrary')
    <link rel="stylesheet" href="{{asset('assets/js/bootstrap.bundle.min.js')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-ui/1.12.1/jquery-ui.min.css">
    <style>
        #pages-table_filter {
            float: right;
        }
        .sortable-placeholder {
            height: 50px;
            background-color: #f7f7f7;
            border: 1px dashed #ccc;
            margin-bottom: 10px;
        }
        .sortable-item {
            cursor: move;
        }
        .category-group {
            margin-bottom: 25px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        .category-title {
            margin-bottom: 15px;
            color: #333;
            text-transform: capitalize;
        }
        .badge-category {
            text-transform: capitalize;
        }
    </style>
@endsection

@section('main_content')
    <div class="container-fluid">
        <div class="card shadow-sm">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <h3>All Pages</h3>
                @can('add-content-page')
                    <a href="{{ route('admin.pages.create') }}" class="btn btn-primary text-light">
                        <i class="fa fa-plus-circle"></i> Create New Page
                    </a>
                @endcan
            </div>
            <div class="card-body">
               
                
                <div class="category-filters mb-4">
                    <div class="d-flex flex-wrap align-items-center">
                        <span class="me-2">Filter by category:</span>
                        <a href="{{ route('admin.pages.index') }}" class="btn btn-sm {{ !isset($currentCategory) ? 'btn-primary' : 'btn-outline-primary' }} me-2 mb-2">
                            All Categories
                        </a>
                        @php
                            $categories = ['main', 'footer', 'policy', 'help', 'other'];
                        @endphp
                        @foreach($categories as $cat)
                            <a href="{{ route('admin.pages.index') }}?category={{ $cat }}" 
                               class="btn btn-sm {{ isset($currentCategory) && $currentCategory == $cat ? 'btn-primary' : 'btn-outline-primary' }} me-2 mb-2">
                                {{ ucfirst($cat) }}
                            </a>
                        @endforeach
                    </div>
                </div>
                
                <ul class="nav nav-tabs mb-4" id="pagesTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button" role="tab" aria-controls="all" aria-selected="true">All Pages</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="sorted-tab" data-bs-toggle="tab" data-bs-target="#sorted" type="button" role="tab" aria-controls="sorted" aria-selected="false">By Category</button>
                    </li>
                </ul>
                
                <div class="tab-content" id="pagesTabsContent">
                    <div class="tab-pane fade show active" id="all" role="tabpanel" aria-labelledby="all-tab">
                        <div class="row">
                            <div class="col-md-12 table-responsive">
                                <table id="pages-table" class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Title</th>
                                            <th>Slug</th>
                                            <th>Category</th>
                                            <th>Template</th>
                                            <th>Order</th>
                                            {{-- <th>Status</th> --}}
                                            {{-- <th>Created By</th> --}}
                                            <th>Created At</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($pages as $page)
                                            <tr>
                                                <td>{{ $page->id }}</td>
                                                <td>{{ $page->title }}</td>
                                                <td>
                                                    <code>{{ $page->slug }}</code>
                                                    <a href="{{ route('page.show', $page->slug) }}" target="_blank" class="text-info ms-2">
                                                        <i class="fa fa-external-link-alt"></i>
                                                    </a>
                                                </td>
                                                <td><span class="badge bg-info badge-category">{{ $page->category }}</span></td>
                                                <td><span class="badge bg-secondary">{{ $page->template }}</span></td>
                                                {{-- <td>{{ $page->order }}</td> --}}
                                                <td>
                                                    @if ($page->status == 1)
                                                        <span class="badge bg-success">Active</span>
                                                    @else
                                                        <span class="badge bg-danger">Inactive</span>
                                                    @endif
                                                </td>
                                                {{-- <td>{{ $page->creator->name ?? 'N/A' }}</td> --}}
                                                <td>{{ $page->created_at->format('Y-m-d H:i') }}</td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        @can('edit-content-page')
                                                            <a href="{{ route('admin.pages.edit',$page->id) }}" class="btn btn-sm btn-info text-light">
                                                                <i class="fa fa-edit"></i>
                                                            </a>
                                                        @endcan
                                                        {{-- @can('delete-content-page')
                                                            {{-- <form action="{{ route('admin.pages.destroy', $page->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this page?');" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-danger text-light">
                                                                    <i class="fa fa-trash"></i>
                                                                </button>
                                                            </form> 
                                                        @endcan --}}
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="sorted" role="tabpanel" aria-labelledby="sorted-tab">
                        @php
                            $pagesByCategory = $pages->groupBy('category');
                        @endphp
                        
                        @foreach($pagesByCategory as $category => $categoryPages)
                            <div class="category-group">
                                <h4 class="category-title">{{ $category }}</h4>
                                <ul class="list-group sortable" data-category="{{ $category }}">
                                    @foreach($categoryPages->sortBy('order') as $page)
                                        <li class="list-group-item sortable-item d-flex justify-content-between align-items-center" data-id="{{ $page->id }}">
                                            <div>
                                                <strong>{{ $page->title }}</strong>
                                                <span class="text-muted ms-2">({{ $page->slug }})</span>
                                                @if(!$page->status)
                                                    <span class="badge bg-danger ms-2">Inactive</span>
                                                @endif
                                            </div>
                                            <div class="btn-group">
                                                <a href="{{ route('page.show', $page->slug) }}" target="_blank" class="btn btn-sm btn-secondary">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                @can('edit-content-page')
                                                    <a href="{{ route('admin.pages.edit', $page->id) }}" class="btn btn-sm btn-info text-light">
                                                        <i class="fa fa-edit"></i>
                                                    </a>
                                                @endcan
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('extraJs')
    <script type="text/javascript" src="{{asset('assets/js/jquery.dataTables.min.js')}}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-ui/1.12.1/jquery-ui.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#pages-table').DataTable({
                "order": [[ 5, "asc" ], [ 0, "desc" ]]
            });
            
            // Make the lists sortable
            $(".sortable").sortable({
                placeholder: "sortable-placeholder",
                update: function(event, ui) {
                    const category = $(this).data('category');
                    const ids = $(this).sortable('toArray', {attribute: 'data-id'});
                    
                    // Save the new order via AJAX
                    $.ajax({
                        url: "{{ route('admin.pages.updateOrder') }}",
                        method: 'POST',
                        data: {
                            ids: ids,
                            category: category,
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            console.log('Order updated successfully');
                            // Show success message
                            if (response.message) {
                                alert(response.message);
                            }
                        },
                        error: function(error) {
                            console.error('Error updating order', error);
                            alert('Error updating page order. Please try again.');
                        }
                    });
                }
            });
                }
            });
        });
    </script>
@endsection