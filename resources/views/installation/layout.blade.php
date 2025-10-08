<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title') - Bracktix Installation</title>
    <meta name="description" content="@yield('description')">
    
    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- CSS Libraries -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #3b82f6;
            --primary-hover: #2563eb;
            --secondary-color: #64748b;
            --success-color: #22c55e;
            --danger-color: #ef4444;
            --warning-color: #f59e0b;
            --info-color: #0ea5e9;
            --background-color: #f8fafc;
            --text-color: #334155;
            --muted-color: #94a3b8;
            --border-color: #e2e8f0;
            --card-bg: #ffffff;
            --step-active: #3b82f6;
            --step-complete: #22c55e;
            --step-inactive: #cbd5e1;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--background-color);
            color: var(--text-color);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .installer-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }
        
        .installer-container {
            width: 100%;
            max-width: 850px;
        }
        
        .installer-card {
            background-color: var(--card-bg);
            border-radius: 0.75rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            border: none;
        }
        
        .installer-header {
            padding: 2rem 2rem 1rem;
            text-align: center;
            border-bottom: 1px solid var(--border-color);
            background-color: #f8fafc;
        }
        
        .installer-header .logo {
            max-width: 150px;
            margin-bottom: 1rem;
        }
        
        .installer-header h1 {
            font-size: 1.75rem;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }
        
        .installer-header p {
            color: var(--secondary-color);
            margin-bottom: 0;
        }
        
        .installer-body {
            padding: 2rem;
        }
        
        .installer-footer {
            padding: 1rem 2rem;
            background-color: #f8fafc;
            border-top: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-primary:hover, .btn-primary:focus {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
        }
        
        .btn-outline-secondary {
            color: var(--secondary-color);
            border-color: var(--secondary-color);
        }
        
        .installer-steps {
            display: flex;
            margin-bottom: 2rem;
            padding: 0 1rem;
            justify-content: space-between;
            position: relative;
        }
        
        .installer-steps::before {
            content: '';
            position: absolute;
            top: 15px;
            left: 0;
            right: 0;
            height: 2px;
            background-color: var(--step-inactive);
            z-index: 0;
        }
        
        .step-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            z-index: 1;
        }
        
        .step-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background-color: var(--step-inactive);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 16px;
            margin-bottom: 0.5rem;
        }
        
        .step-label {
            font-size: 0.8rem;
            color: var(--muted-color);
            text-align: center;
            max-width: 100px;
        }
        
        .step-item.active .step-icon {
            background-color: var(--step-active);
        }
        
        .step-item.active .step-label {
            color: var(--primary-color);
            font-weight: 500;
        }
        
        .step-item.complete .step-icon {
            background-color: var(--step-complete);
        }
        
        .list-group-item {
            border-left: none;
            border-right: none;
            padding: 1rem 1.25rem;
        }
        
        .list-group-item:first-child {
            border-top: none;
        }
        
        .list-group-item:last-child {
            border-bottom: none;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            font-weight: 500;
            margin-bottom: 0.5rem;
        }
        
        .form-control {
            border-radius: 0.5rem;
            padding: 0.6rem 1rem;
            border: 1px solid var(--border-color);
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.15);
        }
        
        .text-success {
            color: var(--success-color) !important;
        }
        
        .text-danger {
            color: var(--danger-color) !important;
        }
        
        .alert {
            border-radius: 0.5rem;
            border: none;
        }
        
        .alert-success {
            background-color: rgba(34, 197, 94, 0.1);
            color: var(--success-color);
        }
        
        .alert-danger {
            background-color: rgba(239, 68, 68, 0.1);
            color: var(--danger-color);
        }
        
        .alert-warning {
            background-color: rgba(245, 158, 11, 0.1);
            color: var(--warning-color);
        }
        
        .welcome-icon {
            font-size: 4rem;
            color: var(--primary-color);
            margin-bottom: 1.5rem;
        }
        
        .success-icon {
            font-size: 4rem;
            color: var(--success-color);
            margin-bottom: 1.5rem;
        }
        
        @media (max-width: 768px) {
            .installer-steps {
                padding: 0;
            }
            
            .step-label {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="installer-wrapper">
        <div class="installer-container">
            <div class="installer-card card">
                <div class="installer-header">
                    <img src="{{ asset('placeholder/logo.png') }}" alt="Bracktix Logo" class="logo" width='100%' onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTUwIiBoZWlnaHQ9IjQwIiB2aWV3Qm94PSIwIDAgMTUwIDQwIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxwYXRoIGQ9Ik0yMC44OTQ1IDIwLjgzOTlDMjUuODQwOCAyMC44Mzk5IDI5Ljg1MDYgMTYuODMwMSAyOS44NTA2IDExLjg4MzlDMjkuODUwNiA2LjkzNzYgMjUuODQwOCAyLjkyNzczIDIwLjg5NDUgMi45MjcyN0MxNS45NDgzIDIuOTI3MjcgMTEuOTM4NSA2LjkzNzYgMTEuOTM4NSAxMS44ODM5QzExLjkzODUgMTYuODMwMSAxNS45NDgzIDIwLjgzOTkgMjAuODk0NSAyMC44Mzk5WiIgZmlsbD0iIzNCODJGNiIvPjxwYXRoIGQ9Ik0zOC4zNjA0IDM3LjY2MzJDNDMuMzA2NiAzNy42NjMyIDQ3LjMxNjQgMzMuNjUzNCA0Ny4zMTY0IDI4LjcwNzJDNDcuMzE2NCAyMy43NjA5IDQzLjMwNjYgMTkuNzUxMSAzOC4zNjA0IDE5Ljc1MTFDMzMuNDE0MSAxOS43NTExIDI5LjQwNDMgMjMuNzYwOSAyOS40MDQzIDI4LjcwNzJDMjkuNDA0MyAzMy42NTM0IDMzLjQxNDEgMzcuNjYzMiAzOC4zNjA0IDM3LjY2MzJaIiBmaWxsPSIjM0I4MkY2Ii8+PHBhdGggZD0iTTMyLjkzMzkgOS4wOTk4NUwyMS45MzQxIDI2LjgxMDZDMjEuNDMzNiAyNy41ODM3IDIxLjY3MjQgMjguNTk3MyAyMi40NDU1IDI5LjA5NzhDMjMuMjE4NiAyOS41OTgzIDI0LjIzMjIgMjkuMzU5NSAyNC43MzI3IDI4LjU4NjNMMzUuNzMyNSAxMC44NzU2QzM2LjIzMyAxMC4xMDI1IDM1Ljk5NDIgOS4wODg4NCAzNS4yMjExIDguNTg4MzhDMzQuNDQ4IDguMDg3OTMgMzMuNDM0NCA4LjMyNjczIDMyLjkzMzkgOS4wOTk4NVoiIGZpbGw9IiMzQjgyRjYiLz48cGF0aCBkPSJNNTcuMjEwOSAyNC41MTc2VjI0LjM3NTVDNTcuMjEwOSAxOS4yMDAyIDYxLjEwODQgMTUuMDQ0OSA2Ni44MTk4IDE1LjA0NDlDNzIuNTMxMiAxNS4wNDQ5IDc2LjM3MTIgMTkuMTQyNiA3Ni4zNzEyIDI0LjM3NTVWMjQuNTE3NkM3Ni4zNzEyIDI5LjY5MyA3Mi40NzM3IDMzLjg0ODMgNjYuNzYyMiAzMy44NDgzQzYxLjA1MDggMzMuODQ4MyA1Ny4yMTA5IDI5Ljc1MDUgNTcuMjEwOSAyNC41MTc2Wk03MS4yMjQxIDI0LjUxNzZWMjQuMzc1NUM3MS4yMjQxIDIxLjYyOTQgNjkuNTY1OCAyMC4wMjg3IDY2LjgxOTggMjAuMDI4N0M2NC4wNzM3IDIwLjAyODcgNjIuNDE1NCAyMS42Mjk0IDYyLjQxNTQgMjQuMzc1NVYyNC41MTc2QzYyLjQxNTQgMjcuMjYzNyA2NC4wNzM3IDI4Ljg2NDQgNjYuNzYyMiAyOC44NjQ0QzY5LjUwODIgMjguODY0NCA3MS4yMjQxIDI3LjI2MzcgNzEuMjI0MSAyNC41MTc2WiIgZmlsbD0iIzMzNDE1NSIvPjxwYXRoIGQ9Ik03OC44MzEyIDE1LjQ3MzZIODMuOTc4MlYxOC4yNzc0SDg0LjA5MzRDODQuNzIxMSAxNi42NzY3IDg2LjAzMzkgMTUuMDQ0OSA4OC40OTQ2IDE1LjA0NDlDODkuMjY1IDE1LjA0NDkgODkuODkyNyAxNS4xNiA5MC40MDYgMTUuMzU5OEw4OC43NDc2IDE5Ljk3MDZDODguMjkxOSAxOS43MTMzIDg3Ljc3ODYgMTkuNTcxMiA4Ny4wNjU3IDE5LjU3MTJDODQuOTUyMiAxOS41NzEyIDgzLjk3ODIgMjEuMzQ0NiA4My45NzgyIDI0LjAzMzJWMzMuNDE5Nkg3OC44MzEyVjE1LjQ3MzZaIiBmaWxsPSIjMzM0MTU1Ii8+PHBhdGggZD0iTTkxLjQ0MTQgMTUuNDczNkg5Ni42NDU5VjMzLjQxOTZIOTEuNDQxNFYxNS40NzM2Wk05NC4wNzI0IDEyLjg5NTJDOTIuNTI5MiAxMi44OTUyIDkxLjI3MzggMTEuNjk3NCA5MS4yNzM4IDEwLjE1NDJDOTEuMjczOCA4LjYxMTAyIDkyLjUyOTIgNy40MTMyIDk0LjA3MjQgNy40MTMyQzk1LjYxNTYgNy40MTMyIDk2Ljg3MSA4LjYxMTAyIDk2Ljg3MSAxMC4xNTQyQzk2Ljg3MSAxMS42OTc0IDk1LjYxNTYgMTIuODk1MiA5NC4wNzI0IDEyLjg5NTJaIiBmaWxsPSIjMzM0MTU1Ii8+PHBhdGggZD0iTTEwNS42NDMgMzMuODQ4M0MxMDAuMzI1IDMzLjg0ODMgOTYuNjQ2IDI5Ljc1MDUgOTYuNjQ2IDI0LjUxNzZWMjQuMzc1NUM5Ni42NDYgMTkuMTQyNiAxMDAuMzI1IDE1LjA0NDkgMTA1LjY0MyAxNS4wNDQ5QzEwOS4yNTEgMTUuMDQ0OSAxMTEuNTk1IDE2LjUzMDYgMTEyLjYyNiAxOC4yMTk4SDExMi43NEwxMTIuNjI2IDcuODQxODhIMTE3LjgzVjMzLjQxOTZIMTEyLjY4NFYzMC42MTU4SDExMi41NjlDMTExLjU5NSAzMi4zNjI2IDEwOS4yNTEgMzMuODQ4MyAxMDUuNjQzIDMzLjg0ODNaTTEwNy4xMDEgMjguODA2OEMxMDkuOTA1IDI4LjgwNjggMTExLjY1MiAyNy4xNDg2IDExMS42NTIgMjQuNTE3NlYyNC4zNzU1QzExMS42NTIgMjEuNzQ0NiAxMDkuOTA1IDIwLjA4NjMgMTA3LjEwMSAyMC4wODYzQzEwNC4yOTggMjAuMDg2MyAxMDIuNTUxIDIxLjc0NDYgMTAyLjU1MSAyNC4zNzU1VjI0LjUxNzZDMTAyLjU1MSAyNy4xNDg2IDEwNC4yOTggMjguODA2OCAxMDcuMTAxIDI4LjgwNjhaIiBmaWxsPSIjMzM0MTU1Ii8+PHBhdGggZD0iTTEyMC44MzQgMzMuNDE5NlYyMC41MTVIMTE4LjM3M1YxNS40NzM2SDEyMC44MzRWMTEuMTk4NkMxMjAuODM0IDcuMTI5MDggMTIyLjkxOSA0LjkwNjY0IDEyNy4xNTIgNC45MDY2NEMxMjguNDY1IDQuOTA2NjQgMTI5LjcyIDUuMDQ4OCAxMzAuMzQ4IDUuMTkwOVY5Ljk1NDQyQzEyOS44MzUgOS44Njk3OCAxMjkuMTUgOS44MTIyMiAxMjguNDkzIDkuODEyMjJDMTI3LjE1MiA5LjgxMjIyIDEyNS45ODIgMTAuNDExMyAxMjUuOTgyIDEyLjA5NzJWMTUuNDczNkgxMzAuMDYzVjIwLjUxNUgxMjUuOTgyVjMzLjQxOTZIMTIwLjgzNFoiIGZpbGw9IiMzMzQxNTUiLz48cGF0aCBkPSJNMTMxLjMyMSAyNC41MTc2VjI0LjM3NTVDMTMxLjMyMSAxOS4xOTk0IDEzNS4yMTggMTUuMDQ0OSAxNDAuODU5IDE1LjA0NDlDMTQ3LjAyOSAxNS4wNDQ5IDE1MC4zMDYgMTkuNDI4MiAxNTAuMzA2IDI0LjcxNzRDMTUwLjMwNiAyNS4yMDIzIDE1MC4yNzggMjUuNjg3MiAxNTAuMjIxIDI2LjIwMDVIMTM2LjQ0QzEzNi43ODMgMjguNDIyOSAxMzguMjQgMjkuNDI1NSAxNDAuNTE2IDI5LjQyNTVDMTQyLjA1OSAyOS40MjU1IDE0My4wMDMgMjguNzkxNyAxNDMuMzc0IDI3Ljc0NjhIMTQ5Ljk5MkMxNDkuMTkzIDMxLjMzMjMgMTQ2LjA0NyAzMy44NDgzIDE0MC40NjkgMzMuODQ4M0MxMzQuOTk5IDMzLjg0ODMgMTMxLjMyMSAzMC4wNjUgMTMxLjMyMSAyNC41MTc2Wk0xNDQuODg5IDIyLjU5NTlDMTQ0LjYwNCAyMC40OTA1IDE0My4wODkgMTkuMjkyNyAxNDAuOTE2IDE5LjI5MjdDMTM4Ljg1OCAxOS4yOTI3IDEzNy4yMjggMjAuNDMzIDE0My42OTggMjIuNTk1OSIgZmlsbD0iIzMzNDE1NSIvPjwvc3ZnPg==';">
                    <h1>@yield('title', 'Installation Wizard')</h1>
                    <p>@yield('description', 'Complete the steps to install your application')</p>
                </div>
                
                @if(!Request::is('install'))
                <div class="installer-steps">
                    <div class="step-item {{ Request::is('install') ? 'active' : (Request::is('install/requirements') || Request::is('install/permissions') || Request::is('install/environment') || Request::is('install/database') || Request::is('install/import') || Request::is('install/settings') || Request::is('install/complete') ? 'complete' : '') }}">
                        <div class="step-icon">
                            <i class="fas {{ Request::is('install') ? 'fa-circle' : 'fa-check' }}"></i>
                        </div>
                        <div class="step-label">Welcome</div>
                    </div>
                    
                    <div class="step-item {{ Request::is('install/requirements') ? 'active' : (Request::is('install/permissions') || Request::is('install/environment') || Request::is('install/database') || Request::is('install/import') || Request::is('install/settings') || Request::is('install/complete') ? 'complete' : '') }}">
                        <div class="step-icon">
                            <i class="fas {{ Request::is('install/requirements') ? 'fa-circle' : (Request::is('install/permissions') || Request::is('install/environment') || Request::is('install/database') || Request::is('install/import') || Request::is('install/settings') || Request::is('install/complete') ? 'fa-check' : 'fa-circle') }}"></i>
                        </div>
                        <div class="step-label">Requirements</div>
                    </div>
                    
                    <div class="step-item {{ Request::is('install/permissions') ? 'active' : (Request::is('install/environment') || Request::is('install/database') || Request::is('install/import') || Request::is('install/settings') || Request::is('install/complete') ? 'complete' : '') }}">
                        <div class="step-icon">
                            <i class="fas {{ Request::is('install/permissions') ? 'fa-circle' : (Request::is('install/environment') || Request::is('install/database') || Request::is('install/import') || Request::is('install/settings') || Request::is('install/complete') ? 'fa-check' : 'fa-circle') }}"></i>
                        </div>
                        <div class="step-label">Permissions</div>
                    </div>
                    
                    <div class="step-item {{ Request::is('install/environment') ? 'active' : (Request::is('install/database') || Request::is('install/import') || Request::is('install/settings') || Request::is('install/complete') ? 'complete' : '') }}">
                        <div class="step-icon">
                            <i class="fas {{ Request::is('install/environment') ? 'fa-circle' : (Request::is('install/database') || Request::is('install/import') || Request::is('install/settings') || Request::is('install/complete') ? 'fa-check' : 'fa-circle') }}"></i>
                        </div>
                        <div class="step-label">Environment</div>
                    </div>
                    
                    <div class="step-item {{ Request::is('install/database') ? 'active' : (Request::is('install/import') || Request::is('install/settings') || Request::is('install/complete') ? 'complete' : '') }}">
                        <div class="step-icon">
                            <i class="fas {{ Request::is('install/database') ? 'fa-circle' : (Request::is('install/import') || Request::is('install/settings') || Request::is('install/complete') ? 'fa-check' : 'fa-circle') }}"></i>
                        </div>
                        <div class="step-label">Database</div>
                    </div>
                    
                  
                </div>
                @endif
                
                <div class="installer-body">
                    @if(session()->has('error'))
                        <div class="alert alert-danger mb-4">
                            <i class="fas fa-exclamation-circle me-2"></i> {{ session()->get('error') }}
                        </div>
                    @endif
                    
                    @if(session()->has('success'))
                        <div class="alert alert-success mb-4">
                            <i class="fas fa-check-circle me-2"></i> {{ session()->get('success') }}
                        </div>
                    @endif
                    
                    @if(!isset($errors))
                        @php $errors = new \Illuminate\Support\ViewErrorBag; @endphp
                    @endif
                    
                    @yield('content')
                </div>
                
                @hasSection('footer')
                <div class="installer-footer">
                    @yield('footer')
                </div>
                @endif
            </div>
            
            <div class="text-center mt-4">
                <p class="text-muted small">&copy; {{ date('Y') }} Bracktix. All rights reserved.</p>
            </div>
        </div>
    </div>
    
    <!-- JavaScript Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    @yield('scripts')
</body>
</html> 