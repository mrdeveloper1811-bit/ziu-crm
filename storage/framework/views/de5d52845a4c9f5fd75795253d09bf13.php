<!doctype html>
<html lang="en">
  <!-- [Head] start -->
  <?php echo $__env->make('layout.components.head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <!-- [Head] end -->
  <!-- [Body] Start -->
  <body>
    <!-- [ Pre-loader ] start -->
    <div class="loader-bg">
      <div class="loader-track">
        <div class="loader-fill"></div>
      </div>
    </div>
    <!-- [ Pre-loader ] End -->

    <!-- [ Sidebar Menu ] start -->
    <?php echo $__env->make('layout.components.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <!-- [ Sidebar Menu ] end -->

    <!-- [ Header Topbar ] start -->
    <?php echo $__env->make('layout.components.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <!-- [ Header Topbar ] end -->

    <!-- [ Main Content ] start -->
    <div class="pc-container">
      <div class="pc-content">
        <?php echo $__env->yieldContent('content'); ?>
      </div>
    </div>
    <!-- [ Main Content ] end -->

    <!-- Footer -->
    <?php echo $__env->make('layout.components.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    
    <!-- Required Js -->
    <?php echo $__env->make('layout.components.scripts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  </body>
  <!-- [Body] end -->
</html><?php /**PATH C:\xampp\htdocs\Ziucrm (1)\resources\views/layout/app.blade.php ENDPATH**/ ?>