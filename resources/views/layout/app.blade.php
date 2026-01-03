<!doctype html>
<html lang="en">
  <!-- [Head] start -->
  @include('layout.components.head')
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
    @include('layout.components.sidebar')
    <!-- [ Sidebar Menu ] end -->

    <!-- [ Header Topbar ] start -->
    @include('layout.components.header')
    <!-- [ Header Topbar ] end -->

    <!-- [ Main Content ] start -->
    <div class="pc-container">
      <div class="pc-content">
        @yield('content')
      </div>
    </div>
    <!-- [ Main Content ] end -->

    <!-- Footer -->
    @include('layout.components.footer')
    
    <!-- Required Js -->
    @include('layout.components.scripts')
  </body>
  <!-- [Body] end -->
</html>