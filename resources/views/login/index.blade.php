<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>{{ 'PMB | Ma\'had Aly TBS Kudus' }}</title>
    <meta name="description" content="Website Resmi Desa Muryolobo">
    <meta name="keywords" content="Desa Muryolobo, Profil Desa, Lembaga Desa, Blog Desa, Kontak Desa">

    <!-- Favicons -->
    <link href="{{ asset("img/logo-ma'had-aly.png") }}" rel="icon">
    <link href="{{ asset("img/logo-ma'had-aly.png") }}" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">


    <!-- Vendor CSS Files -->
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="{{ asset('css/main.css') }}" rel="stylesheet">

    <style>
    .image-about {
        overflow: hidden;
        position: relative;
        padding: 0;
    }

    .image-about img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }


    .a-blog-all {
        margin-top: 20px
    }

    .color-success {
        color: #1cc88a;
    }

    .background-success {
        background-color: #1cc88a !important;
    }

    .btn-daftar {
        margin-top: 10px;
        font-size: 20px;
        background-color: #1cc88a !important;
        color: white;
        padding: 10px 20px;
        border-radius: 25px;
        box-shadow: 5px 5px 5px rgba(0, 0, 0, 0.24);
        transition: transform 0.2s ease-in-out;
    }

    .btn-daftar:hover {
        color: white;
        transform: scale(1.05);
    }

    .judul-web-mini {
        display: none
    }

    .judul-web-big h1,
    .judul-web-mini h1 {
        font-size: 20px !important;
        line-height: 20px
    }

    .judul-web-big h6,
    .judul-web-mini h6 {
        font-size: 14px !important;
        margin: 0
    }



    @media (max-width: 550px) {
        .judul-web-big {
            display: none
        }

        .judul-web-mini {
            display: block
        }


    }

    .daftar-con form {
        border-radius: 8px
    }

    .daftar-con input,
    .daftar-con select,
    .daftar-con textarea {
        padding: 7px 10px !important;
        border-radius: 6px !important;
        margin-bottom: 10px !important;
        font-size: 14px !important;
    }

    .daftar-con input:focus,
    .daftar-con select:focus {
        border-color: #1cc88a;
        box-shadow: none
    }

    .daftar-con label {
        font-size: 14px;
        font-weight: 500;
    }

    .daftar-con .validate-span {

        margin-top: -5px;
        margin-bottom: 10px;
        display: block
    }

    .daftar-con .validate-span p {
        display: block;
        font-size: 12px;
        color: rgb(75, 75, 75);
        font-weight: 400;
        line-height: 20px;
        margin: 0
    }



    .bag-form {
        margin-bottom: 15px
    }

    .bag-form h1 {
        background-color: #1cc88a;
        color: white;
        font-size: 16px;
        padding: 7px 12px;
        width: max-content;
        border-start-start-radius: 6px;
        border-start-end-radius: 6px;
        margin-bottom: 0;

    }

    .bag-form .line {
        color: #1cc88a;
        border-bottom: 1px solid #1cc88a
    }


    .daftar-con .daftar-submit button,
    .daftar-con .daftar-submit a {
        border-radius: 8px !important;
        padding: 10px 30px;
        font-weight: 500;
    }

    .daftar-con .daftar-submit a {
        background-color: #e4e4e4;
        color: rgb(122, 122, 122);
        margin-right: 7px
    }

    .daftar-con .daftar-submit a:hover {
        background-color: #f0f0f0;
        color: rgb(122, 122, 122);
        margin-right: 7px
    }
    </style>
</head>

<body class="index-page">

    <header id="header" class="header sticky-top">
        <!-- topbar -->
        <div class="topbar d-flex align-items-center background-success">
            <div class="container d-flex justify-content-between justify-content-md-between">
                <div class="contact-info d-flex align-items-center">
                    <i class="bi bi-envelope d-flex align-items-center"><a
                            href="mailto:desamuryolobo@example.com">mahadaly@gmail.com</a></i>
                    <!-- <i class="bi bi-phone d-flex align-items-center ms-4"><span>+6288200351573</span></i> -->
                </div>
                <div class="social-links d-none d-md-flex align-items-center">
                    <a href="#" class="twitter"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>
        </div>
        <!-- End Top Bar -->

        <div class="branding d-flex align-items-center">

            <div class="container position-relative d-flex align-items-center justify-content-between">
                <a href="/" class="logo d-flex align-items-center">
                    <img src="{{ asset('img/logo-ma\'had-aly.png') }}" alt="">
                    <div class="judul-web-big">
                        <h1>Penerimaan Mahasantri Baru</h1>
                        <h6>{{ "Ma'had Aly TBS Kudus" }}</h6>
                    </div>
                    <div class="judul-web-mini">
                        <h1>PMB</h1>
                        <h6>{{ "Ma'had Aly TBS Kudus" }}</h6>
                    </div>
                </a>
            </div>

        </div>

    </header>

    <main class="container my-4 px-4">
        <!-- Card Login -->
        <div class="row justify-content-center">
            <div class="card border-0 shadow-lg col-12 col-sm-10 col-md-8 col-lg-6 col-xl-4 mt-4 mb-4">
                <div class="card-body p-4 my-4">
                    <div class="text-center">
                        <img src="img/logo-ma'had-aly.png" alt="Logo" style="max-width: 100px" class="mb-3">
                        <h1 class="h5 text-gray-900 mb-4">Login Admin</h1>
                    </div>

                    @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Success!</strong> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif
                    @if (session('session_expired'))
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <strong>Perhatian!</strong> {{ session('session_expired') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif
                    @if (session('loginError'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="font-size: 14px;">
                        <strong>Error!</strong> {{ session('loginError') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif

                    <form action="/login" method="post" class="user p-2">
                        @csrf
                        <div class="mb-3">
                            <input type="text" name="username"
                                class="form-control @error('username') is-invalid @enderror"
                                placeholder="Enter Username..." required>
                            @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                        </div>
                        <hr>
                        <button type="submit" class="btn btn-success w-100">Login</button>
                    </form>
                </div>
            </div>
        </div>
    </main>



    <footer id="footer" class="footer">


        <div class="container copyright text-center mt-4">
            <p>© <span>Copyright</span> <strong class="px-1 sitename">{{ "Ma'had Aly TBS Kudus" }}</strong> <span>All
                    Rights
                    Reserved</span></p>
        </div>
    </footer>


    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Vendor JS Files -->
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    {{--  <script src="{{ asset('vendor/php-email-form/validate.js') }}"></script> --}}
    <script src="{{ asset('vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('vendor/glightbox/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('vendor/waypoints/noframework.waypoints.js') }}"></script>
    <script src="{{ asset('vendor/purecounter/purecounter_vanilla.js') }}"></script>
    <script src="{{ asset('vendor/swiper/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('vendor/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>

    <!-- Main JS File -->
    <script src="{{ asset('js/main.js') }}"></script>

</body>

</html>

{{--  <div>
    <div class="loading">Loading</div>
    <div class="error-message"></div>
    <div class="sent-message">Pesan Anda telah terkirim. Terima kasih!</div>

    <button type="submit">Daftar</button>
</div>  --}}