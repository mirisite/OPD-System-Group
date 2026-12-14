
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Logs - LLCC Admin Panel</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background: #f8fafc;
            color: #333;
            line-height: 1.6;
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 280px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
            transition: transform 0.3s ease;
        }

        .sidebar-header {
            padding: 30px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo-icon {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .logo-text {
            font-size: 20px;
            font-weight: 700;
        }

        .sidebar-nav {
            padding: 20px 0;
        }

        .nav-section {
            margin-bottom: 10px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 20px;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
            cursor: pointer;
            border-left: 3px solid transparent;
        }

        .nav-item:hover,
        .nav-item.active {
            background: rgba(255, 255, 255, 0.1);
            border-left-color: #fff;
        }

        .nav-item i:first-child {
            margin-right: 15px;
            width: 20px;
            text-align: center;
        }

        .sidebar-footer {
            padding: 20px;
            text-align: center;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: auto;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 280px;
            transition: margin-left 0.3s ease;
        }

        .top-header {
            background: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            color: #333;
        }

        .header-left h1 {
            font-size: 24px;
            font-weight: 600;
            color: #333;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }

        .logout-btn {
            background: #dc3545;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: #c82333;
            transform: translateY(-1px);
            color: white;
        }

        /* Dashboard Content */
        .dashboard-content {
            padding: 30px;
        }

        .page-header {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .page-title {
            font-size: 28px;
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
        }

        .page-subtitle {
            color: #666;
            font-size: 16px;
        }

        .filter-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .logs-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .logs-table {
            margin: 0;
        }

        .logs-table th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 15px;
            font-weight: 600;
        }

        .logs-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }

        .logs-table tbody tr:hover {
            background-color: #f8f9fa;
        }

        .action-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .action-date_filter {
            background-color: #e3f2fd;
            color: #1976d2;
        }

        .action-doctor_search {
            background-color: #f3e5f5;
            color: #7b1fa2;
        }

        .action-login {
            background-color: #e8f5e8;
            color: #388e3c;
        }

        .action-logout {
            background-color: #ffebee;
            color: #d32f2f;
        }

        .pagination-wrapper {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
        }

        .stats-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .stat-item {
            text-align: center;
            padding: 15px;
        }

        .stat-number {
            font-size: 24px;
            font-weight: bold;
            color: #667eea;
        }

        .stat-label {
            color: #666;
            font-size: 14px;
            margin-top: 5px;
        }

        .btn-filter {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .btn-filter:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        }

        .btn-clear {
            background: #95a5a6;
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .btn-clear:hover {
            background: #7f8c8d;
            transform: translateY(-2px);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.sidebar-open {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .menu-toggle {
                display: block;
            }

            .top-header {
                flex-wrap: wrap;
                gap: 15px;
            }
        }
    </style>
</head>

<body>

<div class="dashboard-container">

    <!-- Sidebar -->
    @include('admin.sidebar-admin')

    <!-- Main Content -->
    <div class="main-content">

        <!-- Top Header -->
        <header class="top-header">

            <div class="header-left">
                <button class="menu-toggle" id="menuToggle">
                    <i class="fas fa-bars"></i>
                </button>

                <h1>Admin Activity Logs</h1>
            </div>

            <div class="header-right">

                <div class="user-info">
                    <span>
                        Welcome,
                        {{ trim(($admin->first_name ?? '') . ' ' . ($admin->last_name ?? '')) ?: 'Admin' }}
                    </span>

                    <div class="user-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                </div>

                <a href="{{ url('/admin/logout') }}" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>

            </div>
        </header>

        <!-- Dashboard Content -->
        <div class="dashboard-content">

            <!-- Page Header -->
            <div class="page-header">

                <h2 class="page-title">
                    <i class="fas fa-history"></i>
                    Admin Activity Logs
                </h2>

                <p class="page-subtitle">
                    Monitor and track admin activities for security and audit purposes
                </p>

            </div>

            <!-- Statistics Cards -->
            <div class="row">

                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stat-item">

                            <div class="stat-number">
                                {{ number_format($total_logs) }}
                            </div>

                            <div class="stat-label">
                                Total Logs
                            </div>

                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="stats-card">
                        <div class="stat-item">

                            <div class="stat-number">
                                {{ $total_pages }}
                            </div>

                            <div class="stat-label">
                                Total Pages
                            </div>

                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="stats-card">
                        <div class="stat-item">

                            <div class="stat-number">
                                {{ $logs_per_page }}
                            </div>

                            <div class="stat-label">
                                Logs Per Page
                            </div>

                        </div>
                    </div>
                </div>

            </div>

            <!-- Logs Table -->
            <div class="logs-card">

                <div class="table-responsive">

                    <table class="table logs-table">

                        <thead>
                            <tr>
                                <th>Admin</th>
                                <th>Action</th>
                                <th>Page</th>
                                <th>Date &amp; Time</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($logs as $log)

                                <tr>

                                    <td>
                                        <strong>
                                            {{ $log->admin_username }}
                                        </strong>
                                    </td>

                                    <td>
                                        <span class="action-badge action-{{ $log->action }}">
                                            {{ ucfirst(str_replace('_', ' ', $log->action)) }}
                                        </span>
                                    </td>

                                    <td>
                                        <code>{{ $log->page }}</code>
                                    </td>

                                    <td>
                                        <small>
                                            {{ \Carbon\Carbon::parse($log->created_at)->format('M j, Y g:i A') }}
                                        </small>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4" class="text-center py-4">

                                        <i class="fas fa-info-circle text-muted"></i>

                                        No logs found.

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

            <!-- Pagination -->
            @if ($total_pages > 1)

                <div class="pagination-wrapper">

                    <nav aria-label="Logs pagination">

                        <ul class="pagination justify-content-center mb-0">

                            <!-- Previous -->
                            @if ($logs->onFirstPage() === false)

                                <li class="page-item">

                                    <a class="page-link" href="{{ $logs->previousPageUrl() }}">

                                        <i class="fas fa-chevron-left"></i>
                                        Previous

                                    </a>

                                </li>

                            @endif

                            @php
                                $start_page = max(1, $current_page - 2);
                                $end_page = min($total_pages, $current_page + 2);
                            @endphp

                            <!-- Page Numbers -->
                            @for ($i = $start_page; $i <= $end_page; $i++)

                                <li class="page-item {{ $i == $current_page ? 'active' : '' }}">

                                    <a class="page-link" href="{{ $logs->url($i) }}">

                                        {{ $i }}

                                    </a>

                                </li>

                            @endfor

                            <!-- Next -->
                            @if ($logs->hasMorePages())

                                <li class="page-item">

                                    <a class="page-link" href="{{ $logs->nextPageUrl() }}">

                                        Next
                                        <i class="fas fa-chevron-right"></i>

                                    </a>

                                </li>

                            @endif

                        </ul>

                    </nav>

                    <div class="text-center mt-2">

                        <small class="text-muted">

                            Showing
                            {{ $total_logs > 0 ? $offset + 1 : 0 }}

                            to
                            {{ min($offset + $logs->count(), $total_logs) }}

                            of
                            {{ number_format($total_logs) }}

                            logs

                        </small>

                    </div>

                </div>

            @endif

        </div>

    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Toggle sidebar on mobile
    document.getElementById('menuToggle').addEventListener('click', function () {

        const sidebar = document.querySelector('.sidebar');

        if (sidebar) {
            sidebar.classList.toggle('sidebar-open');
        }

    });

    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function (e) {

        const sidebar = document.querySelector('.sidebar');
        const menuToggle = document.getElementById('menuToggle');

        if (!sidebar || !menuToggle) {
            return;
        }

        if (
            window.innerWidth <= 768 &&
            !sidebar.contains(e.target) &&
            !menuToggle.contains(e.target)
        ) {
            sidebar.classList.remove('sidebar-open');
        }

    });
</script>

</body>
</html>
