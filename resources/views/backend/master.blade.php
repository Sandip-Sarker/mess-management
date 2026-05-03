<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Purple Admin')</title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="{{ asset('backend/assets/vendors/mdi/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/vendors/ti-icons/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/vendors/font-awesome/css/font-awesome.min.css') }}">
    <!-- endinject -->
    <!-- Plugin css for this page -->
    <link rel="stylesheet" href="{{ asset('backend/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css') }}">
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <!-- endinject -->
    <!-- Layout styles -->
    <link rel="stylesheet" href="{{ asset('backend/assets/css/style.css') }}">
    <!-- End layout styles -->
    <link rel="shortcut icon" href="{{ asset('backend/assets/images/favicon.png') }}" />
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <!-- Dropify -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.min.css">
    <!-- Toastr -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    @yield('styles')
    <style>
    /* ====================================================
       GLOBAL MESS MANAGEMENT DESIGN SYSTEM
    ==================================================== */
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

    body, .navbar, .sidebar { font-family: 'Inter', sans-serif !important; }

    /* --- Page Header --- */
    .mess-page-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 16px;
        padding: 26px 32px;
        margin-bottom: 28px;
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
    }
    .mess-page-header::before {
        content: ''; position: absolute;
        right: -50px; top: -50px;
        width: 220px; height: 220px;
        background: rgba(255,255,255,0.06);
        border-radius: 50%;
    }
    .mess-page-header::after {
        content: ''; position: absolute;
        right: 80px; bottom: -70px;
        width: 150px; height: 150px;
        background: rgba(255,255,255,0.04);
        border-radius: 50%;
    }
    .mess-page-header h3 {
        color: #fff; font-size: 1.45rem; font-weight: 700; margin: 0;
        display: flex; align-items: center; gap: 10px;
    }
    .mess-page-header p { color: rgba(255,255,255,0.75); margin: 4px 0 0; font-size: 0.88rem; }
    .header-icon-box {
        width: 48px; height: 48px; border-radius: 12px;
        background: rgba(255,255,255,0.2);
        display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem; color: #fff;
    }

    /* --- Premium Cards --- */
    .mess-card {
        border: none !important;
        border-radius: 20px !important;
        box-shadow: 0 4px 24px rgba(0,0,0,0.07) !important;
        transition: box-shadow 0.3s, transform 0.3s !important;
        overflow: hidden;
    }
    .mess-card:hover {
        box-shadow: 0 12px 40px rgba(102,126,234,0.18) !important;
        transform: translateY(-3px);
    }
    .mess-card .card-body { padding: 28px !important; }
    .mess-card .card-title {
        font-weight: 700; font-size: 1.1rem;
        color: #2d3748; margin-bottom: 0;
        display: flex; align-items: center; gap: 8px;
    }

    /* --- Add Button --- */
    .btn-add-new {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: #fff; border: none;
        border-radius: 30px;
        padding: 9px 22px;
        font-size: 0.88rem;
        font-weight: 600;
        display: inline-flex; align-items: center; gap: 6px;
        transition: all 0.25s;
        box-shadow: 0 4px 15px rgba(102,126,234,0.4);
    }
    .btn-add-new:hover { color: #fff; transform: translateY(-2px); box-shadow: 0 8px 25px rgba(102,126,234,0.5); }

    /* --- DataTable --- */
    .dataTables_wrapper .dataTables_filter input {
        border-radius: 30px !important;
        border: 1px solid #e2e8f0 !important;
        padding: 6px 16px !important;
        font-size: 0.88rem;
    }
    .dataTables_wrapper .dataTables_length select {
        border-radius: 8px !important;
        border: 1px solid #e2e8f0 !important;
        padding: 4px 8px !important;
    }
    table.dataTable thead th {
        background: #f8f9fc !important;
        color: #718096 !important;
        font-size: 0.75rem !important;
        font-weight: 700 !important;
        letter-spacing: 0.05em !important;
        text-transform: uppercase !important;
        border-bottom: 2px solid #e9ecef !important;
        padding: 12px 16px !important;
    }
    table.dataTable tbody td {
        padding: 12px 16px !important;
        vertical-align: middle !important;
        font-size: 0.88rem;
        color: #4a5568;
        border-bottom: 1px solid #f4f6f9 !important;
    }
    table.dataTable tbody tr:hover { background: #f8f9ff !important; }
    table.dataTable { border-radius: 12px; overflow: hidden; }

    /* --- Action Buttons --- */
    .btn-action {
        width: 32px; height: 32px; border-radius: 8px;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 0.95rem; border: none; transition: all 0.2s;
        cursor: pointer;
    }
    .btn-action.view   { background: #e3f9ff; color: #11cdef; }
    .btn-action.edit   { background: #e8f4fd; color: #3b82f6; }
    .btn-action.delete { background: #fff0f0; color: #f5365c; }
    .btn-action:hover  { transform: scale(1.15); }

    /* --- Modal --- */
    .modal-content { border-radius: 20px !important; border: none !important; box-shadow: 0 20px 60px rgba(0,0,0,0.15) !important; }
    .modal-header {
        background: linear-gradient(135deg, #667eea, #764ba2) !important;
        border-radius: 20px 20px 0 0 !important;
        padding: 20px 28px !important;
    }
    .modal-header .modal-title { color: #fff !important; font-weight: 700; font-size: 1.05rem; }
    .modal-header .btn-close { filter: brightness(0) invert(1) !important; }
    .modal-body { padding: 28px !important; }
    .modal .form-label { font-weight: 600; font-size: 0.82rem; color: #718096; text-transform: uppercase; letter-spacing: 0.04em; }
    .modal .form-control, .modal .form-select {
        border-radius: 10px !important;
        border: 1.5px solid #e2e8f0 !important;
        padding: 10px 14px !important;
        font-size: 0.9rem;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .modal .form-control:focus, .modal .form-select:focus {
        border-color: #b66dff !important;
        box-shadow: 0 0 0 3px rgba(182,109,255,0.15) !important;
    }
    .btn-save {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: #fff; border: none;
        border-radius: 10px; padding: 11px 28px;
        font-weight: 600; font-size: 0.9rem;
        transition: all 0.25s; box-shadow: 0 4px 15px rgba(102,126,234,0.4);
    }
    .btn-save:hover { color: #fff; transform: translateY(-1px); }

    /* --- Stat Cards --- */
    .stat-card {
        border-radius: 18px !important; border: none !important;
        position: relative; overflow: hidden;
        padding: 24px !important;
        box-shadow: 0 8px 30px rgba(0,0,0,0.1) !important;
        transition: transform 0.3s, box-shadow 0.3s;
    }
    .stat-card:hover { transform: translateY(-5px); box-shadow: 0 16px 45px rgba(0,0,0,0.15) !important; }
    .stat-card .stat-icon {
        width: 56px; height: 56px;
        border-radius: 14px;
        background: rgba(255,255,255,0.25);
        display: flex; align-items: center; justify-content: center;
        font-size: 1.7rem; color: #fff;
        margin-bottom: 16px;
    }
    .stat-card h2 { font-size: 2rem; font-weight: 800; color: #fff; margin: 0; }
    .stat-card p  { color: rgba(255,255,255,0.85); font-size: 0.88rem; margin: 4px 0 0; }
    .stat-card small { color: rgba(255,255,255,0.7); font-size: 0.78rem; }
    .stat-card.grad-danger  { background: linear-gradient(135deg, #f5365c, #f56036); }
    .stat-card.grad-info    { background: linear-gradient(135deg, #11cdef, #1171ef); }
    .stat-card.grad-success { background: linear-gradient(135deg, #2dce89, #2dcecc); }
    .stat-card.grad-primary { background: linear-gradient(135deg, #5e72e4, #825ee4); }
    .stat-card.grad-warning { background: linear-gradient(135deg, #fb6340, #fbb140); }

    /* --- Badges --- */
    .role-badge {
        padding: 5px 14px; border-radius: 30px;
        font-size: 0.75rem; font-weight: 700; letter-spacing: 0.03em;
    }
    .badge-admin   { background: #ffe9ec; color: #f5365c; }
    .badge-manager { background: #fff3ec; color: #fb6340; }
    .badge-member  { background: #e3f9ff; color: #11cdef; }

    /* --- Pagination --- */
    .dataTables_paginate .paginate_button.current,
    .dataTables_paginate .paginate_button.current:hover {
        background: linear-gradient(135deg, #667eea, #764ba2) !important;
        color: #fff !important; border-radius: 8px !important; border: none !important;
    }
    .dataTables_paginate .paginate_button:hover {
        background: #f0f0ff !important; color: #667eea !important;
        border-radius: 8px !important; border: none !important;
    }
    </style>
</head>
<body>
    <div class="container-scroller">
        {{-- <div class="row p-0 m-0 proBanner" id="proBanner">
            <div class="col-md-12 p-0 m-0">
                <div class="card-body card-body-padding d-flex align-items-center justify-content-between">
                    <div class="ps-lg-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <p class="mb-0 font-weight-medium me-3 buy-now-text">Free 24/7 customer support, updates, and more with this template!</p>
                            <a href="https://www.bootstrapdash.com/product/purple-bootstrap-admin-template/" target="_blank" class="btn me-2 buy-now-btn border-0">Buy Now</a>
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between">
                        <a href="https://www.bootstrapdash.com/product/purple-bootstrap-admin-template/"><i class="mdi mdi-home me-3 text-white"></i></a>
                        <button id="bannerClose" class="btn border-0 p-0">
                            <i class="mdi mdi-close text-white mr-0"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div> --}}

        <!-- partial:partials/_navbar.html -->
        @include('backend.partial.header')
        <!-- partial -->
        <div class="container-fluid page-body-wrapper">
            <!-- partial:partials/_sidebar.html -->
            @include('backend.partial.sidebar')
            <!-- partial -->
            <div class="main-panel">
                <div class="content-wrapper">
                    @yield('content')
                </div>
                <!-- content-wrapper ends -->
                <!-- partial:partials/_footer.html -->
                @include('backend.partial.footer')
                <!-- partial -->
            </div>
            <!-- main-panel ends -->
        </div>
    <!-- jQuery FIRST (CDN) — must load before everything else -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <!-- DataTables — attach to CDN jQuery before vendor bundle overwrites $ -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <!-- Dropify -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.min.js"></script>
    <!-- Toastr -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Axios -->
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    <!-- Save CDN jQuery reference before vendor bundle can overwrite it -->
    <script>
        window._jQueryCDN = window.jQuery;
    </script>

    <!-- plugins:js (vendor bundle contains its own jQuery — may overwrite $) -->
    <script src="{{ asset('backend/assets/vendors/js/vendor.bundle.base.js') }}"></script>
    <!-- Restore CDN jQuery so DataTables/Dropify plugins remain attached -->
    <script>
        window.jQuery = window.$ = window._jQueryCDN;
    </script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <script src="{{ asset('backend/assets/vendors/chart.js/chart.umd.js') }}"></script>
    <script src="{{ asset('backend/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="{{ asset('backend/assets/js/off-canvas.js') }}"></script>
    <script src="{{ asset('backend/assets/js/misc.js') }}"></script>
    <script src="{{ asset('backend/assets/js/settings.js') }}"></script>
    <script src="{{ asset('backend/assets/js/todolist.js') }}"></script>
    <script src="{{ asset('backend/assets/js/jquery.cookie.js') }}"></script>
    <!-- endinject -->
    <!-- Custom js for this page -->
    <script src="{{ asset('backend/assets/js/dashboard.js') }}"></script>
    <!-- End custom js for this page -->

    <!-- Global Axios Config & CSRF Setup -->
    <script>
        axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
        let token = document.querySelector('meta[name="csrf-token"]');
        if (token) {
            axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
        }
    </script>

    @yield('scripts')
</body>
</html>