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

                <nav id="navmenu" class="navmenu">
                    <ul>
                        <li><a href="#home" class="active">Home</a></li>
                        <li><a href="#about">Profil</a></li>
                        <li><a href="#persyaratan">Persyaratan</a></li>
                        <li><a href="#contact">Kontak</a></li>
                    </ul>
                    <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
                </nav>

            </div>

        </div>

    </header>

    <main class="main">

        <!-- Hero Section -->
        <section id="home" class="hero section dark-background">

            <div class="container">
                <div class="row gy-4">
                    <div class="col-lg-7 order-2 order-lg-1 d-flex flex-column justify-content-center"
                        data-aos="zoom-out ">
                        <h1>Selamat datang di pendaftaran Mahasantri </h1>
                        <h1><span>{{ "Ma'had Aly TBS Kudus" }} </span></h1>
                        <div class="d-flex mt-3">
                            <a href="/daftar" class="btn-daftar">Daftar Sekarang</a>

                        </div>
                    </div>
                </div>
            </div>

        </section><!-- /Hero Section -->

        <section id="about" class="about section light-background">
            <div class="container section-title" data-aos="fade-up">
                <h2>Profil</h2>
                <p><span>Visi & Misi</span> <span class="description-title">{{ "Ma'had Aly TBS Kudus" }}</span></p>
            </div>

            <div class="container">
                <div class="row gy-3">
                    <div class="col-lg-6 image-about" data-aos="fade-up" data-aos-delay="100"
                        style="background-color: salmon">
                        <img src="img/about.jpg" alt="" class="img-fluid">
                    </div>
                    <div class="col-lg-6 d-flex flex-column justify-content-center" data-aos="fade-up"
                        data-aos-delay="200">
                        <div class="about-content ps-0 ps-lg-3">
                            <h3>Visi Ma'had Aly TBS Kudus</h3>
                            <p class="fst-italic">
                                "Menjadi lembaga pendidikan tinggi pesantren yang unggul dalam kajian kitab kuning dan
                                menghasilkan kader ulama yang berintegritas."
                            </p>
                            <h3>Misi Ma'had Aly TBS Kudus</h3>
                            <ul>
                                <li>
                                    <i class="bi bi-book"></i>
                                    <div>
                                        <h4>Penguatan Kajian Kitab Kuning</h4>
                                        <p>Mengembangkan sistem pembelajaran berbasis kitab kuning yang komprehensif.
                                        </p>
                                    </div>
                                </li>
                                <li>
                                    <i class="bi bi-mortarboard"></i>
                                    <div>
                                        <h4>Pendidikan Kader Ulama</h4>
                                        <p>Mempersiapkan santri sebagai calon ulama yang berwawasan luas dan berakhlakul
                                            karimah.</p>
                                    </div>
                                </li>
                                <li>
                                    <i class="bi bi-globe"></i>
                                    <div>
                                        <h4>Kontribusi bagi Masyarakat</h4>
                                        <p>Mendorong peran aktif santri dalam membangun masyarakat berbasis nilai-nilai
                                            Islam.</p>
                                    </div>
                                </li>
                            </ul>
                        </div>

                    </div>
                </div>

            </div>

        </section>

        <!-- /end Profil Section -->

        <section id="persyaratan" class="persyaratan-section">
            <div class="container" data-aos="fade-up">
                <div class="section-title">
                    <h2>Persyaratan Pendaftaran</h2>
                    <p>Informasi penting bagi calon mahasantri <strong>Ma'had Aly TBS Kudus</strong></p>
                </div>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="bi bi-check2-circle icon"></i>
                                    <h5 class="card-title mb-0">Persyaratan Umum</h5>
                                </div>
                                <p>Calon pendaftar adalah <strong class="text-success">Laki-laki/Perempuan</strong> yang
                                    telah
                                    <strong class="text-success">lulus SMA/MA sederajat</strong>.
                                </p>
                                <p><strong class="text-success">Pemberkasan:</strong></p>
                                <ul>
                                    <li>6 lembar pas foto 3x4 berpeci/berkerudung</li>
                                    <li>3 lembar fotokopi KTP</li>
                                    <li>3 lembar fotokopi Kartu Keluarga</li>
                                    <li>3 lembar fotokopi Ijazah MA/SMA sederajat</li>
                                    <li>Membawa stopmap warna hijau</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="bi bi-cash-stack icon"></i>
                                    <h5 class="card-title mb-0">Biaya Administrasi</h5>
                                </div>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">Pendaftaran: <strong class="text-success">Rp.
                                            250.000</strong></li>
                                    <li class="list-group-item">Infaq Kemahasantrian: <strong class="text-success">Rp.
                                            100.000</strong></li>
                                    <li class="list-group-item">Uang Gedung (Non Alumni TBS): <strong
                                            class="text-success">Rp.
                                            750.000</strong></li>
                                    <li class="list-group-item">UKT Semester: <strong class="text-success">Rp.
                                            800.000</strong></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <section id="contact" class="contact section">
            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Kontak</h2>
                <p><span>Hubungi Kami</span> <span class="description-title">{{ "Ma'had Aly TBS Kudus" }}</span></p>
            </div>

            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row gy-4 align-items-stretch">
                    <!-- Info Kontak -->
                    <div class="col-lg-6">
                        <div class="info-wrap h-100 d-flex flex-column justify-content-center">
                            <!-- Alamat -->
                            <div class="info-item d-flex mb-4" data-aos="fade-up" data-aos-delay="200">
                                <i class="bi bi-geo-alt flex-shrink-0 text-success fs-4 me-3"></i>
                                <div>
                                    <h5 class="fw-bold">Alamat</h5>
                                    <p>Jl. KH. Turaichan Adjhuri, Pejaten, Kajeksan, Kec. Kota Kudus, Kabupaten Kudus,
                                        Jawa Tengah 59315, Indonesia</p>
                                </div>
                            </div>

                            <!-- Telepon -->
                            <div class="info-item d-flex mb-4" data-aos="fade-up" data-aos-delay="300">
                                <i class="bi bi-telephone flex-shrink-0 text-success fs-4 me-3"></i>
                                <div>
                                    <h5 class="fw-bold">Telepon</h5>
                                    <p>+62 813 1234 5678</p>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
                                <i class="bi bi-envelope flex-shrink-0 text-success fs-4 me-3"></i>
                                <div>
                                    <h5 class="fw-bold">Email</h5>
                                    <p>mahadalytbs@gmail.com</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Peta -->
                    <div class="col-lg-6">
                        <div class="h-100" data-aos="fade-up" data-aos-delay="500">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.7435323574027!2d110.83339677419106!3d-6.801023966514981!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e70c5a9e1e1b0a3%3A0xe21a11d0f4cc2589!2sMa&#39;had%20Aly%20TBS%20Kudus!5e0!3m2!1sid!2sus!4v1740625193280!5m2!1sid!2sus"
                                frameborder="0"
                                style="border:0; width: 100%; height: 100%; min-height: 270px; border-radius: 10px;"
                                allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </section>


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
    <script src="{{ asset('vendor/php-email-form/validate.js') }}"></script>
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