
<?php $__env->startSection('title', 'profile | ZIUCRM'); ?>
<?php $__env->startSection('content'); ?>
<!-- [ Main Content ] start -->

    <!-- [ breadcrumb ] start -->
    <div class="page-header">
      <div class="page-block">
        <div class="row align-items-center">
          <div class="col-md-12">
            <ul class="breadcrumb">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item" aria-current="page">Profiles</li>
            </ul>
          </div>
         
        </div>
      </div>
    </div>
    <!-- [ breadcrumb ] end -->

    <!-- [ Main Content ] start -->
    <div class="row">

    <div class="col">
        <div class="card">
           
            <div class="card-body">
                <div class="row g-4">
                    <!-- Profile Picture Column -->
                    <div class="col-md-4 text-center">
                        <div class="profile-pic-container mb-3">
                            <div class="avatar-xxl">
                                <div class="avatar-title bg-light rounded-circle">
                                    <i class="ti ti-user fs-1 text-primary"></i>
                                </div>
                            </div>
                            <h5 class="mt-3 mb-1"><?php echo e(session('admin_name') ?? 'Admin User'); ?></h5>
                            <p class="text-muted mb-0">
                                <?php
                                    $formattedRole = ucwords(str_replace('_', ' ', session('admin_role') ?? 'Admin'));
                                ?>
                                <span class="badge bg-primary"><?php echo e($formattedRole); ?></span>
                            </p>
                        </div>
                    </div>
                    
                    <!-- Profile Details Column -->
                    <div class="col-md-8">
                        <div class="profile-info">
                            <div class="row g-3">
                                <div class="col-md-6 col-12">
                                    <div class="d-flex align-items-center border-bottom pb-3 mb-3">
                                        <div class="icon-wrapper bg-light-primary rounded p-2 me-3">
                                            <i class="ti ti-id text-primary"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="mb-0 text-muted small">Full Name</p>
                                            <h6 class="mb-0"><?php echo e(session('admin_name') ?? 'N/A'); ?></h6>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6 col-12">
                                    <div class="d-flex align-items-center border-bottom pb-3 mb-3">
                                        <div class="icon-wrapper bg-light-info rounded p-2 me-3">
                                            <i class="ti ti-mail text-info"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="mb-0 text-muted small">Email Address</p>
                                            <h6 class="mb-0"><?php echo e(session('admin_email') ?? 'N/A'); ?></h6>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6 col-12">
                                    <div class="d-flex align-items-center border-bottom pb-3 mb-3">
                                        <div class="icon-wrapper bg-light-success rounded p-2 me-3">
                                            <i class="ti ti-phone text-success"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="mb-0 text-muted small">Contact Number</p>
                                            <h6 class="mb-0"><?php echo e(session('admin_contact_no') ?? 'N/A'); ?></h6>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6 col-12">
                                    <div class="d-flex align-items-center border-bottom pb-3 mb-3">
                                        <div class="icon-wrapper bg-light-warning rounded p-2 me-3">
                                            <i class="ti ti-calendar text-warning"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="mb-0 text-muted small">Member Since</p>
                                            <h6 class="mb-0">
                                                <?php
                                                    $createdAt = session('admin_created_at') 
                                                        ? \Carbon\Carbon::parse(session('admin_created_at'))->format('F j, Y')
                                                        : 'N/A';
                                                ?>
                                                <?php echo e($createdAt); ?>

                                            </h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-4 pt-3  text-end">
                                <a href="#" class="btn btn-primary">
                                    <i class="ti ti-edit me-2"></i>Edit Profile
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    <!-- [ Main Content ] end -->
 


<script src="<?php echo e(asset('assets/js/script.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/theme.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/plugins/feather.min.js')); ?>"></script>
<script defer src="https://fomo.codedthemes.com/pixel/jAgJNY0WuNyOO0aM7ql1AqLRKRH5d737"></script>
   
<script>
  layout_change('light');
</script>
   
<script>
  font_change('Roboto');
</script>
 
<script>
  change_box_container('false');
</script>
 
<script>
  layout_caption_change('true');
</script>
   
<script>
  layout_rtl_change('false');
</script>
 
<script>
  preset_change('preset-1');
</script>



    <!-- [Page Specific JS] start -->
    <!-- Apex Chart -->
 
    <script src="<?php echo e(asset('assets/js/pages/dashboard-default.js')); ?>"></script>
    <!-- [Page Specific JS] end -->

<?php $__env->stopSection(); ?>


 










<?php echo $__env->make('layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Ziucrm (1)\resources\views/layout/pages/profile.blade.php ENDPATH**/ ?>