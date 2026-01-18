<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <title>Kider Platfrom</title>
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
                        <a href="/" class="nav-item nav-link">Home</a>
                        <a href="/#About-Us" class="nav-item nav-link">About Us</a>
                        <a href="{{ route('assessment') }}" class="nav-item nav-link">Child Assessment</a>
                        <a href="{{ route('programs') }}" class="nav-item nav-link">Children's Programs</a>
                        <a href="{{ route('courses') }}" class="nav-item nav-link">Courses</a>
                        <a href="/#Contact-Us" class="nav-item nav-link">Contact Us</a>
                    </div>
                    @auth
                        <a href="{{ route('profile') }}"
                            class="btn btn-dark rounded-pill px-3 d-none d-lg-block me-2">Profile
                            <i class="fa fa-user ms-3"></i>
                        </a>
                        <form action="{{ route('logout') }}" method="post">
                            @csrf
                            <button class="btn btn-primary rounded-pill px-3 d-none d-lg-block">
                                <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-dark rounded-pill px-3 d-none d-lg-block me-2">Login
                            <i class="fa fa-user ms-3"></i>
                        </a>
                        <a href="/#Join-Us" class="btn btn-primary rounded-pill px-3 d-none d-lg-block">Join Us<i
                                class="fa fa-arrow-right ms-3"></i></a>
                    @endauth
                </div>
            </nav>
            <!-- Navbar End -->

            @yield('content')

            <!-- Footer Start -->
            <div class="container-fluid bg-dark text-white-50 footer mt-5 wow fadeIn" data-wow-delay="0.1s">
                <div class="container">
                    <div class="copyright">
                        <div class="row">
                            <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                                &copy; <a class="border-bottom" href="/">Kinder</a>, All Right Reserved.
                            </div>
                            <div class="col-md-6 text-center text-md-end">
                                <div class="footer-menu">
                                    <a href="">Home</a>
                                    <a href="">Cookies</a>
                                    <a href="">Help</a>
                                    <a href="">FQAs</a>
                                </div>
                            </div>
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
        @if (session()->has('err'))
            <script>
                Swal.fire({
                    position: "top",
                    icon: "error",
                    text: "{{ session('err') }}",
                    showConfirmButton: true,
                    // timer: 1800
                });
            </script>
        @endif

        <!-- Template Javascript -->
        <script src="/js/main.js"></script>

        <script>
            function favProgram(id) {
                $.ajax({
                    url: "/addProgramToFav/" + id,
                    type: "GET",
                    success: function(response) {
                        Swal.fire({
                            position: "top",
                            html: "<div class='text-success'><i class='fa fa-check-circle fa-lg mx-4'></i>Program Added To Cart</div>",
                            showConfirmButton: false,
                            timer: 1500
                        });
                    },
                    error: function(xhr) {
                        Swal.fire({
                            position: "top",
                            html: "<div class='text-danger'><i class='	fas fa-exclamation-circle fa-lg mx-4'></i>Feild</div>",
                            showConfirmButton: false,
                            timer: 1500
                        });
                    }
                });
            }
        </script>
        @stack('js')
    </body>

</html>
