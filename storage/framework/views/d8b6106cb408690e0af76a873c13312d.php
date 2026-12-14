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
        <a href="<?php echo e(route('admin.dashboard-admin')); ?>"
           class="nav-item <?php echo e(request()->routeIs('admin.dashboard-admin') ? 'active' : ''); ?>">

            <i class="fas fa-tachometer-alt"></i>
            <span>Dashboard</span>
            <i class="fas fa-chevron-right"></i>

        </a>
    </div>
        <!-- Other Menu Items -->
        <a href="<?php echo e(route('admin.appointment-statistics')); ?>"
   class="nav-item <?php echo e(request()->routeIs('admin.appointment-statistics') ? 'active' : ''); ?>">
    <i class="fas fa-chart-pie"></i>
    <span>Appointment Statistics</span>
    <i class="fas fa-chevron-right"></i>
</a>

          <a href="<?php echo e(route('admin.doctor-appointment-details')); ?>"
   class="nav-item <?php echo e(request()->routeIs('admin.doctor-appointment-details') ? 'active' : ''); ?>">
    <i class="fas fa-users"></i>
    <span>Doctor Appointments</span>
    <i class="fas fa-chevron-right"></i>
</a>

     <a href="<?php echo e(route('admin.admin-patient-appointments')); ?>"
   class="nav-item <?php echo e(request()->routeIs('admin.admin-patient-appointments') ? 'active' : ''); ?>">
    <i class="fas fa-users"></i>
    <span>Patient Appointments</span>
    <i class="fas fa-chevron-right"></i>
</a>
        <a href="<?php echo e(route('admin.admin-medical-records')); ?>"
   class="nav-item <?php echo e(request()->routeIs('admin.admin-medical-records') ? 'active' : ''); ?>">
    <i class="fas fa-file-medical"></i>
    <span>Medical Records</span>
    <i class="fas fa-chevron-right"></i>
</a>
            <a href="<?php echo e(route('admin.reviews')); ?>"
   class="nav-item <?php echo e(request()->routeIs('admin.reviews') ? 'active' : ''); ?>">
    <i class="fas fa-star"></i>
    <span>Reviews</span>
    <i class="fas fa-chevron-right"></i>
</a>

      <a href="<?php echo e(route('admin.doctors.index')); ?>"
   class="nav-item <?php echo e(request()->routeIs('admin.doctors.index') ? 'active' : ''); ?>">
    <i class="fas fa-user-md"></i>
    <span>Doctors</span>
    <i class="fas fa-chevron-right"></i>
</a>

       <a href="<?php echo e(route('admin.doctor-categories.index')); ?>"
   class="nav-item <?php echo e(request()->routeIs('admin.doctor-categories.*') ? 'active' : ''); ?>">
    <i class="fas fa-list"></i>
    <span>Doctor Categories</span>
    <i class="fas fa-chevron-right"></i>
</a>

       
<a href="<?php echo e(route('admin.admin-logs')); ?>"
   class="nav-item <?php echo e(request()->routeIs('admin.admin-logs') ? 'active' : ''); ?>">

    <i class="fas fa-history"></i>
    <span>Admin Logs</span>
    <i class="fas fa-chevron-right"></i>

</a>

       

     

       
    </nav>

    <!-- Footer -->
    <div class="sidebar-footer">
        <p>Admin Dashboard</p>
    </div>
</div> <?php /**PATH C:\xampp\htdocs\PINAKA FINAL SA IT ELECT\hospital-system\resources\views/admin/sidebar-admin.blade.php ENDPATH**/ ?>