<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set Availability - Doctor Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
* {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Roboto', sans-serif;
        }

        html, body {
            max-width: 100%;
            overflow-x: hidden;
        }

        body {
            background: #f8fafc;
            color: #333;
            line-height: 1.6;
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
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
            max-width: 100vw;
            transition: margin-left 0.3s ease;
        }

        .top-header {
            background: white;
            padding: 16px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 900;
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
    border-radius: 50%;
    overflow: hidden;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    font-weight: 600;
}
.user-avatar img {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
    object-position: center;
    display: block;
}

.user-avatar i {
    font-size: 18px;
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

        .message {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .availability-form {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            max-width: 900px;
            margin: 0 auto;
        }

        .form-header {
            margin-bottom: 30px;
            text-align: center;
        }

        .form-header h2 {
            font-size: 28px;
            color: #333;
            margin-bottom: 10px;
        }

        .form-header p {
            color: #666;
            font-size: 16px;
        }

        .day-schedule {
            margin-bottom: 25px;
            padding: 20px;
            border: 1px solid #e9ecef;
            border-radius: 10px;
            background: #f8f9fa;
        }

        .day-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #dee2e6;
        }

        .day-name {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .day-toggle {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .toggle-switch {
            position: relative;
            width: 50px;
            height: 24px;
            background: #ccc;
            border-radius: 12px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .toggle-switch input[type="checkbox"] {
            display: none;
        }

        .toggle-switch.active {
            background: #667eea;
        }

        .toggle-switch::after {
            content: '';
            position: absolute;
            top: 2px;
            left: 2px;
            width: 20px;
            height: 20px;
            background: white;
            border-radius: 50%;
            transition: transform 0.3s ease;
        }

        .toggle-switch.active::after {
            transform: translateX(26px);
        }

        .time-slots {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }

        .time-group {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .time-group label {
            font-weight: 500;
            color: #333;
            font-size: 14px;
        }

        .time-input {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s ease;
            width: 100%;
        }

        .time-input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .time-group small {
            display: block;
            margin-top: 5px;
            color: #666;
            font-size: 12px;
            line-height: 1.4;
        }

        .time-group label {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .time-group label i {
            color: #667eea;
            font-size: 14px;
        }



        .btn {
            background: #667eea;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn:hover {
            background: #5a6fd8;
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: #6c757d;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .form-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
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
                max-width: 100vw;
            }

            .menu-toggle {
                display: block;
            }

            .top-header { padding: 15px; flex-wrap: wrap; gap: 10px; }
            .header-left h1 { font-size: 20px; }

            .dashboard-content { padding: 20px 15px; }
            .availability-form { padding: 20px; }
            .form-header h2 { font-size: 22px; }
            .form-header p { font-size: 14px; }

            .time-slots {
                grid-template-columns: 1fr;
            }

            .time-input { font-size: 16px; }

            .btn { font-size: 16px; padding: 14px 20px; width: 100%; justify-content: center; }

            .form-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Include Sidebar -->
        <?php echo $__env->make('doctor.sidebar-doctor', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Header -->
            <header class="top-header">
                <div class="header-left">
                    <button class="menu-toggle" id="menuToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1><i class="fas fa-clock"></i> Set Availability</h1>
                </div>
                <div class="header-right">
                    <div class="user-info">
                        <span>Dr. <?php echo e(e(($doctor->first_name ?? '') . ' ' . ($doctor->last_name ?? ''))); ?></span>
                         <div class="user-avatar">
        <?php if(!empty($doctor->profile_picture)): ?>
            <img
                src="<?php echo e(asset('storage/profile_pictures/' . $doctor->profile_picture)); ?>"
                alt="Dr. <?php echo e($doctor->first_name); ?> <?php echo e($doctor->last_name); ?>"
            >
        <?php else: ?>
            <i class="fas fa-user-md"></i>
        <?php endif; ?>
    </div>
                    </div>
                   
                </div>
            </header>

            <!-- Dashboard Content -->
            <div class="dashboard-content">
                <?php if(session('message')): ?>
                    <div class="message success">
                        <i class="fas fa-check-circle"></i> <?php echo e(session('message')); ?>

                    </div>
                <?php endif; ?>

                <?php if(session('error')): ?>
                    <div class="message error">
                        <i class="fas fa-exclamation-circle"></i> <?php echo e(session('error')); ?>

                    </div>
                <?php endif; ?>

                <!-- Availability Form -->
                <div class="availability-form">
                    <div class="form-header">
                        <h2><i class="fas fa-calendar-alt"></i> Weekly Schedule</h2>
                        <p>Set your availability for each day of the week. Patients will only be able to book appointments during your available hours. You can also set how many patients you can accommodate per day (first-come-first-served basis).</p>
                    </div>

                    <form method="POST" action="<?php echo e(route('doctor.availability.save')); ?>">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="save_availability">

                        <?php
                            $days = [
                                'monday' => ['name' => 'Monday', 'icon' => 'fas fa-calendar-day'],
                                'tuesday' => ['name' => 'Tuesday', 'icon' => 'fas fa-calendar-day'],
                                'wednesday' => ['name' => 'Wednesday', 'icon' => 'fas fa-calendar-day'],
                                'thursday' => ['name' => 'Thursday', 'icon' => 'fas fa-calendar-day'],
                                'friday' => ['name' => 'Friday', 'icon' => 'fas fa-calendar-day'],
                                'saturday' => ['name' => 'Saturday', 'icon' => 'fas fa-calendar-day'],
                                'sunday' => ['name' => 'Sunday', 'icon' => 'fas fa-calendar-day'],
                            ];
                        ?>

                        <?php $__currentLoopData = $days; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day_key => $day_info): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $day_data = $availability_by_day[$day_key] ?? null;
                                $is_available = $day_data ? (bool) $day_data->is_available : false;
                            ?>
                            <div class="day-schedule">
                                <div class="day-header">
                                    <div class="day-name">
                                        <i class="<?php echo e($day_info['icon']); ?>"></i>
                                        <?php echo e($day_info['name']); ?>

                                    </div>
                                    <div class="day-toggle">
                                        <span>Available</span>
                                        <label class="toggle-switch <?php echo e($is_available ? 'active' : ''); ?>">
                                            <input type="checkbox" name="<?php echo e($day_key); ?>_available"
                                                   <?php echo e($is_available ? 'checked' : ''); ?>

                                                   onchange="toggleDayAvailability(this, '<?php echo e($day_key); ?>')">
                                        </label>
                                    </div>
                                </div>

                                <div class="time-slots" id="<?php echo e($day_key); ?>_slots"
                                     style="display: <?php echo e($is_available ? 'grid' : 'none'); ?>">

                                    <div class="time-group">
                                        <label><i class="fas fa-clock"></i> Start Time</label>
                                        <input type="time" name="<?php echo e($day_key); ?>_start"
                                               class="time-input"
                                               value="<?php echo e($day_data->start_time ?? '09:00'); ?>">
                                    </div>

                                    <div class="time-group">
                                        <label><i class="fas fa-clock"></i> End Time</label>
                                        <input type="time" name="<?php echo e($day_key); ?>_end"
                                               class="time-input"
                                               value="<?php echo e($day_data->end_time ?? '17:00'); ?>">
                                    </div>

                                    <div class="time-group">
                                        <label><i class="fas fa-users"></i> Patients Per Day</label>
                                        <input type="number" name="<?php echo e($day_key); ?>_patients"
                                               class="time-input"
                                               min="1"
                                               max="100"
                                               value="<?php echo e($day_data->patients_per_day ?? '10'); ?>"
                                               placeholder="Max patients">
                                        <small style="color: #666; font-size: 12px; margin-top: 5px; display: block;">
                                            Maximum number of patients you can accommodate on this day
                                        </small>
                                    </div>

                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        <div class="form-actions">
                            <button type="submit" class="btn">
                                <i class="fas fa-save"></i> Save Schedule
                            </button>
                            <a href="<?php echo e(url('/doctor/dashboard')); ?>" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back to Dashboard
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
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

        function toggleDayAvailability(checkbox, dayKey) {
            const toggleSwitch = checkbox.parentElement;
            const timeSlots = document.getElementById(dayKey + '_slots');

            if (checkbox.checked) {
                toggleSwitch.classList.add('active');
                timeSlots.style.display = 'grid';
            } else {
                toggleSwitch.classList.remove('active');
                timeSlots.style.display = 'none';
            }
        }

        // Auto-hide messages after 5 seconds
        setTimeout(function() {
            const messages = document.querySelectorAll('.message');
            messages.forEach(function(message) {
                message.style.display = 'none';
            });
        }, 5000);
    </script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\testingdsd\hospital-system\resources\views/doctor/availability.blade.php ENDPATH**/ ?>