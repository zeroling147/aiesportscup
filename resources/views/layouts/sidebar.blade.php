                    <li class="sidebar-item">
                        <a class="sidebar-link {{ Route::is('admin.blogs.*') ? 'active' : '' }}" href="{{ route('admin.blogs.index') }}">
                            <i class="ph ph-newspaper"></i>
                            <span>{{ __('Blogs') }}</span>
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link {{ Route::is('admin.pages.*') ? 'active' : '' }}" href="{{ route('admin.pages.index') }}">
                            <i class="ph ph-file-text"></i>
                            <span>{{ __('Pages') }}</span>
                        </a>
                    </li> 