<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <title>{{ $title }}</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">

        <!-- Google Web Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link
            href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Inter:wght@600&family=Lobster+Two:wght@700&display=swap"
            rel="stylesheet">

        <!-- Icon Font Stylesheet -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

        <!-- Libraries Stylesheet -->
        <link href="/lib/animate/animate.min.css" rel="stylesheet">
        <link href="/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

        <!-- Customized Bootstrap Stylesheet -->
        <link href="/css/bootstrap.min.css" rel="stylesheet">

        <!-- Template Stylesheet -->
        <link href="/css/style.css" rel="stylesheet">
        @stack('css')
    </head>

    <body>
        <div class="container-xxl bg-white p-0">
            <!-- Spinner Start -->
            <div id="spinner"
                class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
                <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                    <span class="sr-only">Loading...</span>
                </div>
            </div>
            <!-- Spinner End -->


            <!-- Navbar Start -->
            <nav class="navbar navbar-expand-lg bg-white navbar-light sticky-top px-4 px-lg-5 py-lg-0">
                <a href="/" class="navbar-brand">
                    <h1 class="m-0 text-primary"><i class="fa fa-book-reader me-3"></i>Kider</h1>
                </a>
                <button type="button" class="navbar-toggler" data-bs-toggle="collapse"
                    data-bs-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav mx-auto">
                        <a href="{{ route('admin.statistics') }}"
                            class="nav-item nav-link {{ $title == 'Statistics' ? 'active' : '' }}">Statistics</a>
                        <a href="{{ route('admin.mainTables') }}"
                            class="nav-item nav-link {{ $title == 'MainTebles' ? 'active' : '' }}">Main
                            Tables</a>
                        <a href="{{ route('admin.assessment') }}"
                            class="nav-item nav-link {{ $title == 'Child-Assessment' ? 'active' : '' }}">Child
                            Assessment</a>
                        <a href="{{ route('admin.programs') }}"
                            class="nav-item nav-link {{ $title == 'Programs' ? 'active' : '' }}">Children's Programs</a>
                        <a href="{{ route('admin.courses') }}"
                            class="nav-item nav-link {{ $title == 'Courses' ? 'active' : '' }}">Courses</a>
                        <a href="{{ route('admin.messages') }}"
                            class="nav-item nav-link {{ $title == 'Messages' ? 'active' : '' }}">Messages</a>
                    </div>
                    @auth
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <a class="btn btn-dark rounded-pill px-3 d-lg-block me-2"
                                onclick="event.preventDefault();this.closest('form').submit();">Logout</a>
                        </form>
                    @endauth
                </div>
            </nav>
            <!-- Navbar End -->

            @yield('content')

            <!-- Footer Start -->
            <div class="container-fluid bg-dark text-white-50 footer mt-5 wow fadeIn" data-wow-delay="0.1s">
                <div class="container">
                    <div class="copyright">
                        <div class="d-flex justify-content-center">
                            &copy; <a class="border-bottom" href="/">Kinder</a>, All Right Reserved.
                        </div>
                    </div>
                </div>
            </div>
            <!-- Footer End -->


            <!-- Back to Top -->
            <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i
                    class="bi bi-arrow-up"></i></a>
        </div>

        <!-- JavaScript Libraries -->
        <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="/lib/wow/wow.min.js"></script>
        <script src="/lib/easing/easing.min.js"></script>
        <script src="/lib/waypoints/waypoints.min.js"></script>
        <script src="/lib/owlcarousel/owl.carousel.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        @if ($errors->any())
            <script>
                Swal.fire({
                    position: "top",
                    icon: "error",
                    html: `
                     @foreach ($errors->all() as $error)
                        <p class="p-0 m-0">{{ $error }}</p>
                    @endforeach
                    `,
                    showConfirmButton: false,
                    timer: 1500
                });
            </script>
        @endif
        @if (session()->has('msg'))
            <script>
                Swal.fire({
                    position: "top",
                    // icon: "success",
                    text: "{{ session('msg') }}",
                    showConfirmButton: false,
                    timer: 1500
                });
            </script>
        @endif

        <!-- Template Javascript -->
        <script src="/js/main.js"></script>
        @stack('js')
    </body>

</html>
