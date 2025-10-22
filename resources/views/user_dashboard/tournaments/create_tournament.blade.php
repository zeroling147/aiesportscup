@extends('layouts.userdashbaord')

@section('title', __('Add New Tournament'))
@section('extracsslibrary')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets_dashboard/css/summernote.min.css') }}">
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/vanillajs-datepicker@1.3.4/dist/css/datepicker.min.css">
    <style>
        /* Tournament Creation Theme */
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --secondary: #7c3aed;
            --accent: #f59e0b;
            --success: #10b981;
            --background: #f8fafc;
            --surface: #ffffff;
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --border: #e2e8f0;
        }

        body {
            background: var(--background);
            color: var(--text-primary);
        }

        /* Hero Section */
        .tournament-hero {
            background: linear-gradient(135deg, #ffffff17 0%, #7c3aed4f 100%);
            padding: 3rem 0;
            margin-bottom: 2rem;
            border-radius: 0 0 2rem 2rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        .tournament-hero h4 {
            color: white;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .tournament-hero p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.1rem;
            max-width: 600px;
        }

        /* Progress Steps */
        .tournament-progress {
            position: relative;
            padding: 2rem 0;
            margin-bottom: 3rem;
        }

        .progress-steps {
            display: flex;
            justify-content: space-between;
            position: relative;
            max-width: 800px;
            margin: 0 auto;
        }

        .progress-steps::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--border);
            transform: translateY(-50%);
            z-index: 1;
        }

        .progress-step {
            position: relative;
            z-index: 2;
            background: var(--surface);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: var(--text-secondary);
            border: 2px solid var(--border);
            transition: all 0.3s ease;
        }

        /* Prize Fields Styling */
        #prizeFields {
            background: var(--surface);
            border-radius: 12px;
            padding: 1.5rem;
            border: 1px solid var(--border);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        #prizeFields h6 {
            color: var(--text-primary);
            font-weight: 600;
            font-size: 1.1rem;
        }

        .prize-row .form-label {
            color: var(--text-primary) !important;
            font-weight: 600 !important;
            font-size: 0.95rem !important;
            margin-bottom: 0.5rem !important;
            text-shadow: none !important;
        }

        .prize-row .form-control {
            background: var(--surface) !important;
            border: 2px solid var(--border) !important;
            border-radius: 8px !important;
            padding: 0.75rem 1rem !important;
            font-size: 0.95rem !important;
            font-weight: 500 !important;
            color: var(--text-primary) !important;
            transition: all 0.3s ease !important;
        }

        .prize-row .form-control:focus {
            border-color: var(--primary) !important;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1) !important;
            background: var(--surface) !important;
            color: var(--text-primary) !important;
        }

        .prize-row .form-control::placeholder {
            color: var(--text-secondary) !important;
            font-weight: 400 !important;
        }

        #addPrizeBtn {
            font-weight: 600;
            font-size: 0.9rem;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        #addPrizeBtn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(37, 99, 235, 0.2);
        }

        .remove-prize-btn {
            border-radius: 8px !important;
            transition: all 0.3s ease !important;
        }

        .remove-prize-btn:hover {
            transform: translateY(-1px) !important;
            box-shadow: 0 4px 8px rgba(239, 68, 68, 0.2) !important;
        }

        .progress-step.active {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
            transform: scale(1.1);
            box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.3);
        }

        .progress-step.completed {
            background: var(--success);
            border-color: var(--success);
            color: white;
        }

        .progress-label {
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            margin-top: 0.5rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--text-secondary);
            white-space: nowrap;
        }

        .progress-step.active .progress-label {
            color: var(--primary);
            font-weight: 600;
        }

        /* Form Sections */
        .form-section {
            display: none;
            animation: slideIn 0.5s ease-out;
        }

        .form-section.current {
            display: block;
        }

        .form-section-title {
            font-size: 1.5rem;
            font-weight: 600;
         
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--border);
        }

        /* Card Selection */
        .selection-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .selection-card {
            background: var(--surface);
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            cursor: pointer;
            border: 2px solid transparent;
        }

        .selection-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .selection-card.selected {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .selection-card img {
            width: 100%;
            height: 150px;
            object-fit: cover;
        }

        .selection-card-content {
            padding: 1.5rem;
        }

        .selection-card-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .selection-card-description {
            color: var(--text-secondary);
            font-size: 0.875rem;
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 2rem;
        }

        .form-label {
            display: block;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.75rem;
        }

        .form-control {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid var(--border);
            border-radius: 0.75rem;
            background: var(--surface);
            color: var(--text-primary) !important;
            -webkit-text-fill-color: var(--text-primary) !important;
            background-clip: initial !important;
            -webkit-background-clip: initial !important;
            text-shadow: none !important;
            transition: all 0.3s ease;
        }

        .form-control::placeholder {
            color: var(--text-secondary) !important;
            opacity: 0.7;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
            outline: none;
            color: var(--text-primary) !important;
        }

        /* Specific styles for contact options input fields */
        input[name*="contact_options"] {
            background-color: #ffffff !important;
            color: #1e293b !important;
            -webkit-text-fill-color: #1e293b !important;
            border: 2px solid #e2e8f0 !important;
        }

        input[name*="contact_options"]:focus {
            background-color: #ffffff !important;
            color: #1e293b !important;
            -webkit-text-fill-color: #1e293b !important;
            border-color: #2563eb !important;
        }

        input[name*="contact_options"]::placeholder {
             color: #64748b !important;
             opacity: 0.8 !important;
         }

         /* Specific styles for tournament name, start date, end date input fields */
         input[name="name"], 
         input[name="dateIni"], 
         input[name="dateFin"] {
             background-color: #ffffff !important;
             color: #1e293b !important;
             -webkit-text-fill-color: #1e293b !important;
             border: 2px solid #e2e8f0 !important;
             font-weight: 500;
         }

         input[name="name"]:focus, 
         input[name="dateIni"]:focus, 
         input[name="dateFin"]:focus {
             background-color: #ffffff !important;
             color: #1e293b !important;
             -webkit-text-fill-color: #1e293b !important;
             border-color: #2563eb !important;
             box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
         }

         input[name="name"]::placeholder, 
         input[name="dateIni"]::placeholder, 
         input[name="dateFin"]::placeholder {
             color: #64748b !important;
             opacity: 0.8 !important;
         }

         /* Specific styles for Start Time and Banner Image input fields */
         input[name="start_time"], 
         input[name="banner"] {
             background-color: #ffffff !important;
             color: #1e293b !important;
             -webkit-text-fill-color: #1e293b !important;
             border: 2px solid #e2e8f0 !important;
             font-weight: 500;
         }

         input[name="start_time"]:focus, 
         input[name="banner"]:focus {
             background-color: #ffffff !important;
             color: #1e293b !important;
             -webkit-text-fill-color: #1e293b !important;
             border-color: #2563eb !important;
             box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
         }

         input[name="start_time"]::placeholder, 
         input[name="banner"]::placeholder {
             color: #64748b !important;
             opacity: 0.8 !important;
         }

         /* Specific styles for Advanced Settings input fields */
         input[name="registration_participant_limit"], 
         input[name="first_prize"], 
         input[name="second_prize"] {
             background-color: #ffffff !important;
             color: #1e293b !important;
             -webkit-text-fill-color: #1e293b !important;
             border: 2px solid #e2e8f0 !important;
             font-weight: 500;
             pointer-events: auto !important;
             -webkit-user-select: text !important;
             -moz-user-select: text !important;
             -ms-user-select: text !important;
             user-select: text !important;
             cursor: text !important;
         }

         input[name="registration_participant_limit"]:focus, 
         input[name="first_prize"]:focus, 
         input[name="second_prize"]:focus {
             background-color: #ffffff !important;
             color: #1e293b !important;
             -webkit-text-fill-color: #1e293b !important;
             border-color: #2563eb !important;
             box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
             outline: none !important;
         }

         input[name="registration_participant_limit"]::placeholder, 
         input[name="first_prize"]::placeholder, 
         input[name="second_prize"]::placeholder {
             color: #64748b !important;
             opacity: 0.8 !important;
         }

         /* Ensure prize fields container is fully usable when displayed */
         #prizeFields {
             pointer-events: auto !important;
         }

         #prizeFields input {
             pointer-events: auto !important;
             -webkit-user-select: text !important;
             user-select: text !important;
         }

        /* Fix transparent text issue for select elements */
        select.form-control,
        select.form-control option,
        .form-select,
        .form-select option {
            color: var(--text-primary) !important;
            -webkit-text-fill-color: var(--text-primary) !important;
            background-clip: initial !important;
            -webkit-background-clip: initial !important;
            text-shadow: none !important;
            background-color: var(--surface) !important;
        }

        select.form-control:focus,
        .form-select:focus {
            color: var(--text-primary) !important;
            -webkit-text-fill-color: var(--text-primary) !important;
        }

        /* Specifically fix Select2 component transparent text issue */
        .select2-container .select2-selection--single {
            background-color: var(--surface) !important;
            border: 2px solid var(--border) !important;
            border-radius: 0.75rem !important;
            height: auto !important;
            padding: 0.875rem 1rem !important;
        }

        .select2-container .select2-selection--single .select2-selection__rendered {
            color: var(--text-primary) !important;
            -webkit-text-fill-color: var(--text-primary) !important;
            background-clip: initial !important;
            -webkit-background-clip: initial !important;
            text-shadow: none !important;
            padding: 0 !important;
            line-height: normal !important;
        }

        .select2-container .select2-selection--single .select2-selection__placeholder {
            color: var(--text-secondary) !important;
            -webkit-text-fill-color: var(--text-secondary) !important;
        }

        .select2-dropdown {
            background-color: var(--surface) !important;
            border: 2px solid var(--border) !important;
            border-radius: 0.75rem !important;
        }

        .select2-results__option {
            background-color: var(--surface) !important;
            color: var(--text-primary) !important;
            -webkit-text-fill-color: var(--text-primary) !important;
            background-clip: initial !important;
            -webkit-background-clip: initial !important;
            text-shadow: none !important;
            padding: 0.75rem 1rem !important;
        }

        .select2-results__option--highlighted {
            background-color: var(--primary) !important;
            color: white !important;
            -webkit-text-fill-color: white !important;
        }

        .select2-results__option--selected {
            background-color: var(--primary-light) !important;
            color: var(--text-primary) !important;
            -webkit-text-fill-color: var(--text-primary) !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 100% !important;
            right: 1rem !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow b {
            border-color: var(--text-primary) transparent transparent transparent !important;
        }

        .select2-container--default.select2-container--open .select2-selection--single .select2-selection__arrow b {
            border-color: transparent transparent var(--text-primary) transparent !important;
        }

        /* Buttons */
        .form-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 2px solid var(--border);
        }

        .btn {
            padding: 0.875rem 2rem;
            border-radius: 0.75rem;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            border: none;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.3);
        }

        .btn-secondary {
            background: var(--surface);
            color: var(--text-primary);
        border: 2px solid var(--border);
        }

        .btn-secondary:hover {
            background: var(--background);
            transform: translateY(-2px);
        }

        /* Date and Time Pickers */
        .datepicker-input, .timepicker-input {
            background: var(--text-primary);
            border: 2px solid var(--border);
            border-radius: 0.75rem;
            padding: 0.875rem 1rem;
            width: 100%;
        }

        .datepicker-dropdown, .ui-timepicker-container {
            border-radius: 0.75rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            border: none;
            overflow: hidden;
        }

        /* Summernote Editor */
        .note-editor.note-frame {
            border: 2px solid var(--border);
            border-radius: 0.75rem;
            overflow: hidden;
        }

        .note-editor.note-frame .note-toolbar {
            background: var(--surface);
            border-bottom: 2px solid var(--border);
            padding: 0.5rem;
        }

        .note-editor.note-frame .note-editing-area {
            /* background: var(--surface); */
        }

        /* Animations */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .tournament-hero {
                padding: 2rem 0;
                border-radius: 0 0 1rem 1rem;
            }

            .tournament-hero h4 {
                font-size: 1.5rem;
            }

            .progress-steps {
                flex-direction: column;
                align-items: flex-start;
                gap: 2rem;
            }

            .progress-steps::before {
                display: none;
            }

            .progress-step {
                width: 40px;
                height: 40px;
            }

            .selection-grid {
                grid-template-columns: 1fr;
            }

            .form-actions {
                flex-direction: column;
                gap: 1rem;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }
        }

        .datepicker-dropdown {
            min-width: 250px !important;
            max-width: 320px !important;
            width: auto !important;
            z-index: 9999 !important;
            background-color: #ffffff !important;
            border: 1px solid #ddd !important;
            border-radius: 8px !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15) !important;
            font-family: inherit !important;
        }
        
        /* Force override all possible text colors - Force override all transparent text styles */
        .datepicker-dropdown *,
        .datepicker-dropdown .datepicker-days *,
        .datepicker-dropdown .datepicker-months *,
        .datepicker-dropdown .datepicker-years *,
        .datepicker-dropdown .datepicker-header *,
        .datepicker-dropdown .datepicker-switch,
        .datepicker-dropdown .prev,
        .datepicker-dropdown .next,
        .datepicker-dropdown .dow,
        .datepicker-dropdown .day,
        .datepicker-dropdown .month,
        .datepicker-dropdown .year {
            color: #333333 !important;
            -webkit-text-fill-color: #333333 !important;
            background-clip: initial !important;
            -webkit-background-clip: initial !important;
            text-shadow: none !important;
        }
        .datepicker-dropdown .datepicker-days table {
            width: 100% !important;
        }
        .datepicker-dropdown .datepicker-days td,
        .datepicker-dropdown .datepicker-days th {
            width: 36px !important;
            height: 36px !important;
            text-align: center;
            vertical-align: middle;
            line-height: 36px !important;
            font-size: 14px !important;
            box-sizing: border-box !important;
            padding: 0 !important;
            color: #333333 !important;
            background-color: transparent !important;
        }
        
        /* Date picker header styles */
        .datepicker-dropdown .datepicker-header {
            background-color: #f8f9fa !important;
            color: #333333 !important;
            border-bottom: 1px solid #ddd !important;
        }
        
        .datepicker-dropdown .datepicker-header * {
            color: #333333 !important;
        }
        
        /* Month and year navigation buttons */
        .datepicker-dropdown .prev-btn,
        .datepicker-dropdown .next-btn {
            color: #333333 !important;
            background-color: transparent !important;
            border: none !important;
            cursor: pointer !important;
        }
        
        .datepicker-dropdown .prev-btn:hover,
        .datepicker-dropdown .next-btn:hover {
            background-color: #e9ecef !important;
            color: #000000 !important;
        }
        
        /* Month and year title */
        .datepicker-dropdown .view-switch {
            color: #333333 !important;
            background-color: transparent !important;
            border: none !important;
            font-weight: 600 !important;
        }
        
        .datepicker-dropdown .view-switch:hover {
            background-color: #e9ecef !important;
            color: #000000 !important;
        }
        
        /* Week day headers */
        .datepicker-dropdown .datepicker-days th {
            color: #666666 !important;
            font-weight: 600 !important;
            background-color: #f8f9fa !important;
        }
        
        /* Date cells */
        .datepicker-dropdown .datepicker-days td {
            color: #333333 !important;
            cursor: pointer !important;
        }
        
        .datepicker-dropdown .datepicker-days td:hover {
            background-color: #e9ecef !important;
            color: #000000 !important;
        }
        
        /* Today's date */
        .datepicker-dropdown .datepicker-days td.today {
            background-color: #007bff !important;
            color: #ffffff !important;
        }
        
        .datepicker-dropdown .datepicker-days td.today:hover {
            background-color: #0056b3 !important;
            color: #ffffff !important;
        }
        
        /* Selected date */
        .datepicker-dropdown .datepicker-days td.selected {
            background-color: #28a745 !important;
            color: #ffffff !important;
        }
        
        .datepicker-dropdown .datepicker-days td.selected:hover {
            background-color: #1e7e34 !important;
            color: #ffffff !important;
        }
        
        /* Other month dates */
        .datepicker-dropdown .datepicker-days td.old,
        .datepicker-dropdown .datepicker-days td.new {
            color: #999999 !important;
        }
        
        .datepicker-dropdown .datepicker-days td.old:hover,
        .datepicker-dropdown .datepicker-days td.new:hover {
            background-color: #f8f9fa !important;
            color: #666666 !important;
        }
        
        /* Disabled dates */
        .datepicker-dropdown .datepicker-days td.disabled {
            color: #cccccc !important;
            cursor: not-allowed !important;
        }
        
        .datepicker-dropdown .datepicker-days td.disabled:hover {
            background-color: transparent !important;
            color: #cccccc !important;
        }
    </style>
