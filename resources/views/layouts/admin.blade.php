
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ config ('app.name') }}</title>
  {{-- csrf token --}}
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="shortcut icon" type="image/png" href="{{ asset('template') }}/assets/images/logos/favicon.png" />
  <link rel="stylesheet" href="{{ asset('template') }}/assets/css/styles.min.css" />
  @vite(['resources/sass/style.css','resources/js/app.js'])
</head>
<style>
    /* Mengimport Font Poppins  */
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap');

    .modern-sidebar {
        font-family: 'Poppins', sans-serif !important;
        background: #ffffff !important;
        border-right: 1px solid rgba(0, 0, 0, 0.06) !important;
        box-shadow: 4px 0 24px rgba(0, 0, 0, 0.02) !important;
    }

    /* Container Brand Logo / Header Sidebar */
    .brand-logo-container {
        padding: 24px 20px;
        border-bottom: 1px solid rgba(0, 0, 0, 0.04);
    }

    .brand-link {
        text-decoration: none !important;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* Kotak Ikon Estetik di Samping Tulisan FLAVORITY */
    .brand-icon-box {
        background: linear-gradient(135deg, #5d87ff 0%, #3b62db 100%);
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(93, 135, 255, 0.25);
    }
    
    .brand-icon-box i {
        color: #ffffff !important;
        font-size: 1.2rem;
    }

    /* Teks Gradasi FLAVORITY */
    .brand-text {
        font-weight: 800 !important;
        font-size: 1.3rem !important;
        letter-spacing: 0.5px;
        margin: 0;
        background: linear-gradient(135deg, #2a3547 0%, #4b5563 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    /* Titik Dot (.) Biru di Akhir Teks */
    .brand-text span {
        color: #5d87ff;
        -webkit-text-fill-color: initial;
    }

    /* Tombol Silang (X) di Mobile */
    .mobile-close-btn {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background-color: #f4f6fa;
        color: #5a6a85;
        transition: all 0.2s ease;
    }

    .mobile-close-btn:hover {
        background-color: #fde8e8;
        color: #fa896b;
    }

    .mobile-close-btn i {
        font-size: 1rem;
    }

    /* Spacing Area Menu */
    .sidebar-nav-wrapper {
        padding: 15px 0;
    }
    .toggle .top_line{
      top: 30%;
      left: 50%;
      transform: translate(-50%, -50%);
    }
    .toggle .middle_line{
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
    }
    .toggle .bottom_line{
      top: 30%;
      left: 50%;
      transform: translate(-50%, -50%);
    }
    @media (min-width: 1200px) {
        /* Ketika class 'mini-sidebar' aktif pada wrapper */
        .page-wrapper.mini-sidebar .left-sidebar {
            left: -270px; /* Sembunyikan sidebar ke kiri */
            transition: all 0.3s ease;
        }
        .page-wrapper.mini-sidebar .body-wrapper {
            margin-left: 0 !important; /* Lebarkan konten utama */
            transition: all 0.3s ease;
        }
        /* Transisi halus saat membuka kembali */
        .page-wrapper .left-sidebar, .page-wrapper .body-wrapper {
            transition: all 0.3s ease;
        }
    }
</style>

<body>
  @include('sweetalert::alert')

  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">
    <!-- Sidebar Start -->
   <aside class="left-sidebar modern-sidebar">
  <!-- Sidebar scroll-->
  <div class="sidebar-content">
    
    <!-- Brand Header -->
    <div class="brand-logo-container d-flex align-items-center justify-content-between">
      <a href="/dashboard" class="brand-link d-flex align-items-center gap-2">
        <!-- Ikon opsional untuk mempermanis brand -->
        <div class="brand-icon-box">
          <i class="ti ti-tools-kitchen-2fs-6 text-white"></i>
        </div>
        <h4 class="brand-text m-0">FLAVORITY</h4>
        
      </a>
   
      
      <!-- Mobile Close Button -->
      <div class="close-btn d-xl-none d-block sidebartoggler mobile-close-btn" id="sidebarCollapse">
        <i class="ti ti-x"></i>
      </div>
    </div>

    <!-- Sidebar navigation-->
    <div class="sidebar-nav-wrapper">
       <x-sidebar/>
    </div>
    <!-- End Sidebar navigation -->

  </div>
  <!-- End Sidebar scroll-->
</aside>
    <!--  Sidebar End -->
    <!--  Main wrapper -->
    <div class="body-wrapper">
      <!--  Header Start -->
      <header class="app-header">
        <nav class="navbar navbar-expand-lg navbar-light">
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link sidebartoggler nav-icon-hover" id="headerCollapse" href="javascript:void(0)">
                <i class="ti ti-menu-2" style="font-size: 1.5rem;"></i>
              </a>
            </li>
          </ul>
          
          <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
            <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
              <li class="nav-item dropdown">
                <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown"
                  aria-expanded="false">
                  <img src="{{ asset('template') }}/assets/images/profile/user-1.jpg" alt="" width="35" height="35" class="rounded-circle">
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
                  <div class="message-body">
                    <a href="javascript:void(0)" class="d-flex align-items-center gap-2 dropdown-item">
                      <i class="ti ti-user fs-6"></i>
                      <p class="mb-0 fs-3">My Profile</p>
                    </a>
                    <a href="javascript:void(0)" class="d-flex align-items-center gap-2 dropdown-item">
                      <i class="ti ti-mail fs-6"></i>
                      <p class="mb-0 fs-3">My Account</p>
                    </a>
                    <a href="javascript:void(0)" class="d-flex align-items-center gap-2 dropdown-item">
                      <i class="ti ti-list-check fs-6"></i>
                      <p class="mb-0 fs-3">My Task</p>
                    </a>
                    <div>
                      <form action="{{ route('logout') }}" method="POST" style="display: block; width: 100%;">
                        @csrf
                        <button type="submit"  class="btn btn-outline-primary mx-3 mt-2 d-block">Logout</button>
                      </form>
                    </div>
                  </div>
                </div>
              </li>
            </ul>
          </div>
        </nav>
      </header>
      <!--  Header End -->
      <div class="" style="padding: 5rem">
       @yield('content')
      </div>
    </div>
  </div>
  <script src="{{ asset('template') }}/assets/libs/jquery/dist/jquery.min.js"></script>
  <script src="{{ asset('template') }}/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('template') }}/assets/js/sidebarmenu.js"></script>
  <script src="{{ asset('template') }}/assets/js/app.min.js"></script>
  <script src="{{ asset('template') }}/assets/libs/simplebar/dist/simplebar.js"></script>
  <script>
    $(function () {
      $("#headerCollapse").on("click", function () {
        // Jika ukuran layar di bawah 1199px (Mobile/Tablet)
        if ($(window).width() < 1200) {
          $("#main-wrapper").toggleClass("show-sidebar");
        } else { 
          // Jika ukuran layar desktop (Layar Besar)
          $("#main-wrapper").toggleClass("mini-sidebar");
        }
      });

      // Tombol silang (X) di mobile untuk menutup kembali
      $("#sidebarCollapse").on("click", function () {
        $("#main-wrapper").removeClass("show-sidebar");
      });
    });
  </script>
  @stack('js')
</body>

</html>
