@extends('installation.layout')

@section('title', 'Database Import')
@section('description', 'Import database tables and initial data')

@section('content')
    <div class="mb-4">
        <h4 class="mb-3">Database Import</h4>
        <p>Now that your database connection is set up, it's time to import the necessary tables and data.</p>
    </div>
    
    <form action="{{ route('installation.import.process') }}" method="POST">
        @csrf
        
        <div class="alert alert-info">
            <div class="d-flex">
                <div class="me-3">
                    <i class="fas fa-info-circle fa-2x"></i>
                </div>
                <div>
                    <h5 class="alert-heading">Database Import Information</h5>
                    <p class="mb-0">This process will create all necessary tables and import initial data required for Bracktix to function. This might take a few minutes depending on your server speed.</p>
                </div>
            </div>
        </div>
        
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent py-3">
                <h5 class="mb-0">Import Options</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Data to Import</label>
                    
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="import_tables" name="import_tables" value="1" checked disabled>
                        <label class="form-check-label" for="import_tables">
                            <strong>Database Tables</strong> <span class="badge bg-danger">Required</span>
                        </label>
                        <div class="form-text">Core database tables (users, settings, tournaments, etc.)</div>
                    </div>
                    
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="import_demo" name="import_demo" value="1" {{ old('import_demo') ? 'checked' : '' }}>
                        <label class="form-check-label" for="import_demo">
                            <strong>Demo Data</strong> <span class="badge bg-secondary">Optional</span>
                        </label>
                        <div class="form-text">Include sample tournaments and data to help you get started</div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="db_prefix" class="form-label">Table Prefix</label>
                    <input type="text" class="form-control {{ $errors->has('db_prefix') ? 'is-invalid' : '' }}" id="db_prefix" name="db_prefix" value="{{ old('db_prefix', '') }}" placeholder="Optional">
                    @if($errors->has('db_prefix'))
                        <div class="invalid-feedback">{{ $errors->first('db_prefix') }}</div>
                    @endif
                    <div class="form-text">Add a prefix to all database tables (e.g., 'bx_'). Leave empty for no prefix.</div>
                </div>
            </div>
        </div>
        
        <div class="alert alert-warning">
            <div class="d-flex">
                <div class="me-3">
                    <i class="fas fa-exclamation-triangle fa-2x"></i>
                </div>
                <div>
                    <h5 class="alert-heading">Important Notice</h5>
                    <p class="mb-0">This process will create tables in your database. If you already have tables with the same names, they may be overwritten. Make sure you have a backup if needed.</p>
                </div>
            </div>
        </div>
        
        <div class="text-end mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-database me-1"></i> Import Database
            </button>
        </div>
    </form>
@endsection

@section('footer')
    <a href="{{ route('installation.database') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Back
    </a>
    <div></div>
@endsection

@section('scripts')
<script>
    // Toggle disable/enable of migration and seeders based on SQL import selection
    document.addEventListener('DOMContentLoaded', function() {
        const useSqlFile = document.getElementById('use_sql_file');
        const useMigrations = document.getElementById('use_migrations');
        const useSeeders = document.getElementById('use_seeders');
        
        useSqlFile.addEventListener('change', function() {
            if (this.checked) {
                useMigrations.checked = false;
                useSeeders.checked = false;
                useMigrations.disabled = true;
                useSeeders.disabled = true;
            } else {
                useMigrations.disabled = false;
                useSeeders.disabled = false;
                useMigrations.checked = true;
            }
        });
        
        useMigrations.addEventListener('change', function() {
            if (this.checked && useSqlFile.checked) {
                useSqlFile.checked = false;
            }
        });
    });
</script>
@endsection 