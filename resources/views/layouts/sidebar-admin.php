<!-- Sidebar -->
<div class="sidebar">
    <!-- Header/Branding -->
    <div class="sidebar-header">
        <div class="logo">
            <div class="logo-icon">
                <i class="fas fa-user-shield"></i>
            </div>
            <span class="logo-text">Admin Panel</span>
        </div>
    </div>

    <!-- Emergency Help -->
 

    <!-- Navigation Menu -->
    <nav class="sidebar-nav">
        <!-- Dashboard Section -->
        <div class="nav-section">
            <a href="dashboard-admin.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard-admin.php' ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
                <i class="fas fa-chevron-right"></i>
            </a>
        </div>

        <!-- Other Menu Items -->
        <a href="appointment-statistics.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'appointment-statistics.php' ? 'active' : ''; ?>">
            <i class="fas fa-chart-pie"></i>
            <span>Appointment Statistics</span>
            <i class="fas fa-chevron-right"></i>
        </a>

        <a href="doctor-appointment-details.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'doctor-appointment-details.php' ? 'active' : ''; ?>">
            <i class="fas fa-user-md"></i>
            <span>Doctor Appointments</span>
            <i class="fas fa-chevron-right"></i>
        </a>

        <a href="admin-patient-appointments.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'admin-patient-appointments.php' ? 'active' : ''; ?>">
            <i class="fas fa-users"></i>
            <span>Patient Appointments</span>
            <i class="fas fa-chevron-right"></i>
        </a>

        <a href="admin-medical-records.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'admin-medical-records.php' ? 'active' : ''; ?>">
            <i class="fas fa-file-medical"></i>
            <span>Medical Records</span>
            <i class="fas fa-chevron-right"></i>
        </a>

        <a href="admin-reviews.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'admin-reviews.php' ? 'active' : ''; ?>">
            <i class="fas fa-star"></i>
            <span>Reviews</span>
            <i class="fas fa-chevron-right"></i>
        </a>

        <a href="manage-doctors.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'manage-doctors.php' ? 'active' : ''; ?>">
            <i class="fas fa-user-md"></i>
            <span>Doctors</span>
            <i class="fas fa-chevron-right"></i>
        </a>

        <a href="manage-doctor-categories.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'manage-doctor-categories.php' ? 'active' : ''; ?>">
            <i class="fas fa-tags"></i>
            <span>Doctor Categories</span>
            <i class="fas fa-chevron-right"></i>
        </a>

        <a href="admin-logs.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'admin-logs.php' ? 'active' : ''; ?>">
            <i class="fas fa-history"></i>
            <span>Admin Logs</span>
            <i class="fas fa-chevron-right"></i>
        </a>

       

     

       
    </nav>

    <!-- Footer -->
    <div class="sidebar-footer">
        <p>Admin Dashboard</p>
    </div>
</div> 