
<?php $__env->startSection('title', 'Dashboard | ZIUCRM'); ?>
<?php $__env->startSection('content'); ?>
<!-- [ Main Content ] start -->

    <!-- [ breadcrumb ] start -->
    <div class="page-header">
      <div class="page-block">
        <div class="row align-items-center">
          <div class="col-md-12">
            <ul class="breadcrumb">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item" aria-current="page">Dashboard</li>
            </ul>
          </div>
         
        </div>
      </div>
    </div>
    <!-- [ breadcrumb ] end -->

    <!-- [ Main Content ] start -->
    <div class="row">

     <!-- [ Stats Cards ] start -->
      <div class="col-sm-6 col-xl-3 pb-4">
        <div class="card stat-card">
          <div class="card-body">
            <div class="d-flex align-items-center">
              <div class="stat-icon bg-primary-light">
                <i class="ti ti-list-check text-primary"></i>
              </div>
              <div class="ms-3">
                <h6 class="mb-1">Pending Tasks</h6>
                <h4 class="mb-0">5</h4>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-xl-3 pb-4">
        <div class="card stat-card">
          <div class="card-body">
            <div class="d-flex align-items-center">
              <div class="stat-icon bg-success-light">
                <i class="ti ti-check text-success"></i>
              </div>
              <div class="ms-3">
                <h6 class="mb-1">Converted</h6>
                <h4 class="mb-0">1</h4>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-xl-3 pb-4">
        <div class="card stat-card">
          <div class="card-body">
            <div class="d-flex align-items-center">
              <div class="stat-icon bg-info-light">
                <i class="ti ti-phone-call text-info"></i>
              </div>
              <div class="ms-3">
                <h6 class="mb-1">Calls Made</h6>
                <h4 class="mb-0">4</h4>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-xl-3 pb-4">
        <div class="card stat-card">
          <div class="card-body">
            <div class="d-flex align-items-center">
              <div class="stat-icon bg-warning-light">
                <i class="ti ti-chart-bar text-warning"></i>
              </div>
              <div class="ms-3">
                <h6 class="mb-1">Conversion</h6>
                <h4 class="mb-0">25%</h4>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- [ Stats Cards ] end -->
      <!-- [ Today's Target ] start -->
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <div class="d-flex align-items-center">
                 <i class="ti ti-target font-20"></i>
                 <h5 class="ms-2">  Today's Target</h5>
            </div> 
        
          </div>
          <div class="card-body">
            <div class="d-flex justify-content-between mb-3">
              <div>
                <h6 class="mb-1">Calls</h6>
                <h4 class="mb-0">4/50</h4>
              </div>
              <div class="text-end">
                <p class="mb-1">Remaining</p>
                <h4 class="mb-0">46</h4>
              </div>
            </div>
            <div class="progress" style="height: 10px;">
              <div class="progress-bar bg-primary" role="progressbar" style="width: 8%" aria-valuenow="8" aria-valuemin="0" aria-valuemax="100"></div>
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


 










<?php echo $__env->make('layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Ziucrm (1)\resources\views/layout/pages/dashboard.blade.php ENDPATH**/ ?>