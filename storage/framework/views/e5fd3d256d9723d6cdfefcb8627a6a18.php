<nav class="pc-sidebar">
  <div class="navbar-wrapper">
    <div class="m-header">
      <a href="<?php echo e(route('dashboard')); ?>" class="b-brand text-primary">
        <img src="<?php echo e(asset('assets/images/logo-dark.png')); ?>" alt="" class="logo-mini" />
      </a>
    </div>
    <!-- Your sidebar navigation here -->
     <div class="navbar-content">
      <ul class="pc-navbar">
       
        <li class="pc-item">
          <a href="<?php echo e(route('dashboard')); ?>" class="pc-link"
            ><span class="pc-micon"><i class="ti ti-dashboard"></i></span><span class="pc-mtext">Dashboard</span></a
          >
        </li>
 <li class="pc-item pc-caption">
          <label>Manage Admin User</label>
          <i class="ti ti-apps"></i>
        </li>
 
        <!-- Callers -->
       <li class="pc-item ">
    <a href="<?php echo e(route('users')); ?>" class="pc-link">
        <span class="pc-micon"><i class="ti ti-user-plus"></i></span>
        <span class="pc-mtext"> Admin Users</span>
    </a>
</li>
</li>
    <li class="pc-item pc-caption">
          <label>Manage Your Leads</label>
          <i class="ti ti-apps"></i>
        </li>
 
        <!-- Callers -->
        <li class="pc-item">
          <a href="<?php echo e(route('callers')); ?>" class="pc-link">
            <span class="pc-micon"><i class="ti ti-users"></i></span>
            <span class="pc-mtext">Callers</span>
          </a>
        </li>
 
        <!-- Leads -->
        <li class="pc-item">
          <a href="<?php echo e(route('leads')); ?>" class="pc-link">
            <span class="pc-micon"><i class="ti ti-phone-call"></i></span>
            <span class="pc-mtext">Leads</span>
          </a>
        </li>
 
        <!-- Analytics -->
        <li class="pc-item">
          <a href="<?php echo e(route('analytics')); ?>" class="pc-link">
            <span class="pc-micon"><i class="ti ti-chart-bar"></i></span>
            <span class="pc-mtext">Analytics</span>
          </a>
        </li>
      </ul>

     

      </ul>
      
      <div class="w-100 text-center">
        <div class="badge theme-version badge rounded-pill bg-light text-dark f-12"></div>
      </div>
    </div>
  </div>
</nav><?php /**PATH C:\xampp\htdocs\Ziucrm (1)\resources\views/layout/components/sidebar.blade.php ENDPATH**/ ?>