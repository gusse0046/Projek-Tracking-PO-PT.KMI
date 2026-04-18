<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PO Tracking System')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        :root {
            --primary-green: #1F6F43;
            --secondary-green: #22C55E;
            --light-green: #95d5b2;
            --very-light-green: #F3F4F6;
            --dark-green: #1F2937;
            --accent-green: #40916c;
        }
        
        body {
            background: #F4F6F8;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }
        
        /* Navbar Styling */
        .navbar {
            background: #1F6F43 !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            padding: 1rem 0;
        }
        
        .navbar-brand {
            font-weight: 700;
            color: white !important;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .navbar-logo-circle {
            width: 40px;
            height: 40px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 6px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .navbar-logo-circle img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .navbar-brand i {
            font-size: 1.5rem;
        }

        .navbar-brand:hover {
            opacity: 0.95;
        }
        
        .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            border-radius: 6px;
            transition: all 0.2s ease;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white !important;
        }

        .dropdown-menu {
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            border-radius: 8px;
            padding: 0.5rem;
            background: #FFFFFF;
        }

        .dropdown-item {
            border-radius: 6px;
            padding: 0.5rem 1rem;
            transition: all 0.2s ease;
            color: #1F2937;
        }

        .dropdown-item:hover {
            background: #F3F4F6;
            color: #1F2937;
        }

        .dropdown-item.text-danger:hover {
            background: #FEF2F2;
            color: #DC2626 !important;
        }

        .badge.bg-danger {
            background: #EF4444 !important;
            font-size: 0.65rem;
            padding: 0.25rem 0.5rem;
        }
        
        /* Status Badge Styling */
        .status-badge {
            padding: 0.4rem 0.85rem;
            font-size: 0.75rem;
            font-weight: 600;
            border-radius: 20px;
            display: inline-block;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-IN_PRODUCTION {
            background: #F59E0B;
            color: white;
        }

        .status-IN_WAREHOUSE {
            background: #3B82F6;
            color: white;
        }

        .status-SHIPPED {
            background: #22C55E;
            color: white;
        }
        
        /* Card Styling */
        .card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
            background: #FFFFFF;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1), 0 1px 2px rgba(0, 0, 0, 0.06);
        }

        .card-header {
            background: #1F6F43;
            border-bottom: none;
            padding: 1rem 1.5rem;
            font-weight: 600;
            color: white;
        }

        .card-body {
            padding: 1.5rem;
        }
        
        .stat-card {
            border-left: 4px solid #1F6F43;
            transition: box-shadow 0.2s ease;
            background: white;
        }

        .stat-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1) !important;
        }

        .stat-card h6 {
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6B7280;
        }

        .stat-card h3 {
            font-size: 2rem;
            font-weight: 700;
            color: #1F2937;
        }
        
        /* Table Styling */
        .table {
            border-collapse: separate;
            border-spacing: 0;
        }

        .table thead th {
            background: #F9FAFB;
            color: #374151;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            border-bottom: 1px solid #E5E7EB;
            padding: 0.875rem 1rem;
        }

        .table tbody tr {
            transition: all 0.2s ease;
            background: white;
        }

        .table-hover tbody tr:hover {
            background: #F9FAFB !important;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #F3F4F6;
            color: #1F2937;
        }

        /* Button Styling */
        .btn-primary {
            background: #1F6F43;
            border: none;
            color: white;
            font-weight: 600;
            padding: 0.625rem 1.25rem;
            border-radius: 8px;
            transition: all 0.2s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1), 0 1px 2px rgba(0, 0, 0, 0.06);
        }

        .btn-primary:hover {
            background: #175A35;
        }

        .btn-outline-primary {
            border: 1px solid #1F6F43;
            color: #1F6F43;
            font-weight: 600;
            padding: 0.5rem 1.2rem;
            border-radius: 8px;
            transition: all 0.2s ease;
            background: white;
        }

        .btn-outline-primary:hover {
            background: #1F6F43;
            border-color: #1F6F43;
            color: white;
        }

        .btn-outline-secondary {
            border: 1px solid #E5E7EB;
            color: #6B7280;
            font-weight: 600;
            padding: 0.6rem 1.5rem;
            border-radius: 8px;
            transition: all 0.2s ease;
            background: #FFFFFF;
        }

        .btn-outline-secondary:hover {
            background: #F9FAFB;
            border-color: #D1D5DB;
            color: #374151;
        }

        .btn-sm {
            padding: 0.4rem 1rem;
            font-size: 0.85rem;
        }

        /* Form Controls */
        .form-label {
            color: #374151;
            font-weight: 600;
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
        }

        .form-control, .form-select {
            border: 1px solid #E5E7EB;
            border-radius: 8px;
            padding: 0.625rem 0.875rem;
            transition: all 0.2s ease;
            color: #1F2937;
            background: #FFFFFF;
        }

        .form-control:focus, .form-select:focus {
            border-color: #1F6F43;
            box-shadow: 0 0 0 3px rgba(31, 111, 67, 0.1);
        }

        .input-group-text {
            background: #F3F4F6;
            border: 1px solid #E5E7EB;
            border-right: none;
            color: #6B7280;
            border-radius: 8px 0 0 8px;
        }

        .input-group .form-control {
            border-left: none;
            border-radius: 0 8px 8px 0;
        }

        .input-group-text:has(+ .form-control:focus) {
            border-color: #1F6F43;
        }

        /* Alert Styling */
        .alert {
            border: none;
            border-radius: 8px;
            padding: 1rem 1.25rem;
            border-left: 4px solid;
        }

        .alert-info {
            background: #EFF6FF;
            color: #1F2937;
            border-left-color: #3B82F6;
        }

        /* Text Colors */
        .text-primary {
            color: #1F6F43 !important;
        }

        .text-warning {
            color: #F59E0B !important;
        }

        .text-purple {
            color: #9b59b6 !important;
        }

        .text-success {
            color: #22C55E !important;
        }

        /* Main Content */
        main {
            padding-top: 2rem;
            padding-bottom: 2rem;
        }

        /* Page Header */
        h2 {
            color: #1F2937;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        h2 i {
            color: #1F6F43;
        }

        /* Pagination */
        .pagination {
            gap: 0.25rem;
        }

        .page-link {
            color: #1F6F43;
            border: 1px solid #E5E7EB;
            border-radius: 8px;
            padding: 0.5rem 0.85rem;
            font-weight: 600;
            margin: 0 0.15rem;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 40px;
            height: 40px;
            position: relative;
            background: #FFFFFF;
        }

        .page-link:hover {
            background: #F9FAFB;
            border-color: #1F6F43;
            color: #1F6F43;
        }

        .page-item.active .page-link {
            background: #1F6F43;
            border-color: #1F6F43;
            color: white;
        }

        /* Sembunyikan SVG arrow dan ganti dengan text */
        .page-link svg {
            display: none !important;
        }

        /* Previous arrow */
        .page-item:first-child .page-link::after {
            content: "‹";
            font-size: 20px;
            font-weight: bold;
            line-height: 1;
        }

        /* Next arrow */
        .page-item:last-child .page-link::after {
            content: "›";
            font-size: 20px;
            font-weight: bold;
            line-height: 1;
        }

        .page-item.disabled .page-link {
            opacity: 0.5;
            cursor: not-allowed;
            pointer-events: none;
        }

        /* Shadow Utilities */
        .shadow-sm {
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1), 0 1px 2px rgba(0, 0, 0, 0.06) !important;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 1.1rem;
            }

            .stat-card h3 {
                font-size: 1.5rem;
            }

            main {
                padding-top: 1.5rem;
            }
        }
    </style>
    
    @stack('styles')
</head>
<body>
    @auth('buyer')
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <div class="navbar-logo-circle">
                    <img src="{{ asset('kmi-logo.png') }}" alt="Company Logo">
                </div>
                <span>PO Tracking System</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" style="background: #FFFFFF; border: 1px solid rgba(255,255,255,0.2);">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" 
                           data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i> 
                            {{ Auth::guard('buyer')->user()->buyer_name }}
                            @if(Auth::guard('buyer')->user()->isAdmin())
                                <span class="badge bg-danger ms-1">ADMIN</span>
                            @endif
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li>
                                <span class="dropdown-item-text">
                                    <small class="text-muted">{{ Auth::guard('buyer')->user()->buyer_code }}</small>
                                </span>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    @endauth

    <main class="py-4">
        @yield('content')
    </main>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>