@endsection

@section('main_content')
<div class="container-fluid content-inner pb-0">
    <div class="tournament-hero">
        <div class="container">
            <h4>Create Your Tournament</h4>
            <p>Set up your tournament with our easy-to-use wizard. Follow the steps below to create an engaging competition.</p>
        </div>
    </div>

    <div class="container">
        <div class="tournament-progress">
            <div class="progress-steps">
                <div class="progress-step active" data-step="1">
                    <span>1</span>
                    <span class="progress-label">Organization</span>
                </div>
                <div class="progress-step" data-step="2">
                    <span>2</span>
                    <span class="progress-label">Game</span>
                </div>
                <div class="progress-step" data-step="3">
                    <span>3</span>
                    <span class="progress-label">Details</span>
                </div>
                <div class="progress-step" data-step="4">
                    <span>4</span>
                    <span class="progress-label">Advanced</span>
                </div>
            </div>
        </div>

        <form id="tournament-form" class="my-2 py-2">
            @csrf

            <!-- Step 1: Select Organization -->
            <div class="form-section current" id="step-1">
                <h3 class="form-section-title">Select Your Organization</h3>
                <div class="selection-grid">
                    @foreach ($organizations as $org)
                        <div class="selection-card" data-org-id="{{ $org->id }}">
                            <div class="position-relative">
                                @if (!empty($org->logo))
                                    <img src="{{ asset($org->logo) }}" alt="{{ $org->name }}">
                                @else
                                    <img src="{{ asset('assets/images/placeholder-200.jpg') }}" alt="Placeholder">
                                @endif
                                @if ($org->is_verified==1)
                                    <div class="position-absolute" style="top: 10px; right: 10px;">
                                        <span class="badge bg-success">Verified</span>
                                    </div>
                                @endif
                            </div>
                            <div class="selection-card-content">
                                <h4 class="selection-card-title">{{ $org->name }}</h4>
                                <div class="form-check">
                                    <input class="form-check-input org-radio" type="radio" name="org_id" value="{{ $org->id }}">
                                    <label class="form-check-label">{{ $org->name }}</label>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="form-actions">
                    @if (count($organizations)!=0)
                        <button type="button" class="btn btn-primary next-btn">Continue to Game Selection</button>
                    @else
                        <a href="{{ route('dashboard.createOrganization') }}" class="btn btn-primary">
                            <i class="fa fa-plus"></i> Create Organization
                        </a>
                    @endif
                </div>
            </div>

            <!-- Step 2: Select Game -->
            <div class="form-section" id="step-2">
                <h3 class="form-section-title">Choose Your Game</h3>
                <div class="selection-grid">
                    @foreach ($games as $game)
                        <div class="selection-card game-card" data-game-id="{{ $game->id }}">
                            <div class="position-relative">
                                @if (!empty($game->game_image))
                                    <img src="{{ asset($game->game_image) }}" alt="{{ $game->game_name }}">
                                @else
                                    <img src="{{ asset('assets/images/placeholder-200.jpg') }}" alt="Placeholder">
                                @endif
                            </div>
                            <div class="selection-card-content">
                                <h4 class="selection-card-title">{{ $game->game_name }}</h4>
                                <div class="form-check">
                                    <input class="form-check-input game-radio" type="radio" name="game_id" value="{{ $game->id }}">
                                    <label class="form-check-label">{{ $game->game_name }}</label>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-secondary prev-btn">Back to Organization</button>
                    <button type="button" class="btn btn-primary next-btn">Continue to Details</button>
                </div>
            </div>

            <!-- Step 3: Add Info -->
            <div class="form-section" id="step-3">
                <h3 class="form-section-title">Tournament Details</h3>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Tournament Name</label>
                            <input type="text" class="form-control" name="name" placeholder="Enter tournament name" required id="tournamentName">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Banner Image</label>
                            <div class="custom-file-upload">
                                <input type="file" class="form-control d-none" name="banner" required id="banner" accept="image/*">
                                <button type="button" class="btn btn-outline-primary w-100" id="bannerUploadBtn">
                                    <i class="fas fa-upload me-2"></i>Choose File
                                </button>
                                <small class="text-muted mt-1 d-block" id="bannerFileName">No file selected</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Start Date</label>
                            <input type="text" class="form-control" name="dateIni" id="startDate" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Start Time</label>
                            <input type="text" class="form-control starttime" name="start_time" required id="startTime">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">End Date</label>
                            <input type="text" class="form-control" name="dateFin" required id="endDate">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Region</label>
                            <select class="form-control" name="region_id" required id="regionSelect">
                                <option value="">Select Region</option>
                                @foreach ($regions as $region)
                                    <option value="{{ $region->id }}">{{ $region->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">About Tournament</label>
                    <textarea class="form-control summernote" name="description" rows="5" required id="aboutSection"></textarea>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="form-label">Contact Options</label>
                            <div id="contactOptionsContainer">
                                <div class="contact-option-row mb-3" data-index="0">
                                    <div class="row">
                                        <div class="col-md-5">
                                            <label for="contactOptions_0">Contact Option</label>
                                            <select id="contactOptions_0" required class="form-select" name="contact_options[0][type]">
                                                <option value="" disabled selected>Select a contact option</option>
                                                <option value="1">Facebook</option>
                                                <option value="2">Twitch</option>
                                                <option value="3">Instagram</option>
                                                <option value="4">Youtube</option>
                                                <option value="5">Discord</option>
                                                <option value="6">Twitter</option>
                                                <option value="7">Email</option>
                                                <option value="8">Curse Voice</option>
                                                <option value="9">Teamspeak</option>
                                                <option value="10">Custom</option>
                                            </select>
                                        </div>
                                        <div class="col-md-5">
                                            <label for="contactInfo_0">Enter Contact Info</label>
                                            <input type="text" id="contactInfo_0" placeholder="Enter contact info" required class="form-control" name="contact_options[0][value]">
                                        </div>
                                        <div class="col-md-2 d-flex align-items-end">
                                            <button type="button" class="btn btn-danger remove-contact-btn" style="display: none;">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button type="button" id="addContactBtn" class="btn btn-success btn-sm">
                                <i class="fas fa-plus"></i> Add Another Contact Option
                            </button>
                        </div>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="accordion accordion-flush border mx-4" id="rulesAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="rulesHeading">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#rulesCollapse" aria-expanded="false" aria-controls="rulesCollapse">
                                    Rules
                                </button>
                            </h2>
                            <div id="rulesCollapse" class="accordion-collapse collapse" aria-labelledby="rulesHeading" data-bs-parent="#rulesAccordion">
                                <div class="accordion-body">
                                    <div class="form-group">
                                        <label for="rules" class="form-label">Rules</label>
                                        <textarea class="form-control summernote" id="rules" name="rules" rows="5" placeholder="Enter rules..."></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="accordion accordion-flush border mx-4" id="scheduleAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="scheduleHeading">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#scheduleCollapse" aria-expanded="false" aria-controls="scheduleCollapse">
                                    Schedule
                                </button>
                            </h2>
                            <div id="scheduleCollapse" class="accordion-collapse collapse" aria-labelledby="scheduleHeading" data-bs-parent="#scheduleAccordion">
                                <div class="accordion-body">
                                    <div class="form-group">
                                        <label for="schedule" class="form-label">Schedule</label>
                                        <textarea class="form-control summernote" id="schedule" name="schedule" rows="5" placeholder="Enter schedule..."></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-secondary prev-btn">Back to Game Selection</button>
                    <button type="button" class="btn btn-primary next-btn">Continue to Advanced Settings</button>
                </div>
            </div>

            <!-- Step 4: Advance Info -->
            <div class="form-section" id="step-4">
                <h3 class="form-section-title">Advanced Settings</h3>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Tournament Format</label>
                            <select class="form-control" name="format">
                                <option value="1">1 vs 1</option>
                                <option value="2">Team vs Team</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Bracket Format</label>
                            <select class="form-control" name="bracket_format">
                                <option value="1">Single Elimination</option>
                                <option value="2">Double Elimination</option>
                             
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Participant Limit</label>
                            <input type="text" class="form-control" name="registration_participant_limit" placeholder="Enter participant limit or 'no limit'" maxlength="255">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Check-in Time</label>
                            <select class="form-control" name="check_in_time">
                                <option value="10">10 Minutes</option>
                                <option value="15">15 Minutes</option>
                                <option value="30">30 Minutes</option>
                                <option value="40">40 Minutes</option>
                                <option value="50">50 Minutes</option>
                                <option value="60">1 Hour</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="isReward" name="is_reward" value="1">
                        <label class="form-check-label" for="isReward">Enable Tournament Rewards</label>
                    </div>
                </div>

                <div id="prizeFields" style="display: none;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0">Tournament Prizes</h6>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="addPrizeBtn">
                            <i class="fas fa-plus"></i> Add Prize
                        </button>
                    </div>
                    <div id="prizeContainer">
                        <div class="prize-row row mb-3" data-prize-index="1">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Position</label>
                                    <input type="text" class="form-control" name="prizes[1][position]" value="1st Place" placeholder="e.g., 1st Place">
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="form-group">
                                    <label class="form-label">Prize</label>
                                    <input type="text" class="form-control" name="prizes[1][amount]" placeholder="Enter prize amount or description">
                                </div>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <div class="form-group">
                                    <button type="button" class="btn btn-sm btn-outline-danger remove-prize-btn" style="display: none;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="prize-row row mb-3" data-prize-index="2">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Position</label>
                                    <input type="text" class="form-control" name="prizes[2][position]" value="2nd Place" placeholder="e.g., 2nd Place">
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="form-group">
                                    <label class="form-label">Prize</label>
                                    <input type="text" class="form-control" name="prizes[2][amount]" placeholder="Enter prize amount or description">
                                </div>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <div class="form-group">
                                    <button type="button" class="btn btn-sm btn-outline-danger remove-prize-btn" style="display: none;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-secondary prev-btn">Back to Details</button>
                    <button type="submit" class="btn btn-primary">Create Tournament</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('extraJs')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/vanillajs-datepicker@1.3.4/dist/js/datepicker.min.js"></script>

<script>
$(document).ready(function() {
    // Initialize Summernote
    $('.summernote').summernote({
        height: 200,
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'underline', 'italic', 'clear']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link']],
            ['view', ['fullscreen', 'codeview', 'help']]
        ]
    });

    // Initialize Select2
    $('select').select2({
        width: '100%'
    });

    // Initialize Datepickers
    const startDateInput = document.getElementById('startDate');
    const endDateInput = document.getElementById('endDate');
    
    try {
        let startPicker = new Datepicker(startDateInput, {
            format: 'yyyy-mm-dd',
            autohide: true,
            minDate: new Date(),
            todayHighlight: true,
            clearBtn: true
        });
        
        let endPicker = new Datepicker(endDateInput, {
            format: 'yyyy-mm-dd',
            autohide: true,
            minDate: new Date(),
            todayHighlight: true,
            clearBtn: true
        });
        
        // Link the pickers so end date can't be before start date
        startDateInput.addEventListener('changeDate', function(e) {
            try {
                if (endDateInput.value && endDateInput.value < startDateInput.value) {
                    endDateInput.value = '';
                }
                if (startDateInput.value) {
                    endPicker.setOptions({ minDate: new Date(startDateInput.value) });
                }
            } catch (error) {
                console.error('Error in start date change handler:', error);
            }
        });
        
        endDateInput.addEventListener('changeDate', function(e) {
            try {
                if (startDateInput.value && endDateInput.value < startDateInput.value) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Validation Error',
                        text: 'End date cannot be before start date.'
                    });
                    endDateInput.value = '';
                }
            } catch (error) {
                console.error('Error in end date change handler:', error);
            }
        });
        
        // Additional event listeners for better compatibility
        startDateInput.addEventListener('change', function(e) {
            try {
                if (endDateInput.value && endDateInput.value < startDateInput.value) {
                    endDateInput.value = '';
                }
                if (startDateInput.value) {
                    endPicker.setOptions({ minDate: new Date(startDateInput.value) });
                }
            } catch (error) {
                console.error('Error in start date change handler:', error);
            }
        });
        
        endDateInput.addEventListener('change', function(e) {
            try {
                if (startDateInput.value && endDateInput.value < startDateInput.value) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Validation Error',
                        text: 'End date cannot be before start date.'
                    });
                    endDateInput.value = '';
                }
            } catch (error) {
                console.error('Error in end date change handler:', error);
            }
        });
        
    } catch (error) {
        console.error('Error initializing datepickers:', error);
        // Fallback to basic HTML5 date inputs if datepicker fails
        startDateInput.type = 'date';
        endDateInput.type = 'date';
        startDateInput.min = new Date().toISOString().split('T')[0];
        endDateInput.min = new Date().toISOString().split('T')[0];
    }
    // Add placeholder for clarity
    startDateInput.placeholder = 'YYYY-MM-DD';
    endDateInput.placeholder = 'YYYY-MM-DD';

    // Initialize Timepicker
    $('.starttime').timepicker({
        timeFormat: 'HH:mm',
        interval: 15,
        minTime: '00:00',
        maxTime: '23:59',
        defaultTime: '09:00',
        startTime: '00:00',
        dynamic: false,
        dropdown: true,
        scrollbar: true
    });

    // Card Selection
    $('.selection-card').on('click', function() {
        const type = $(this).hasClass('selection-card') ? 'org' : 'game';
        const id = $(this).data(`${type}-id`);
        
        $(`.selection-card[data-${type}-id]`).removeClass('selected');
        $(this).addClass('selected');
        $(`input[name="${type}_id"][value="${id}"]`).prop('checked', true);
    });

    // Custom File Upload Handler
    $('#bannerUploadBtn').on('click', function() {
        $('#banner').click();
    });

    $('#banner').on('change', function() {
        const file = this.files[0];
        if (file) {
            $('#bannerFileName').text(file.name);
            $('#bannerUploadBtn').html('<i class="fas fa-check me-2"></i>File Selected');
            $('#bannerUploadBtn').removeClass('btn-outline-primary').addClass('btn-success');
        } else {
            $('#bannerFileName').text('No file selected');
            $('#bannerUploadBtn').html('<i class="fas fa-upload me-2"></i>Choose File');
            $('#bannerUploadBtn').removeClass('btn-success').addClass('btn-outline-primary');
        }
    });
    $('.org-radio, .game-radio').on('change', function() {
        const val = $(this).val();
        const type = $(this).hasClass('org-radio') ? 'org' : 'game';
        
        if (type === 'org') {
            $('selection-card').removeClass('card-selected');
            $(`selection-card[data-org-id="${val}"]`).addClass('card-selected');
        } else {
            $('.game-card').removeClass('card-selected');
            $(`.game-card[data-game-id="${val}"]`).addClass('card-selected');
        }
    });
    $('.game-card').on('click', function() {
        $('.game-card').removeClass('card-selected');
        $(this).addClass('card-selected');
        const gameId = $(this).data('game-id');
        $('input[name="game_id"][value="' + gameId + '"]').prop('checked', true);
    });

    // Form Navigation
    let currentStep = 1;
    const totalSteps = 4;

    function updateProgress() {
        $('.progress-step').removeClass('active completed');
        $('.progress-step').each(function(index) {
            if (index + 1 < currentStep) {
                $(this).addClass('completed');
            } else if (index + 1 === currentStep) {
                $(this).addClass('active');
            }
        });
    }

    function showStep(step) {
        $('.form-section').removeClass('current');
        $(`#step-${step}`).addClass('current');
        currentStep = step;
        updateProgress();
    }
    $('.game-card').on('click', function() {
        $('.game-card').removeClass('card-selected');
        $(this).addClass('card-selected');
        const gameId = $(this).data('game-id');
        $('input[name="game_id"][value="' + gameId + '"]').prop('checked', true);
        console.log(gameId);
    });

    $('.next-btn:not(.datepicker-dropdown .next-btn)').on('click', function() {
        let valid = validateStep(currentStep);
        if (currentStep < totalSteps && valid) {
            showStep(currentStep + 1);
        }
    });

    $('.prev-btn').on('click', function() {
        if (currentStep > 1) {
            showStep(currentStep - 1);
        }
    });
    function validateStep(step) {
        if (step === 1) {
            if (!$('input[name="org_id"]:checked').val()) {
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    text: 'Please select an organization',
                });
                return false;
            }
            return true;
        } else if (step === 2) {
            if (!$('input[name="game_id"]:checked').val()) {
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    text: 'Please select a game',
                });
                return false;
            }
            return true;
        } else if (step === 3) {
            const requiredFields = [
                { id: 'tournamentName', message: 'Tournament name is required' },
                { id: 'startDate', message: 'Start date is required' },
                { id: 'startTime', message: 'Start time is required' },
                { id: 'endDate', message: 'End date is required' },
                { id: 'banner', message: 'Banner is required' },
                { id: 'aboutSection', message: 'About section is required' },
                { id: 'regionSelect', message: 'Region is required' },
                { id: 'contactOptions', message: 'Contact option is required' },
                { id: 'contactInfo', message: 'Contact info is required' }
            ];
            
            for (const field of requiredFields) {
                const element = $('#' + field.id);
                let value = '';
                
                // Special handling for Summernote editor
                if (field.id === 'aboutSection') {
                    value = $('#aboutSection').summernote('code');
                    // Remove HTML tags and check if there's actual content
                    const textContent = value.replace(/<[^>]*>/g, '').trim();
                    if (textContent === '' || textContent === '<br>' || textContent === '&nbsp;') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Error',
                            text: field.message,
                        });
                        $('#aboutSection').summernote('focus');
                        return false;
                    }
                } else if (element.length && (element.val() === null || element.val() === '')) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Validation Error',
                        text: field.message,
                    });
                    element.focus();
                    return false;
                }
            }
            
            if ($('#isSelectedRegion').is(':checked') && $('#multipleregions').val().length === 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    text: 'Please select at least one region',
                });
                $('#multipleregions').focus();
                return false;
            }
            
            return true;
        }
        
        return true;
    }

    // Reward Toggle
    $('#isReward').on('change', function() {
        if ($(this).is(':checked')) {
            $('#prizeFields').slideDown();
        } else {
            $('#prizeFields').slideUp();
        }
    });

    // Form Submission
    $('#tournament-form').on('submit', function(e) {
        if ($('#isReward').is(':checked')) {
            // Validate all prize fields
            let hasEmptyPrize = false;
            $('.prize-row').each(function() {
                const prizeAmount = $(this).find('input[name*="[amount]"]').val();
                if (prizeAmount === '' || prizeAmount === null) {
                    hasEmptyPrize = true;
                    return false; // Break the loop
                }
            });
            
            if (hasEmptyPrize) {
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    text: 'All prize amounts must be filled when rewards are enabled.',
                });
                e.preventDefault();
                return false;
            }
        }
        e.preventDefault();
        var formData = new FormData(this);
        // Add your form submission logic here
        // This is where you would typically make an AJAX call to submit the form
        $.ajax({
            url: "{{ route('webapi.createtournament') }}",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                if (response.status == 200) {
                    Swal.fire({
                        icon: "success",
                        title: "Success",
                        text: response.message,
                        confirmButtonText: '<i class="fas fa-check-circle"></i> OK'
                    }).then(function() {
                        window.location.href = "{{ route('tournaments.index') }}";
                    });
                } else {
                    Swal.fire({
                        icon: "error",
                        title: "Error",
                        text: response.message,
                        confirmButtonText: '<i class="fas fa-check-circle"></i> OK'
                    });
                    createBtn.html(originalBtnText).prop('disabled', false);
                }
            },
            error: function(xhr) {
                let errorMsg = 'An error occurred. Please try again.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                
                Swal.fire({
                    icon: "error",
                    title: "Server Error",
                    text: errorMsg,
                    confirmButtonText: '<i class="fas fa-check-circle"></i> OK'
                });
                createBtn.html(originalBtnText).prop('disabled', false);
            }
        });
    });

    // Initialize first step
    showStep(1);

    // Multiple contact options functionality
    let contactIndex = 1;

    // Prize management functionality
    let prizeIndex = 2; // Start from 3 since we already have 1st and 2nd place

    // Add new prize
    $('#addPrizeBtn').click(function() {
        prizeIndex++;
        const newPrizeRow = `
            <div class="prize-row row mb-3" data-prize-index="${prizeIndex}">
                <div class="col-md-3">
                    <div class="form-group">
                        <label class="form-label">Position</label>
                        <input type="text" class="form-control" name="prizes[${prizeIndex}][position]" value="${getOrdinalNumber(prizeIndex)} Place" placeholder="e.g., ${getOrdinalNumber(prizeIndex)} Place">
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="form-group">
                        <label class="form-label">Prize</label>
                        <input type="text" class="form-control" name="prizes[${prizeIndex}][amount]" placeholder="Enter prize amount or description">
                    </div>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <div class="form-group">
                        <button type="button" class="btn btn-sm btn-outline-danger remove-prize-btn">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
        
        $('#prizeContainer').append(newPrizeRow);
        updatePrizeRemoveButtons();
    });

    // Remove prize
    $(document).on('click', '.remove-prize-btn', function() {
        $(this).closest('.prize-row').remove();
        updatePrizeRemoveButtons();
    });

    // Update remove buttons visibility for prizes
    function updatePrizeRemoveButtons() {
        const prizeRows = $('.prize-row');
        if (prizeRows.length > 2) {
            $('.remove-prize-btn').show();
        } else {
            $('.remove-prize-btn').hide();
        }
    }

    // Helper function to get ordinal numbers
    function getOrdinalNumber(num) {
        const ordinals = {
            1: '1st', 2: '2nd', 3: '3rd', 4: '4th', 5: '5th',
            6: '6th', 7: '7th', 8: '8th', 9: '9th', 10: '10th',
            11: '11th', 12: '12th', 13: '13th', 14: '14th', 15: '15th',
            16: '16th', 17: '17th', 18: '18th', 19: '19th', 20: '20th'
        };
        return ordinals[num] || `${num}th`;
    }

    // Initialize prize remove buttons
    updatePrizeRemoveButtons();

    // Add new contact option
    $('#addContactBtn').click(function() {
        const newContactRow = `
            <div class="contact-option-row mb-3" data-index="${contactIndex}">
                <div class="row">
                    <div class="col-md-5">
                        <label for="contactOptions_${contactIndex}">Contact Option</label>
                        <select id="contactOptions_${contactIndex}" required class="form-select" name="contact_options[${contactIndex}][type]">
                            <option value="" disabled selected>Select a contact option</option>
                            <option value="1">Facebook</option>
                            <option value="2">Twitch</option>
                            <option value="3">Instagram</option>
                            <option value="4">Youtube</option>
                            <option value="5">Discord</option>
                            <option value="6">Twitter</option>
                            <option value="7">Email</option>
                            <option value="8">Curse Voice</option>
                            <option value="9">Teamspeak</option>
                            <option value="10">Custom</option>
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label for="contactInfo_${contactIndex}">Enter Contact Info</label>
                        <input type="text" id="contactInfo_${contactIndex}" placeholder="Enter contact info" required class="form-control" name="contact_options[${contactIndex}][value]">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="button" class="btn btn-danger remove-contact-btn">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
        
        $('#contactOptionsContainer').append(newContactRow);
        contactIndex++;
        updateRemoveButtons();
    });

    // Remove contact option
    $(document).on('click', '.remove-contact-btn', function() {
        $(this).closest('.contact-option-row').remove();
        updateRemoveButtons();
    });

    // Update remove buttons visibility
    function updateRemoveButtons() {
        const contactRows = $('.contact-option-row');
        if (contactRows.length > 1) {
            $('.remove-contact-btn').show();
        } else {
            $('.remove-contact-btn').hide();
        }
    }
});
</script>
@endsection

