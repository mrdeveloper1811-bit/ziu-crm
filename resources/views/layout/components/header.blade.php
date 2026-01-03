<header class="pc-header">
  <div class="header-wrapper">
    <!-- [Mobile Media Block] start -->
    <div class="me-auto pc-mob-drp">
      <ul class="list-unstyled">
        <li class="pc-h-item header-mobile-collapse">
          <a href="#" class="pc-head-link head-link-secondary ms-0" id="sidebar-hide">
            <i class="ti ti-menu-2"></i>
          </a>
        </li>
        <li class="pc-h-item pc-sidebar-popup">
          <a href="#" class="pc-head-link head-link-secondary ms-0" id="mobile-collapse">
            <i class="ti ti-menu-2"></i>
          </a>
        </li>
      </ul>
    </div>
    <!-- [Mobile Media Block end] -->

  <div class="ms-auto d-flex align-items-center">
  
 <div class="admin-profile">
  <a href="#" class="admin-profile-trigger">
    <div class="admin-profile-inner">
      <div class="admin-avatar">
        <i class="ti ti-user"></i>
      </div>
      <div class="admin-info d-none d-md-block">
        <p class="admin-name">{{ session('admin_name') ?? 'Admin' }}</p>
        @php
                $role = session('admin_role');
                $formattedRole = ucfirst(str_replace('_', ' ', $role));
        @endphp
        <span class="admin-role">{{ $formattedRole }}</span>
      </div>
    </div>
  </a>

  <div class="admin-profile-menu">
    <a href="{{route('profile')}}" class="admin-menu-item">
      <i class="ti ti-user"></i> My Profile
    </a>
    <a href="#" class="admin-menu-item">
      <i class="ti ti-settings"></i> Settings
    </a>
    <div class="admin-menu-divider"></div>
    <a href="{{ route('admin.logout') }}" class="admin-menu-item logout">
      <i class="ti ti-logout"></i> Logout
    </a>
  </div>
</div>
  </div>
</header>