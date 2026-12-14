<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Statistics - Admin Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            max-width: calc(100vw - 280px);
            overflow-x: hidden;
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
        }

        /* Dashboard Content */
        .dashboard-content {
            padding: 20px;
            max-width: 100%;
            overflow-x: hidden;
        }

        .page-header {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            max-width: 100%;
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

        .filter-section {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            max-width: 100%;
        }

        .filter-form {
            display: flex;
            gap: 20px;
            align-items: center;
            flex-wrap: wrap;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group label {
            font-weight: 500;
            color: #333;
        }

        .form-group input {
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
        }

        .filter-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .filter-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        }

        .stats-overview {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
            max-width: 100%;
        }

        @media (min-width: 1200px) {
            .stats-overview {
                grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            }
        }

        @media (min-width: 1400px) {
            .stats-overview {
                grid-template-columns: repeat(7, 1fr);
            }
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: all 0.3s ease;
            min-width: 0;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
            margin: 0 auto 15px;
        }

        .stat-card:nth-child(1) .stat-icon {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .stat-card:nth-child(2) .stat-icon {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        }

        .stat-card:nth-child(3) .stat-icon {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        }

        .stat-card:nth-child(4) .stat-icon {
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
        }

        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
        }

        .stat-label {
            color: #666;
            font-weight: 500;
        }

        .charts-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
            margin-bottom: 30px;
            max-width: 100%;
        }

        .pie-charts-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
            max-width: 100%;
        }

        .pie-chart-container {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            min-width: 0;
        }

        .pie-chart-title {
            font-size: 20px;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
            text-align: center;
        }

        .pie-chart-wrapper {
            position: relative;
            height: 350px;
        }

        .chart-container {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            min-width: 0;
        }

        .chart-title {
            font-size: 20px;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
            text-align: center;
        }

        .chart-wrapper {
            position: relative;
            height: 400px;
        }

        .doctor-stats {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .doctor-stats h3 {
            font-size: 20px;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .doctor-stats h3 i {
            color: #667eea;
        }

        .doctor-list {
            display: grid;
            gap: 15px;
        }

        .doctor-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }

        .doctor-name {
            font-weight: 500;
            color: #333;
        }

        .doctor-count {
            background: #667eea;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-weight: 500;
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

            .pie-charts-container {
                grid-template-columns: 1fr;
            }

            .stats-overview {
                grid-template-columns: repeat(2, 1fr);
            }

            .stat-card {
                min-width: 140px;
            }

            .filter-form {
                flex-direction: column;
                align-items: stretch;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Include Sidebar -->
        @include('admin.sidebar-admin')

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Header -->
            <header class="top-header">
                <div class="header-left">
                    <button class="menu-toggle" id="menuToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1>Appointment Statistics</h1>
                </div>
                <div class="header-right">
                    <div class="user-info">
                        <span>Welcome, {{ trim(($admin->first_name ?? '') . ' ' . ($admin->last_name ?? '')) ?: 'Admin' }}</span>
                        <div class="user-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                    </div>
                    <a href="{{ route('admin.logout') }}" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i>
                        Logout
                    </a>
                </div>
            </header>

            <!-- Dashboard Content -->
            <div class="dashboard-content">
                <!-- Page Header -->
                <div class="page-header">
                    <h2 class="page-title">Appointment Analytics Dashboard</h2>
                    <p class="page-subtitle">Comprehensive statistics and insights for appointment management</p>
                </div>

                <!-- Filter Section -->
                <div class="filter-section">
                    <form class="filter-form" method="GET" action="{{ route('admin.appointment-statistics') }}">
                        <div class="form-group">
                            <label for="start_date">Start Date</label>
                            <input type="date" id="start_date" name="start_date" value="{{ $start_date }}">
                        </div>
                        <div class="form-group">
                            <label for="end_date">End Date</label>
                            <input type="date" id="end_date" name="end_date" value="{{ $end_date }}">
                        </div>
                        <button type="submit" class="filter-btn">
                            <i class="fas fa-filter"></i>
                            Apply Filter
                        </button>
                    </form>
                </div>

                <!-- Statistics Overview -->
                <div class="stats-overview">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="stat-value">{{ $total_appointments }}</div>
                        <div class="stat-label">Total Appointments</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #607D8B 0%, #455A64 100%);">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-value">{{ $reschedule_pending_count }}</div>
                        <div class="stat-label">Reschedule Pending</div>
                        <div style="font-size: 14px; color: #666; margin-top: 5px;">
                            {{ $reschedule_pending_rate }}% of total
                        </div>
                    </div>
                    @if($total_requests > 0)
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);">
                            <i class="fas fa-exchange-alt"></i>
                        </div>
                        <div class="stat-value">{{ $total_requests }}</div>
                        <div class="stat-label">Total Reschedule Requests</div>
                        <div style="font-size: 14px; color: #666; margin-top: 5px;">
                            {{ $reschedule_approval_rate }}% approved
                        </div>
                    </div>
                    @endif
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #FF9800 0%, #F57C00 100%);">
                            <i class="fas fa-exchange-alt"></i>
                        </div>
                        <div class="stat-value">{{ $rescheduled_count }}</div>
                        <div class="stat-label">Rescheduled</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <div class="stat-value">{{ $cancellation_rate }}%</div>
                        <div class="stat-label">Cancellation Rate</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #9C27B0 0%, #7B1FA2 100%);">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="stat-value">{{ $overall_reschedule_rate }}%</div>
                        <div class="stat-label">Overall Reschedule Rate</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-user-md"></i>
                        </div>
                        <div class="stat-value">{{ count($doctor_stats) }}</div>
                        <div class="stat-label">Active Doctors</div>
                    </div>
                </div>

                <!-- Pie Charts Container (Horizontal Layout) -->
                <div class="pie-charts-container">
                    <!-- Status Distribution Chart -->
                    <div class="pie-chart-container">
                        <h3 class="pie-chart-title">Appointment Status Distribution</h3>
                        <div class="pie-chart-wrapper">
                            <canvas id="statusChart"></canvas>
                        </div>
                    </div>

                    <!-- Appointment Type Chart -->
                    <div class="pie-chart-container">
                        <h3 class="pie-chart-title">Appointment Types</h3>
                        <div class="pie-chart-wrapper">
                            <canvas id="typeChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Other Charts Grid -->
                <div class="charts-grid">
                    <!-- Monthly Trend Chart -->
                    <div class="chart-container">
                        <h3 class="chart-title">Monthly Appointment Trend</h3>
                        <div class="chart-wrapper">
                            <canvas id="trendChart"></canvas>
                        </div>
                    </div>

                    <!-- Doctor Performance Chart -->
                    <div class="chart-container">
                        <h3 class="chart-title">Top Doctors by Appointments</h3>
                        <div class="chart-wrapper">
                            <canvas id="doctorChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Reschedule Requests Statistics -->
                @if($total_requests > 0)
                <div class="doctor-stats">
                    <h3><i class="fas fa-exchange-alt"></i> Reschedule Requests Statistics</h3>
                    <div class="doctor-list">
                        <div class="doctor-item" style="background: linear-gradient(135deg, rgba(96, 125, 139, 0.1) 0%, rgba(69, 90, 100, 0.1) 100%); border-left-color: #607D8B;">
                            <span class="doctor-name" style="font-weight: 600;">
                                <i class="fas fa-list" style="color: #607D8B; margin-right: 8px;"></i>
                                Total Reschedule Requests
                            </span>
                            <span class="doctor-count" style="background: #607D8B;">{{ $total_requests }} requests</span>
                        </div>
                        <div class="doctor-item">
                            <span class="doctor-name">
                                <i class="fas fa-clock" style="color: #FF9800; margin-right: 8px;"></i>
                                Pending Requests
                            </span>
                            <span class="doctor-count" style="background: #FF9800;">{{ $pending_requests }}</span>
                        </div>
                        <div class="doctor-item">
                            <span class="doctor-name">
                                <i class="fas fa-check-circle" style="color: #4CAF50; margin-right: 8px;"></i>
                                Approved Requests
                            </span>
                            <span class="doctor-count" style="background: #4CAF50;">{{ $approved_requests }} ({{ $reschedule_approval_rate }}%)</span>
                        </div>
                        <div class="doctor-item">
                            <span class="doctor-name">
                                <i class="fas fa-times-circle" style="color: #F44336; margin-right: 8px;"></i>
                                Rejected Requests
                            </span>
                            <span class="doctor-count" style="background: #F44336;">{{ $rejected_requests }} ({{ $reschedule_rejection_rate }}%)</span>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Reschedule Pending Details -->
                @if($reschedule_pending_count > 0)
                <div class="doctor-stats">
                    <h3><i class="fas fa-clock"></i> Reschedule Pending Breakdown</h3>
                    <div class="doctor-list">
                        @php
                        $patient_requested = 0;
                        $doctor_requested = 0;
                        foreach ($reschedule_pending_by_type as $type) {
                            if ($type->reschedule_requested_by === 'patient') {
                                $patient_requested = $type->count;
                            } elseif ($type->reschedule_requested_by === 'doctor') {
                                $doctor_requested = $type->count;
                            }
                        }
                        @endphp
                        <div class="doctor-item">
                            <span class="doctor-name">
                                <i class="fas fa-user-injured" style="color: #667eea; margin-right: 8px;"></i>
                                Patient Requested
                            </span>
                            <span class="doctor-count">{{ $patient_requested }} requests</span>
                        </div>
                        <div class="doctor-item">
                            <span class="doctor-name">
                                <i class="fas fa-user-md" style="color: #667eea; margin-right: 8px;"></i>
                                Doctor Requested
                            </span>
                            <span class="doctor-count">{{ $doctor_requested }} requests</span>
                        </div>
                        <div class="doctor-item" style="background: linear-gradient(135deg, rgba(96, 125, 139, 0.1) 0%, rgba(69, 90, 100, 0.1) 100%); border-left-color: #607D8B;">
                            <span class="doctor-name" style="font-weight: 600;">
                                <i class="fas fa-chart-pie" style="color: #607D8B; margin-right: 8px;"></i>
                                Total Pending Approval
                            </span>
                            <span class="doctor-count" style="background: #607D8B;">{{ $reschedule_pending_count }} appointments</span>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Doctor Statistics -->
                <div class="doctor-stats">
                    <h3>Doctor Performance Summary</h3>
                    <div class="doctor-list">
                        @foreach($doctor_stats as $doctor)
                        <div class="doctor-item">
                            <span class="doctor-name">{{ $doctor->first_name }} {{ $doctor->last_name }}</span>
                            <span class="doctor-count">{{ $doctor->count }} appointments</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Chart.js configuration
        Chart.defaults.font.family = 'Roboto, sans-serif';
        Chart.defaults.color = '#666';

        // Status Distribution Chart
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        const statusChart = new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: @json($status_labels),
                datasets: [{
                    data: @json($status_data),
                    backgroundColor: @json(array_values($status_colors)),
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                return label + ': ' + value + ' (' + percentage + '%)';
                            }
                        }
                    }
                }
            }
        });

        // Appointment Type Chart
        const typeCtx = document.getElementById('typeChart').getContext('2d');
        new Chart(typeCtx, {
            type: 'pie',
            data: {
                labels: @json($type_labels),
                datasets: [{
                    data: @json($type_data),
                    backgroundColor: @json(array_values($type_colors)),
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true
                        }
                    }
                }
            }
        });

        // Monthly Trend Chart
        const trendCtx = document.getElementById('trendChart').getContext('2d');
        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: @json($monthly_labels),
                datasets: [{
                    label: 'Appointments',
                    data: @json($monthly_data),
                    borderColor: '#667eea',
                    backgroundColor: 'rgba(102, 126, 234, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.1)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // Doctor Performance Chart
        const doctorCtx = document.getElementById('doctorChart').getContext('2d');
        new Chart(doctorCtx, {
            type: 'bar',
            data: {
                labels: @json($doctor_labels),
                datasets: [{
                    label: 'Appointments',
                    data: @json($doctor_data),
                    backgroundColor: 'rgba(102, 126, 234, 0.8)',
                    borderColor: '#667eea',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.1)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            maxRotation: 45
                        }
                    }
                }
            }
        });

        // Toggle sidebar on mobile
        document.getElementById('menuToggle').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('sidebar-open');
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(e) {
            const sidebar = document.querySelector('.sidebar');
            const menuToggle = document.getElementById('menuToggle');
            
            if (window.innerWidth <= 768 && 
                !sidebar.contains(e.target) && 
                !menuToggle.contains(e.target)) {
                sidebar.classList.remove('sidebar-open');
            }
        });
    </script>
</body>
</html>

