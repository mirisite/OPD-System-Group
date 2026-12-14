<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Appointment Details - Admin Dashboard</title>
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

        .filter-section {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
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

        .form-group input,
        .form-group select {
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

        .search-section {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .search-container {
            max-width: 600px;
            margin: 0 auto;
        }

        .search-input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .search-icon {
            position: absolute;
            left: 15px;
            color: #666;
            font-size: 16px;
            z-index: 2;
        }

        .search-input {
            width: 100%;
            padding: 15px 45px 15px 45px;
            border: 2px solid #e1e5e9;
            border-radius: 25px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        .search-input:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .clear-search-btn {
            position: absolute;
            right: 15px;
            background: none;
            border: none;
            color: #666;
            cursor: pointer;
            padding: 5px;
            border-radius: 50%;
            transition: all 0.3s ease;
            z-index: 2;
        }

        .clear-search-btn:hover {
            background: #e1e5e9;
            color: #333;
        }

        .search-stats {
            margin-top: 15px;
            text-align: center;
            color: #666;
            font-size: 14px;
        }

        .doctor-card {
            transition: all 0.3s ease;
        }

        .doctor-card.hidden {
            display: none;
        }

        .doctor-card.highlight {
            animation: highlight 0.5s ease-in-out;
        }

        @keyframes highlight {
            0% { transform: scale(1); }
            50% { transform: scale(1.02); }
            100% { transform: scale(1); }
        }

        .overview-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: all 0.3s ease;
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

        .doctor-cards {
            display: grid;
            gap: 25px;
        }

        .doctor-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .doctor-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .doctor-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .doctor-info h3 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .doctor-info p {
            opacity: 0.9;
            font-size: 14px;
        }

        .doctor-contact {
            text-align: right;
        }

        .doctor-contact p {
            margin-bottom: 5px;
            font-size: 14px;
        }

        .doctor-body {
            padding: 25px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .status-stat {
            text-align: center;
            padding: 15px;
            border-radius: 10px;
            background: #f8f9fa;
            border-left: 4px solid;
        }

        .status-stat.pending {
            border-left-color: #FFA500;
        }

        .status-stat.confirmed {
            border-left-color: #4CAF50;
        }

        .status-stat.completed {
            border-left-color: #2196F3;
        }

        .status-stat.cancelled {
            border-left-color: #F44336;
        }

        .status-stat.no_show {
            border-left-color: #9C27B0;
        }

        .status-stat.rescheduled {
            border-left-color: #FF9800;
        }

        .status-stat.reschedule_pending {
            border-left-color: #607D8B;
        }

        .status-count {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .status-label {
            font-size: 12px;
            font-weight: 500;
            text-transform: uppercase;
            color: #666;
        }

        .performance-metrics {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .metric {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }

        .metric-value {
            font-size: 28px;
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
        }

        .metric-label {
            font-size: 14px;
            color: #666;
            font-weight: 500;
        }

        .appointment-types {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
        }

        .appointment-types h4 {
            margin-bottom: 15px;
            color: #333;
            font-size: 16px;
        }

        .type-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .type-item {
            background: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            color: #333;
            border: 1px solid #ddd;
        }

        .charts-section {
            margin-bottom: 25px;
        }

        .chart-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .chart-container {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }

        .chart-container h4 {
            margin-bottom: 15px;
            color: #333;
            font-size: 16px;
            font-weight: 600;
        }

        .chart-wrapper {
            position: relative;
            height: 250px;
        }

        .no-data {
            text-align: center;
            padding: 50px;
            color: #666;
            font-size: 18px;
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

            .overview-stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .filter-form {
                flex-direction: column;
                align-items: stretch;
            }

            .doctor-header {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }

            .doctor-contact {
                text-align: center;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .performance-metrics {
                grid-template-columns: 1fr;
            }

            .chart-row {
                grid-template-columns: 1fr;
            }

            .chart-wrapper {
                height: 200px;
            }

            .search-container {
                max-width: 100%;
            }

            .search-input {
                font-size: 14px;
                padding: 12px 40px 12px 40px;
            }
        }
    </style>
</head>
@php
    // Date filters
    $start_date = $start_date ?? request('start_date', now()->startOfMonth()->toDateString());
    $end_date = $end_date ?? request('end_date', now()->toDateString());

    // Doctor filter
    $doctors = $doctors ?? collect();
    $selected_doctor = $selected_doctor ?? request('doctor_id', '');

    // Admin information
    $admin = $admin ?? (object) [
        'first_name' => '',
        'last_name' => ''
    ];

    // Doctor statistics
    $doctor_stats = $doctor_stats ?? collect();
    $doctor_appointment_types = $doctor_appointment_types ?? [];

    // Overview statistics
    $total_doctors = $total_doctors ?? 0;
    $total_appointments = $total_appointments ?? 0;
    $avg_appointments_per_doctor = $avg_appointments_per_doctor ?? 0;
    $overall_completion_rate = $overall_completion_rate ?? 0;

    // Chart data
    $chart_data = $chart_data ?? [];
@endphp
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
                    <h1>Doctor Appointment Details</h1>
                </div>
                <div class="header-right">
                    <div class="user-info">
                        <span>Welcome, {{ ($admin->first_name ?? '') . ' ' . ($admin->last_name ?? '') }}</span>
                        <div class="user-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                    </div>
                    <a href="dashboard-admin.php?logout=1" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i>
                        Logout
                    </a>
                </div>
            </header>

            <!-- Dashboard Content -->
            <div class="dashboard-content">
                <!-- Page Header -->
                <div class="page-header">
                    <h2 class="page-title">Doctor Appointment Analytics</h2>
                    <p class="page-subtitle">Detailed breakdown of appointment statistics for each doctor</p>
                </div>

                <!-- Filter Section -->
                <div class="filter-section">
                    <form class="filter-form" method="GET">
                        <div class="form-group">
                            <label for="start_date">Start Date</label>
                            <input type="date" id="start_date" name="start_date" value="{{ $start_date }}">
                        </div>
                        <div class="form-group">
                            <label for="end_date">End Date</label>
                            <input type="date" id="end_date" name="end_date" value="{{ $end_date }}">
                        </div>
                        <div class="form-group">
                            <label for="doctor_id">Select Doctor</label>
                            <select id="doctor_id" name="doctor_id">
                                <option value="">All Doctors</option>
                                @foreach ($doctors as $doctor)
                                <option value="{{ $doctor->id }}" {{ (string) $selected_doctor === (string) $doctor->id ? 'selected' : '' }}>
                                    {{ $doctor->first_name . ' ' . $doctor->last_name . ' (' . ($doctor->category_name ?? 'General') . ')' }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="filter-btn">
                            <i class="fas fa-filter"></i>
                            Apply Filter
                        </button>
                    </form>
                </div>

                <!-- Real-time Search Section -->
                <div class="search-section">
                    <div class="search-container">
                        <div class="search-input-wrapper">
                            <i class="fas fa-search search-icon"></i>
                            <input type="text" id="doctorSearch" placeholder="Search doctors by name, specialization, or email..." class="search-input">
                            <button type="button" id="clearSearch" class="clear-search-btn" style="display: none;">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <div class="search-stats">
                            <span id="searchResults">Showing all {{ $doctor_stats->count() }} doctors</span>
                        </div>
                    </div>
                </div>

                <!-- Overview Statistics -->
                <div class="overview-stats">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-user-md"></i>
                        </div>
                        <div class="stat-value">{{ $total_doctors }}</div>
                        <div class="stat-label">Active Doctors</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="stat-value">{{ $total_appointments }}</div>
                        <div class="stat-label">Total Appointments</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="stat-value">{{ $avg_appointments_per_doctor }}</div>
                        <div class="stat-label">Avg per Doctor</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-value">{{ $overall_completion_rate }}%</div>
                        <div class="stat-label">Completion Rate</div>
                    </div>
                </div>

                <!-- Doctor Cards -->
                <div class="doctor-cards">
                    @if ($doctor_stats->isEmpty())
                    <div class="no-data">
                        <i class="fas fa-info-circle" style="font-size: 48px; margin-bottom: 20px; color: #ccc;"></i>
                        <p>No appointment data found for the selected criteria.</p>
                    </div>
                    @else
                        @foreach ($doctor_stats as $doctor)
                        <div class="doctor-card">
                            <div class="doctor-header">
                                <div class="doctor-info">
                                    <h3>{{ $doctor->first_name . ' ' . $doctor->last_name }}</h3>
                                    <p>{{ $doctor->specialization ?? 'Not specified' }}</p>
                                </div>
                                <div class="doctor-contact">
                                    <p><i class="fas fa-envelope"></i> {{ $doctor->email }}</p>
                                    <p><i class="fas fa-phone"></i> {{ $doctor->phone }}</p>
                                </div>
                            </div>
                            <div class="doctor-body">
                                <!-- Status Statistics -->
                              

                                <!-- Charts Section -->
                                <div class="charts-section">
                                    <div class="chart-row">
                                        <!-- Status Distribution Chart -->
                                        <div class="chart-container">
                                            <h4>Appointment Status Distribution</h4>
                                            <div class="chart-wrapper">
                                                <canvas id="statusChart_{{ $doctor->doctor_id }}"></canvas>
                                            </div>
                                        </div>

                                        <!-- Appointment Types Chart -->
                                        <div class="chart-container">
                                            <h4>Appointment Types</h4>
                                            <div class="chart-wrapper">
                                                <canvas id="typeChart_{{ $doctor->doctor_id }}"></canvas>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Performance Metrics -->
                                <div class="performance-metrics">
                                    <div class="metric">
                                        <div class="metric-value">{{ $doctor->total_appointments }}</div>
                                        <div class="metric-label">Total Appointments</div>
                                    </div>
                                    <div class="metric">
                                        <div class="metric-value">{{ $doctor->completion_rate ?? 0 }}%</div>
                                        <div class="metric-label">Completion Rate</div>
                                    </div>
                                    <div class="metric">
                                        <div class="metric-value">{{ $doctor->cancellation_rate ?? 0 }}%</div>
                                        <div class="metric-label">Cancellation Rate</div>
                                    </div>
                                    <div class="metric">
                                        <div class="metric-value">{{ $doctor->total_rescheduled }}</div>
                                        <div class="metric-label">Total Rescheduled</div>
                                    </div>
                                </div>

                                <!-- Appointment Types -->
                                @if (isset($doctor_appointment_types[$doctor->doctor_id]))
                                <div class="appointment-types">
                                    <h4>Appointment Types</h4>
                                    <div class="type-list">
                                        @foreach ($doctor_appointment_types[$doctor->doctor_id] as $type)
                                        <div class="type-item">
                                            {{ ucfirst(str_replace('_', ' ', $type->appointment_type)) }}: {{ $type->count }}
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        // Real-time Search Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('doctorSearch');
            const clearSearchBtn = document.getElementById('clearSearch');
            const searchResults = document.getElementById('searchResults');
            const doctorCards = document.querySelectorAll('.doctor-card');
            
            // Search function
            function performSearch() {
                const searchTerm = searchInput.value.toLowerCase().trim();
                let visibleCount = 0;
                
                doctorCards.forEach(card => {
                    const doctorName = card.querySelector('.doctor-info h3').textContent.toLowerCase();
                    const specialization = card.querySelector('.doctor-info p').textContent.toLowerCase();
                    const email = card.querySelector('.doctor-contact p:first-child').textContent.toLowerCase();
                    
                    const matches = doctorName.includes(searchTerm) || 
                                  specialization.includes(searchTerm) || 
                                  email.includes(searchTerm);
                    
                    if (matches || searchTerm === '') {
                        card.classList.remove('hidden');
                        visibleCount++;
                        
                        if (searchTerm !== '') {
                            card.classList.add('highlight');
                            setTimeout(() => card.classList.remove('highlight'), 500);
                        }
                    } else {
                        card.classList.add('hidden');
                    }
                });
                
                // Update search results count
                if (searchTerm === '') {
                    searchResults.textContent = `Showing all ${doctorCards.length} doctors`;
                } else {
                    searchResults.textContent = `Found ${visibleCount} doctor${visibleCount !== 1 ? 's' : ''} matching "${searchTerm}"`;
                }
                
                // Show/hide clear button
                clearSearchBtn.style.display = searchTerm !== '' ? 'block' : 'none';
            }
            
            // Event listeners
            searchInput.addEventListener('input', performSearch);
            searchInput.addEventListener('keyup', function(e) {
                if (e.key === 'Escape') {
                    searchInput.value = '';
                    performSearch();
                    searchInput.blur();
                }
            });
            
            clearSearchBtn.addEventListener('click', function() {
                searchInput.value = '';
                performSearch();
                searchInput.focus();
            });
            
            // Focus search input on page load
            searchInput.focus();
        });

        // Chart.js configuration
        Chart.defaults.font.family = 'Roboto, sans-serif';
        Chart.defaults.color = '#666';

        // Color schemes for charts
        const statusColors = {
            'pending': '#FFA500',
            'confirmed': '#4CAF50',
            'completed': '#2196F3',
            'cancelled': '#F44336',
            'no_show': '#9C27B0',
            'rescheduled': '#FF9800',
            'reschedule_pending': '#607D8B'
        };

        const typeColors = {
            'consultation': '#4CAF50',
            'follow_up': '#2196F3',
            'emergency': '#F44336',
            'routine_checkup': '#FF9800',
            'specialist_visit': '#9C27B0'
        };

        // Create charts for each doctor using data supplied by Laravel.
        const doctorCharts = @json($chart_data);

        doctorCharts.forEach(function(doctor) {
            const statusCtx = document.getElementById('statusChart_' + doctor.id);
            if (statusCtx) {
                new Chart(statusCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Pending', 'Confirmed', 'Completed', 'Cancelled', 'No Show', 'Rescheduled', 'Reschedule Pending'],
                        datasets: [{
                            data: doctor.status,
                            backgroundColor: [statusColors.pending, statusColors.confirmed, statusColors.completed, statusColors.cancelled, statusColors.no_show, statusColors.rescheduled, statusColors.reschedule_pending],
                            borderWidth: 2,
                            borderColor: '#fff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'bottom', labels: { padding: 15, usePointStyle: true, font: { size: 11 } } },
                            tooltip: { callbacks: { label: function(context) {
                                const value = context.parsed;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                return `${context.label || ''}: ${value} (${total > 0 ? ((value / total) * 100).toFixed(1) : 0}%)`;
                            }}}
                        }
                    }
                });
            }

            const typeCtx = document.getElementById('typeChart_' + doctor.id);
            if (typeCtx) {
                new Chart(typeCtx, {
                    type: 'pie',
                    data: {
                        labels: doctor.type_labels,
                        datasets: [{
                            data: doctor.type_data,
                            backgroundColor: ['#4CAF50', '#2196F3', '#F44336', '#FF9800', '#9C27B0'],
                            borderWidth: 2,
                            borderColor: '#fff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'bottom', labels: { padding: 15, usePointStyle: true, font: { size: 11 } } },
                            tooltip: { callbacks: { label: function(context) {
                                const value = context.parsed;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                return `${context.label || ''}: ${value} (${total > 0 ? ((value / total) * 100).toFixed(1) : 0}%)`;
                            }}}
                        }
                    }
                });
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
