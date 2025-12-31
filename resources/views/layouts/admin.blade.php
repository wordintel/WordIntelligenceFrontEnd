<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Word Intelligence</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 250px;
            --header-height: 60px;
            --primary-color: black;
            --secondary-color: black;
            --danger-color: #ef4444;
            --warning-color: #f59e0b;
            --dark-bg: #1f2937;
            --dark-card: #374151;
            --dark-border: #4b5563;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
            color: #334155;
            overflow-x: hidden;
        }

        .dark-mode body {
            background: #0f172a;
            color: #e2e8f0;
        }

        /* Admin Layout */
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .admin-sidebar {
            width: var(--sidebar-width);
            background: white;
            border-right: 1px solid #e2e8f0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            transition: transform 0.3s;
            z-index: 1000;
        }

        .dark-mode .admin-sidebar {
            background: var(--dark-bg);
            border-right-color: var(--dark-border);
        }

        .admin-sidebar.collapsed {
            transform: translateX(-100%);
        }

        .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid #e2e8f0;
            text-align: center;
        }

        .dark-mode .sidebar-header {
            border-bottom-color: var(--dark-border);
        }

        .sidebar-logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            text-decoration: none;
            display: block;
        }

        .sidebar-nav {
            padding: 20px 0;
        }

        .nav-item {
            display: block;
            padding: 12px 20px;
            color: #64748b;
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }

        .nav-item:hover,
        .nav-item.active {
            background: #f1f5f9;
            color: var(--primary-color);
            border-left-color: var(--primary-color);
        }

        .dark-mode .nav-item:hover,
        .dark-mode .nav-item.active {
            background: var(--dark-card);
            color: #60a5fa;
        }

        .nav-item i {
            width: 20px;
            margin-right: 10px;
            text-align: center;
        }

        .nav-divider {
            height: 1px;
            background: #e2e8f0;
            margin: 20px;
        }

        .dark-mode .nav-divider {
            background: var(--dark-border);
        }

        /* Main Content */
        .admin-main {
            flex: 1;
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin-left 0.3s;
        }

        .admin-main.expanded {
            margin-left: 0;
        }

        /* Header */
        .admin-header {
            height: var(--header-height);
            background: white;
            border-bottom: 1px solid #e2e8f0;
            padding: 0 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .dark-mode .admin-header {
            background: var(--dark-bg);
            border-bottom-color: var(--dark-border);
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .sidebar-toggle {
            background: none;
            border: none;
            font-size: 1.25rem;
            color: #64748b;
            cursor: pointer;
            padding: 5px;
            border-radius: 5px;
            transition: background 0.3s;
        }

        .sidebar-toggle:hover {
            background: #f1f5f9;
        }

        .dark-mode .sidebar-toggle:hover {
            background: var(--dark-card);
        }

        .header-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #334155;
        }

        .dark-mode .header-title {
            color: #e2e8f0;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            padding: 5px 10px;
            border-radius: 8px;
            transition: background 0.3s;
        }

        .user-menu:hover {
            background: #f1f5f9;
        }

        .dark-mode .user-menu:hover {
            background: var(--dark-card);
        }

        .user-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: var(--primary-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        .user-info {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 500;
            font-size: 0.875rem;
        }

        .user-role {
            font-size: 0.75rem;
            color: #94a3b8;
        }

        /* Content */
        .admin-content {
            padding: 20px;
        }

        /* Cards */
        .admin-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            border: 1px solid #e2e8f0;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .dark-mode .admin-card {
            background: var(--dark-card);
            border-color: var(--dark-border);
        }

        .card-header {
            padding: 20px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .dark-mode .card-header {
            border-bottom-color: var(--dark-border);
        }

        .card-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: #334155;
            margin: 0;
        }

        .dark-mode .card-title {
            color: #e2e8f0;
        }

        .card-body {
            padding: 20px;
        }

        /* Tables */
        .admin-table {
            width: 100%;
            border-collapse: collapse;
        }

        .admin-table th {
            text-align: left;
            padding: 12px 15px;
            background: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
            font-weight: 600;
            color: #475569;
        }

        .dark-mode .admin-table th {
            background: #1e293b;
            border-bottom-color: var(--dark-border);
            color: #cbd5e1;
        }

        .admin-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #e2e8f0;
        }

        .dark-mode .admin-table td {
            border-bottom-color: var(--dark-border);
        }

        .admin-table tr:hover {
            background: #f8fafc;
        }

        .dark-mode .admin-table tr:hover {
            background: #1e293b;
        }

        /* Buttons */
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.875rem;
        }

        .btn-sm {
            padding: 5px 10px;
            font-size: 0.75rem;
        }

        .btn-primary {
            background: var(--primary-color);
            color: white;
        }

        .btn-primary:hover {
            background: #4338ca;
        }

        .btn-success {
            background: var(--secondary-color);
            color: white;
        }

        .btn-success:hover {
            background: #0da271;
        }

        .btn-danger {
            background: var(--danger-color);
            color: white;
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        .btn-warning {
            background: var(--warning-color);
            color: white;
        }

        .btn-warning:hover {
            background: #d97706;
        }

        .btn-outline {
            background: transparent;
            border: 1px solid #cbd5e1;
            color: #64748b;
        }

        .btn-outline:hover {
            background: #f1f5f9;
        }

        .dark-mode .btn-outline {
            border-color: #4b5563;
            color: #94a3b8;
        }

        .dark-mode .btn-outline:hover {
            background: var(--dark-card);
        }

        /* Forms */
        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #334155;
        }

        .dark-mode .form-label {
            color: #e2e8f0;
        }

        .form-control {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 0.875rem;
            transition: border 0.3s;
            background: white;
            color: #334155;
        }

        .dark-mode .form-control {
            background: #1e293b;
            border-color: #4b5563;
            color: #e2e8f0;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .form-control.is-invalid {
            border-color: var(--danger-color);
        }

        .invalid-feedback {
            color: var(--danger-color);
            font-size: 0.75rem;
            margin-top: 5px;
        }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .badge-success {
            background: #d1fae5;
            color: #065f46;
        }

        .dark-mode .badge-success {
            background: #064e3b;
            color: #a7f3d0;
        }

        .badge-warning {
            background: #fef3c7;
            color: #92400e;
        }

        .dark-mode .badge-warning {
            background: #78350f;
            color: #fcd34d;
        }

        .badge-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .dark-mode .badge-danger {
            background: #7f1d1d;
            color: #fca5a5;
        }

        .badge-info {
            background: #dbeafe;
            color: #1e40af;
        }

        .dark-mode .badge-info {
            background: #1e3a8a;
            color: #93c5fd;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }

            .admin-sidebar.show {
                transform: translateX(0);
            }

            .admin-main {
                margin-left: 0;
            }

            .admin-header {
                padding: 0 10px;
            }

            .admin-content {
                padding: 15px;
            }
        }
    </style>
    @livewireStyles
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="admin-sidebar" id="adminSidebar">
            <div class="sidebar-header">
                <a href="{{ route('blog.index') }}" class="sidebar-logo" target="_blank">
                  <img src="{{ asset('images/Wi.png') }}" width="90" alt="">
                </a>
                <small class="text-muted d-block mt-1">Admin Panel</small>
            </div>

            <nav class="sidebar-nav">
                <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt"></i>Dashboard
                </a>

                <div class="nav-divider"></div>

                <a href="{{ route('admin.posts') }}" class="nav-item {{ request()->routeIs('admin.posts*') ? 'active' : '' }}">
                    <i class="fas fa-newspaper"></i>Posts
                </a>

                <a href="{{ route('admin.categories') }}" class="nav-item {{ request()->routeIs('admin.categories*') ? 'active' : '' }}">
                    <i class="fas fa-tags"></i>Categories
                </a>

                <a href="{{ route('admin.comments') }}" class="nav-item {{ request()->routeIs('admin.comments*') ? 'active' : '' }}">
                    <i class="fas fa-comments"></i>Comments
                </a>

                <a href="{{ route('admin.users') }}" class="nav-item {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i>Users
                </a>

                <div class="nav-divider"></div>

                <a href="{{ route('blog.index') }}" class="nav-item" target="_blank">
                    <i class="fas fa-external-link-alt"></i>View Site
                </a>

                <a href="{{ route('logout') }}" class="nav-item">
                    <i class="fas fa-sign-out-alt"></i>Logout
                </a>


            </nav>
        </aside>

        <!-- Main Content -->
        <main class="admin-main" id="adminMain">
            <!-- Header -->
            <header class="admin-header">
                <div class="header-left">
                    <button class="sidebar-toggle" id="sidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1 class="header-title">@yield('page-title', 'Dashboard')</h1>
                </div>

                <div class="header-right">
                    <button class="btn btn-outline" onclick="toggleDarkMode()">
                        <i class="fas fa-moon"></i>
                    </button>

                    <div class="user-menu">
                        <div class="user-avatar">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div class="user-info">
                            <span class="user-name">{{ auth()->user()->name }}</span>
                            <span class="user-role">Administrator</span>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <div class="admin-content">
                @if(session('success'))
                    <div class="alert alert-success mb-4">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger mb-4">
                        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger mb-4">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <script>
        // Sidebar Toggle
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            const sidebar = document.getElementById('adminSidebar');
            const main = document.getElementById('adminMain');

            sidebar.classList.toggle('collapsed');
            main.classList.toggle('expanded');
        });

        // Dark Mode Toggle
        function toggleDarkMode() {
            document.body.classList.toggle('dark-mode');
            localStorage.setItem('admin-dark-mode', document.body.classList.contains('dark-mode'));
        }

        // Load saved theme
        document.addEventListener('DOMContentLoaded', function() {
            if (localStorage.getItem('admin-dark-mode') === 'true') {
                document.body.classList.add('dark-mode');
            }
        });

        // Mobile sidebar close on click outside
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('adminSidebar');
            const toggle = document.getElementById('sidebarToggle');

            if (window.innerWidth <= 768 &&
                !sidebar.contains(event.target) &&
                !toggle.contains(event.target) &&
                sidebar.classList.contains('show')) {
                sidebar.classList.remove('show');
            }
        });
    </script>
    @livewireScripts
    @stack('scripts')
</body>
</html>
