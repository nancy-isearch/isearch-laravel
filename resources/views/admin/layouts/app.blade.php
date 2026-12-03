<!DOCTYPE html>
<html lang="en">

  <head>
      <meta charset="UTF-8" />
      <meta http-equiv="X-UA-Compatible" content="IE=edge" />
      <meta name="viewport" content="width=device-width, initial-scale=1.0" />
      <meta name="csrf-token" content="{{ csrf_token() }}">
      <link rel="shortcut icon" href="{{ asset('assets/frontend/svg/favIcon.svg') }}" type="image/svg+xml" />
      <title>Isearch Solutions | CRM</title>

      <!-- ========== All CSS files linkup ========= -->
      <link rel="stylesheet" href="{{ asset('assets/admin/css/bootstrap.min.css') }}" />
      <link rel="stylesheet" href="{{ asset('assets/admin/css/lineicons.css') }}" />
      <link rel="stylesheet" href="{{ asset('assets/admin/css/materialdesignicons.min.css') }}" />
      <link rel="stylesheet" href="{{ asset('assets/admin/css/fullcalendar.css') }}" />
      <link rel="stylesheet" href="{{ asset('assets/admin/css/main.css') }}" />
      <link rel="stylesheet" href="{{ asset('assets/admin/css/new-dashboard.css') }}" />

      <!-- jQuery -->
      <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
      <!-- DataTables -->
      <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
      <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
      <!-- Select2 & DateRangePicker -->
      <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/css/select2.min.css" rel="stylesheet" />
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css" />
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/themes/default.min.css" />
      <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/js/select2.min.js"></script>

      <!-- Common Admin Shell, Table & Form Styles (loaded last to override vendor defaults) -->
      <link rel="stylesheet" href="{{ url('assets/admin/css/admin-shell.css') }}?v={{ @filemtime(public_path('assets/admin/css/admin-shell.css')) ?: '20261127' }}" />
      <link rel="stylesheet" href="{{ url('assets/admin/css/admin-table.css') }}?v={{ @filemtime(public_path('assets/admin/css/admin-table.css')) ?: '20261127' }}" />
      <link rel="stylesheet" href="{{ url('assets/admin/css/admin-form.css') }}?v={{ @filemtime(public_path('assets/admin/css/admin-form.css')) ?: '20261127' }}" />
      @stack('styles')
  </head>

  <body>
      <!-- ======== Preloader =========== -->
      <div id="preloader" aria-hidden="true">
          <div class="isearch-loader">
              <div class="isearch-loader__ring">
                  <span class="isearch-loader__brand">iS</span>
              </div>
              <span class="isearch-loader__text">Loading workspace...</span>
          </div>
      </div>
      <script>
          (function () {
              var p = document.getElementById('preloader');
              if (!p) return;
              var hide = function () { p.style.display = 'none'; };
              if (document.readyState === 'complete') { hide(); }
              else { window.addEventListener('load', function () { setTimeout(hide, 280); }); }
              setTimeout(hide, 2500);
          })();
      </script>
      <!-- ======== Preloader =========== -->
      @auth
          <!-- ======== sidebar-nav start =========== -->
          @include('admin.components.sidebar')
          <!-- ======== sidebar-nav end =========== -->
      @endauth
      <!-- ======== main-wrapper start =========== -->
      <main class="main-wrapper @guest main-wrapper--guest @endguest">
          @auth
              <!-- ========== header start ========== -->
              @include('admin.components.header')
              <!-- ========== header end ========== -->
          @endauth
          <!-- ========== section start ========== -->
          @yield('content')
          <!-- ========== section end ========== -->
      </main>
      <!-- ======== main-wrapper end =========== -->

      <!-- ========= All Javascript files linkup ======== -->
      <script src="{{ asset('assets/admin/js/bootstrap.bundle.min.js') }}"></script>
      <script src="{{ asset('assets/admin/js/dynamic-pie-chart.js') }}"></script>
      <script src="{{ asset('assets/admin/js/moment.min.js') }}"></script>
      <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
      <script src="{{ asset('assets/admin/js/polyfill.js') }}"></script>
      <script src="https://unpkg.com/lucide@0.469.0/dist/umd/lucide.min.js"></script>
      <script>window.ADMIN_ICONS = @json(config('icons', []));</script>
      <script src="{{ url('assets/admin/js/admin-shell.js') }}?v={{ @filemtime(public_path('assets/admin/js/admin-shell.js')) ?: '20261127' }}"></script>
      <script src="{{ url('assets/admin/js/admin-table.js') }}?v={{ @filemtime(public_path('assets/admin/js/admin-table.js')) ?: '20261127' }}"></script>
      <script src="{{ url('assets/admin/js/admin-form.js') }}?v={{ @filemtime(public_path('assets/admin/js/admin-form.js')) ?: '20261127' }}"></script>
          <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
      <script src="https://cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js"></script>
          <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
          <script src="{{ asset('admin/js/repeater.js') }}"></script>

          @stack('scripts')
  </body>

</html>
