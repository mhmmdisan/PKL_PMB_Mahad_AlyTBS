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

                <nav id="navmenu" class="navmenu">
                    {{--  <ul>
                        <li><a href="/login">Login</a></li>
                    </ul>  --}}
                    <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
                </nav>

            </div>

        </div>

    </header>

    <main class="main">

        <!-- Kontak Section -->
        <section class="daftar-con contact section">
            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row">
                    <div class="col-lg-12">
                        <form action="/daftar" method="post" class="php-email-form" data-aos="fade-up"
                            data-aos-delay="200" enctype="multipart/form-data">
                            @csrf
                            <div class="row mt-3">
                                <div class="bag-form">
                                    <h1>BIODATA PRIBADI</h1>
                                    <div class="line"></div>
                                </div>
                                <div class="row m-0">
                                    <div class="col-md-4">
                                        <label for="nama_mhs">Nama <span class="text-danger">*</span></label>
                                        <input type="text" name="nama_mhs" id="nama_mhs"
                                            class="form-control @error('nama_mhs') is-invalid @enderror"
                                            value="{{ old('nama_mhs') }}" required>
                                        @error('nama_mhs')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="nik_mhs">NIK <span class="text-danger">*</span></label>
                                        <input type="text" name="nik_mhs" id="nik_mhs"
                                            class="form-control @error('nik_mhs') is-invalid @enderror"
                                            value="{{ old('nik_mhs') }}" required>
                                        @error('nik_mhs')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="tempat_lahir_mhs">Tempat Lahir <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="tempat_lahir_mhs" id="tempat_lahir_mhs"
                                            class="form-control @error('tempat_lahir_mhs') is-invalid @enderror"
                                            value="{{ old('tempat_lahir_mhs') }}" required>
                                        @error('tempat_lahir_mhs')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="tanggal_lahir_mhs">Tanggal Lahir <span
                                                class="text-danger">*</span></label>
                                        <input type="date" name="tanggal_lahir_mhs" id="tanggal_lahir_mhs"
                                            class="form-control @error('tanggal_lahir_mhs') is-invalid @enderror"
                                            value="{{ old('tanggal_lahir_mhs') }}" required>
                                        @error('tanggal_lahir_mhs')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="jenis_kelamin">Jenis Kelamin <span
                                                class="text-danger">*</span></label>
                                        <select name="jenis_kelamin" id="jenis_kelamin"
                                            class="form-control @error('jenis_kelamin') is-invalid @enderror" required>
                                            <option value="" disabled selected>Pilih Jenis Kelamin</option>
                                            <option value="Laki-laki"
                                                {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki
                                            </option>
                                            <option value="Perempuan"
                                                {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan
                                            </option>
                                        </select>
                                        @error('jenis_kelamin')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="status_pernikahan">Status Pernikahan <span
                                                class="text-danger">*</span></label>
                                        <select name="status_pernikahan" id="status_pernikahan"
                                            class="form-control @error('status_pernikahan') is-invalid @enderror"
                                            required>
                                            <option value="" disabled selected>Pilih Status Pernikahan</option>
                                            <option value="Belum Menikah"
                                                {{ old('status_pernikahan') == 'Belum Menikah' ? 'selected' : '' }}>
                                                Belum Menikah</option>
                                            <option value="Menikah"
                                                {{ old('status_pernikahan') == 'Menikah' ? 'selected' : '' }}>Menikah
                                            </option>
                                        </select>
                                        @error('status_pernikahan')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="alamat_mhs">Alamat <span class="text-danger">*</span></label>
                                        <textarea name="alamat_mhs" id="alamat_mhs" class="form-control @error('alamat_mhs') is-invalid @enderror" required>{{ old('alamat_mhs') }}</textarea>
                                        @error('alamat_mhs')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="dusun">Dusun</label>
                                        <input type="text" name="dusun" id="dusun"
                                            class="form-control @error('dusun') is-invalid @enderror"
                                            value="{{ old('dusun') }}">
                                        @error('dusun')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="desa">Desa <span class="text-danger">*</span></label>
                                        <input type="text" name="desa" id="desa"
                                            class="form-control @error('desa') is-invalid @enderror"
                                            value="{{ old('desa') }}" required>
                                        @error('desa')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="kecamatan">Kecamatan <span class="text-danger">*</span></label>
                                        <input type="text" name="kecamatan" id="kecamatan"
                                            class="form-control @error('kecamatan') is-invalid @enderror"
                                            value="{{ old('kecamatan') }}" required>
                                        @error('kecamatan')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="kabupaten">Kabupaten <span class="text-danger">*</span></label>
                                        <input type="text" name="kabupaten" id="kabupaten"
                                            class="form-control @error('kabupaten') is-invalid @enderror"
                                            value="{{ old('kabupaten') }}" required>
                                        @error('kabupaten')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="provinsi">Provinsi <span class="text-danger">*</span></label>
                                        <input type="text" name="provinsi" id="provinsi"
                                            class="form-control @error('provinsi') is-invalid @enderror"
                                            value="{{ old('provinsi') }}" required>
                                        @error('provinsi')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="nomer_hp_mhs">No HP <span class="text-danger">*</span></label>
                                        <input type="text" name="nomer_hp_mhs" id="nomer_hp_mhs"
                                            class="form-control @error('nomer_hp_mhs') is-invalid @enderror"
                                            value="{{ old('nomer_hp_mhs') }}" required>
                                        @error('nomer_hp_mhs')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="email_mhs">Email <span class="text-danger">*</span></label>
                                        <input type="email" name="email_mhs" id="email_mhs"
                                            class="form-control @error('email_mhs') is-invalid @enderror"
                                            value="{{ old('email_mhs') }}" required>
                                        @error('email_mhs')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="alumni_tbs">Alumni TBS <span class="text-danger">*</span></label>
                                        <select name="alumni_tbs" id="alumni_tbs"
                                            class="form-control @error('alumni_tbs') is-invalid @enderror" required>
                                            <option value="" disabled selected>Pilih Status Alumni</option>
                                            <option value="Alumni TBS"
                                                {{ old('alumni_tbs') == 'Alumni TBS' ? 'selected' : '' }}>Alumni TBS
                                            </option>
                                            <option value="Dari Luar TBS"
                                                {{ old('alumni_tbs') == 'Dari Luar TBS' ? 'selected' : '' }}>Dari Luar
                                                TBS</option>
                                        </select>
                                        @error('alumni_tbs')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>


                                </div>

                            </div>


                            <div class="row mt-3">
                                <div class="bag-form">
                                    <h1>DATA AYAH</h1>
                                    <div class="line"></div>
                                </div>
                                <div class="row m-0">
                                    <div class="col-md-4">
                                        <label for="nama_ayah">Nama <span class="text-danger">*</span></label>
                                        <input type="text" name="nama_ayah" id="nama_ayah"
                                            class="form-control @error('nama_ayah') is-invalid @enderror"
                                            value="{{ old('nama_ayah') }}" required>
                                        @error('nama_ayah')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="nik_ayah">NIK</label>
                                        <input type="text" name="nik_ayah" id="nik_ayah"
                                            class="form-control @error('nik_ayah') is-invalid @enderror"
                                            value="{{ old('nik_ayah') }}">
                                        @error('nik_ayah')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="status_ayah">Status<span class="text-danger">*</span></label>
                                        <select name="status_ayah" id="status_ayah"
                                            class="form-control @error('status_ayah') is-invalid @enderror" required>
                                            <option value="" disabled selected>Pilih Status</option>
                                            <option value="Masih Hidup"
                                                {{ old('status_ayah') == 'Masih Hidup' ? 'selected' : '' }}>Masih Hidup
                                            </option>
                                            <option value="Sudah Meninggal"
                                                {{ old('status_ayah') == 'Sudah Meninggal' ? 'selected' : '' }}>Sudah
                                                Meninggal</option>
                                            <option value="Tidak Diketahui"
                                                {{ old('status_ayah') == 'Tidak Diketahui' ? 'selected' : '' }}>Tidak
                                                Diketahui</option>
                                        </select>
                                        @error('status_ayah')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="tempat_lahir_ayah">Tempat Lahir</label>
                                        <input type="text" name="tempat_lahir_ayah" id="tempat_lahir_ayah"
                                            class="form-control @error('tempat_lahir_ayah') is-invalid @enderror"
                                            value="{{ old('tempat_lahir_ayah') }}">
                                        @error('tempat_lahir_ayah')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="tanggal_lahir_ayah">Tanggal Lahir</label>
                                        <input type="date" name="tanggal_lahir_ayah" id="tanggal_lahir_ayah"
                                            class="form-control @error('tanggal_lahir_ayah') is-invalid @enderror"
                                            value="{{ old('tanggal_lahir_ayah') }}">
                                        @error('tanggal_lahir_ayah')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="pendidikan_ayah">Pendidikan Terakhir <span
                                                class="text-danger">*</span></label>
                                        <select name="pendidikan_ayah" id="pendidikan_ayah"
                                            class="form-control @error('pendidikan_ayah') is-invalid @enderror"
                                            required>
                                            <option value="" disabled selected>Pilih Pendidikan</option>
                                            <option value="SD/Sederajat"
                                                {{ old('pendidikan_ayah') == 'SD/Sederajat' ? 'selected' : '' }}>
                                                SD/Sederajat</option>
                                            <option value="SMP/Sederajat"
                                                {{ old('pendidikan_ayah') == 'SMP/Sederajat' ? 'selected' : '' }}>
                                                SMP/Sederajat</option>
                                            <option value="SMA/Sederajat"
                                                {{ old('pendidikan_ayah') == 'SMA/Sederajat' ? 'selected' : '' }}>
                                                SMA/Sederajat</option>
                                            <option value="D1"
                                                {{ old('pendidikan_ayah') == 'D1' ? 'selected' : '' }}>D1</option>
                                            <option value="D2"
                                                {{ old('pendidikan_ayah') == 'D2' ? 'selected' : '' }}>D2</option>
                                            <option value="D3"
                                                {{ old('pendidikan_ayah') == 'D3' ? 'selected' : '' }}>D3</option>
                                            <option value="D4/S1"
                                                {{ old('pendidikan_ayah') == 'D4/S1' ? 'selected' : '' }}>D4/S1
                                            </option>
                                            <option value="S2"
                                                {{ old('pendidikan_ayah') == 'S2' ? 'selected' : '' }}>S2</option>
                                            <option value="S3"
                                                {{ old('pendidikan_ayah') == 'S3' ? 'selected' : '' }}>S3</option>
                                            <option value="Pondok Pesantren"
                                                {{ old('pendidikan_ayah') == 'Pondok Pesantren' ? 'selected' : '' }}>
                                                Pondok Pesantren</option>
                                            <option value="Tidak Bersekolah"
                                                {{ old('pendidikan_ayah') == 'Tidak Bersekolah' ? 'selected' : '' }}>
                                                Tidak Bersekolah</option>
                                        </select>
                                        @error('pendidikan_ayah')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="pekerjaan_ayah">Pekerjaan <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="pekerjaan_ayah" id="pekerjaan_ayah"
                                            class="form-control @error('pekerjaan_ayah') is-invalid @enderror"
                                            value="{{ old('pekerjaan_ayah') }}" required>
                                        @error('pekerjaan_ayah')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="penghasilan_ayah">Penghasilan <span
                                                class="text-danger">*</span></label>
                                        <select name="penghasilan_ayah" id="penghasilan_ayah"
                                            class="form-control @error('penghasilan_ayah') is-invalid @enderror"
                                            required>
                                            <option value="" disabled
                                                {{ old('penghasilan_ayah') == '' ? 'selected' : '' }}>Pilih Penghasilan
                                            </option>
                                            <option value="<500.000"
                                                {{ old('penghasilan_ayah') == '<500.000' ? 'selected' : '' }}>
                                                < 500.000</option>
                                            <option value="500.000 - 1.000.000"
                                                {{ old('penghasilan_ayah') == '500.000 - 1.000.000' ? 'selected' : '' }}>
                                                500.000 - 1.000.000</option>
                                            <option value="1.000.000 - 2.000.000"
                                                {{ old('penghasilan_ayah') == '1.000.000 - 2.000.000' ? 'selected' : '' }}>
                                                1.000.000 - 2.000.000</option>
                                            <option value=">5.000.000"
                                                {{ old('penghasilan_ayah') == '>5.000.000' ? 'selected' : '' }}>>
                                                5.000.000</option>
                                        </select>
                                        @error('penghasilan_ayah')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="no_hp_ayah">No HP</label>
                                        <input type="text" name="no_hp_ayah" id="no_hp_ayah"
                                            class="form-control @error('no_hp_ayah') is-invalid @enderror"
                                            value="{{ old('no_hp_ayah') }}">
                                        @error('no_hp_ayah')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="bag-form">
                                    <h1>DATA IBU</h1>
                                    <div class="line"></div>
                                </div>
                                <div class="row m-0">
                                    <div class="col-md-4">
                                        <label for="nama_ibu">Nama <span class="text-danger">*</span></label>
                                        <input type="text" name="nama_ibu" id="nama_ibu"
                                            class="form-control @error('nama_ibu') is-invalid @enderror" required
                                            value="{{ old('nama_ibu') }}">
                                        @error('nama_ibu')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="nik_ibu">NIK</label>
                                        <input type="text" name="nik_ibu" id="nik_ibu"
                                            class="form-control @error('nik_ibu') is-invalid @enderror"
                                            value="{{ old('nik_ibu') }}">
                                        @error('nik_ibu')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="status_ibu">Status <span class="text-danger">*</span></label>
                                        <select name="status_ibu" id="status_ibu"
                                            class="form-control @error('status_ibu') is-invalid @enderror" required>
                                            <option value="" disabled
                                                {{ old('status_ibu') == '' ? 'selected' : '' }}>Pilih Status</option>
                                            <option value="Masih Hidup"
                                                {{ old('status_ibu') == 'Masih Hidup' ? 'selected' : '' }}>Masih Hidup
                                            </option>
                                            <option value="Sudah Meninggal"
                                                {{ old('status_ibu') == 'Sudah Meninggal' ? 'selected' : '' }}>Sudah
                                                Meninggal</option>
                                            <option value="Tidak Diketahui"
                                                {{ old('status_ibu') == 'Tidak Diketahui' ? 'selected' : '' }}>Tidak
                                                Diketahui</option>
                                        </select>
                                        @error('status_ibu')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="tempat_lahir_ibu">Tempat Lahir</label>
                                        <input type="text" name="tempat_lahir_ibu" id="tempat_lahir_ibu"
                                            class="form-control @error('tempat_lahir_ibu') is-invalid @enderror"
                                            value="{{ old('tempat_lahir_ibu') }}">
                                        @error('tempat_lahir_ibu')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="tanggal_lahir_ibu">Tanggal Lahir</label>
                                        <input type="date" name="tanggal_lahir_ibu" id="tanggal_lahir_ibu"
                                            class="form-control @error('tanggal_lahir_ibu') is-invalid @enderror"
                                            value="{{ old('tanggal_lahir_ibu') }}">
                                        @error('tanggal_lahir_ibu')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="pendidikan_ibu">Pendidikan Terakhir <span
                                                class="text-danger">*</span></label>
                                        <select name="pendidikan_ibu" id="pendidikan_ibu"
                                            class="form-control @error('pendidikan_ibu') is-invalid @enderror"
                                            required>
                                            <option value="" disabled
                                                {{ old('pendidikan_ibu') == '' ? 'selected' : '' }}>Pilih Pendidikan
                                            </option>
                                            <option value="SD/Sederajat"
                                                {{ old('pendidikan_ibu') == 'SD/Sederajat' ? 'selected' : '' }}>
                                                SD/Sederajat</option>
                                            <option value="SMP/Sederajat"
                                                {{ old('pendidikan_ibu') == 'SMP/Sederajat' ? 'selected' : '' }}>
                                                SMP/Sederajat</option>
                                            <option value="SMA/Sederajat"
                                                {{ old('pendidikan_ibu') == 'SMA/Sederajat' ? 'selected' : '' }}>
                                                SMA/Sederajat</option>
                                            <option value="D1"
                                                {{ old('pendidikan_ibu') == 'D1' ? 'selected' : '' }}>D1</option>
                                            <option value="D2"
                                                {{ old('pendidikan_ibu') == 'D2' ? 'selected' : '' }}>D2</option>
                                            <option value="D3"
                                                {{ old('pendidikan_ibu') == 'D3' ? 'selected' : '' }}>D3</option>
                                            <option value="D4/S1"
                                                {{ old('pendidikan_ibu') == 'D4/S1' ? 'selected' : '' }}>D4/S1</option>
                                            <option value="S2"
                                                {{ old('pendidikan_ibu') == 'S2' ? 'selected' : '' }}>S2</option>
                                            <option value="S3"
                                                {{ old('pendidikan_ibu') == 'S3' ? 'selected' : '' }}>S3</option>
                                            <option value="Pondok Pesantren"
                                                {{ old('pendidikan_ibu') == 'Pondok Pesantren' ? 'selected' : '' }}>
                                                Pondok Pesantren</option>
                                            <option value="Tidak Bersekolah"
                                                {{ old('pendidikan_ibu') == 'Tidak Bersekolah' ? 'selected' : '' }}>
                                                Tidak Bersekolah</option>
                                        </select>
                                        @error('pendidikan_ibu')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="pekerjaan_ibu">Pekerjaan <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="pekerjaan_ibu" id="pekerjaan_ibu"
                                            class="form-control @error('pekerjaan_ibu') is-invalid @enderror" required
                                            value="{{ old('pekerjaan_ibu') }}">
                                        @error('pekerjaan_ibu')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="penghasilan_ibu">Penghasilan <span
                                                class="text-danger">*</span></label>
                                        <select name="penghasilan_ibu" id="penghasilan_ibu"
                                            class="form-control @error('penghasilan_ibu') is-invalid @enderror"
                                            required>
                                            <option value="" disabled
                                                {{ old('penghasilan_ibu') == '' ? 'selected' : '' }}>Pilih Penghasilan
                                            </option>
                                            <option value="<500.000"
                                                {{ old('penghasilan_ibu') == '<500.000' ? 'selected' : '' }}>
                                                < 500.000</option>
                                            <option value="500.000 - 1.000.000"
                                                {{ old('penghasilan_ibu') == '500.000 - 1.000.000' ? 'selected' : '' }}>
                                                500.000 - 1.000.000</option>
                                            <option value="1.000.000 - 2.000.000"
                                                {{ old('penghasilan_ibu') == '1.000.000 - 2.000.000' ? 'selected' : '' }}>
                                                1.000.000 - 2.000.000</option>
                                            <option value=">5.000.000"
                                                {{ old('penghasilan_ibu') == '>5.000.000' ? 'selected' : '' }}>>
                                                5.000.000</option>
                                        </select>
                                        @error('penghasilan_ibu')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="no_hp_ibu">No HP</label>
                                        <input type="number" name="no_hp_ibu" id="no_hp_ibu"
                                            class="form-control @error('no_hp_ibu') is-invalid @enderror"
                                            value="{{ old('no_hp_ibu') }}">
                                        @error('no_hp_ibu')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>


                            <div class="row mt-3">
                                <div class="bag-form">
                                    <h1>DATA SEKOLAH</h1>
                                    <div class="line"></div>
                                </div>
                                <div class="row m-0">
                                    <div class="col-md-4">
                                        <label for="biaya_kuliah">Sumber Biaya Kuliah <span
                                                class="text-danger">*</span></label>
                                        <select name="biaya_kuliah" id="biaya_kuliah"
                                            class="form-control @error('biaya_kuliah') is-invalid @enderror" required>
                                            <option value="Orang Tua"
                                                {{ old('biaya_kuliah') == 'Orang Tua' ? 'selected' : '' }}>Orang Tua
                                            </option>
                                            <option value="Pribadi"
                                                {{ old('biaya_kuliah') == 'Pribadi' ? 'selected' : '' }}>Pribadi
                                            </option>
                                            <option value="Lainnya"
                                                {{ old('biaya_kuliah') == 'Lainnya' ? 'selected' : '' }}>Lainnya
                                            </option>
                                        </select>
                                        @error('biaya_kuliah')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="nama_sma_ma">Nama SMA/MA <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="nama_sma_ma" id="nama_sma_ma"
                                            class="form-control @error('nama_sma_ma') is-invalid @enderror"
                                            value="{{ old('nama_sma_ma') }}" required>
                                        @error('nama_sma_ma')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="alamat_sma_ma">Alamat SMA/MA <span
                                                class="text-danger">*</span></label>
                                        <textarea name="alamat_sma_ma" id="alamat_sma_ma" class="form-control @error('alamat_sma_ma') is-invalid @enderror"
                                            required>{{ old('alamat_sma_ma') }}</textarea>
                                        @error('alamat_sma_ma')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="desa_sma">Desa <span class="text-danger">*</span></label>
                                        <input type="text" name="desa_sma" id="desa_sma"
                                            class="form-control @error('desa_sma') is-invalid @enderror"
                                            value="{{ old('desa_sma') }}" required>
                                        @error('desa_sma')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="kecamatan_sma">Kecamatan <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="kecamatan_sma" id="kecamatan_sma"
                                            class="form-control @error('kecamatan_sma') is-invalid @enderror"
                                            value="{{ old('kecamatan_sma') }}" required>
                                        @error('kecamatan_sma')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="kabupaten_sma">Kabupaten <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="kabupaten_sma" id="kabupaten_sma"
                                            class="form-control @error('kabupaten_sma') is-invalid @enderror"
                                            value="{{ old('kabupaten_sma') }}" required>
                                        @error('kabupaten_sma')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="provinsi_sma">Provinsi <span class="text-danger">*</span></label>
                                        <input type="text" name="provinsi_sma" id="provinsi_sma"
                                            class="form-control @error('provinsi_sma') is-invalid @enderror"
                                            value="{{ old('provinsi_sma') }}" required>
                                        @error('provinsi_sma')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="jurusan_sma">Jurusan <span class="text-danger">*</span></label>
                                        <input type="text" name="jurusan_sma" id="jurusan_sma"
                                            class="form-control @error('jurusan_sma') is-invalid @enderror"
                                            value="{{ old('jurusan_sma') }}" required>
                                        @error('jurusan_sma')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="tahun_masuk_sma">Tahun Masuk <span
                                                class="text-danger">*</span></label>
                                        <input type="number" name="tahun_masuk_sma" id="tahun_masuk_sma"
                                            class="form-control @error('tahun_masuk_sma') is-invalid @enderror"
                                            value="{{ old('tahun_masuk_sma') }}" min="1900" max="2099"
                                            required>
                                        @error('tahun_masuk_sma')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="tahun_keluar_sma">Tahun Keluar <span
                                                class="text-danger">*</span></label>
                                        <input type="number" name="tahun_keluar_sma" id="tahun_keluar_sma"
                                            class="form-control @error('tahun_keluar_sma') is-invalid @enderror"
                                            value="{{ old('tahun_keluar_sma') }}" min="1900" max="2099"
                                            required>
                                        @error('tahun_keluar_sma')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>


                            <div class="row mt-3">
                                <div class="bag-form">
                                    <h1>UPLOAD BERKAS</h1>
                                    <div class="line"></div>
                                </div>
                                <div class="row m-0">
                                    <div class="col-md-4">
                                        <label for="kk_file">Kartu Keluarga (KK) <span
                                                class="text-danger">*</span></label>
                                        <input type="file" name="kk_file" id="kk_file"
                                            class="form-control @error('kk_file') is-invalid @enderror" required
                                            accept=".jpg,.png,.jpeg">
                                        <div class="validate-span">
                                            <p>Format file: <span class="text-danger">png, jpeg, jpg</span></p>
                                            <p>Maksimum ukuran file: <span class="text-danger">2MB</span></p>
                                        </div>
                                        @error('kk_file')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="foto_3x4">Foto 3x4 <span class="text-danger">*</span></label>
                                        <input type="file" name="foto_3x4" id="foto_3x4"
                                            class="form-control @error('foto_3x4') is-invalid @enderror" required
                                            accept=".jpg,.png,.jpeg">
                                        <div class="validate-span">
                                            <p>Format file: <span class="text-danger">png, jpeg, jpg</span></p>
                                            <p>Maksimum ukuran file: <span class="text-danger">2MB</span></p>
                                        </div>
                                        @error('foto_3x4')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="foto_ktp">Foto KTP <span class="text-danger">*</span></label>
                                        <input type="file" name="foto_ktp" id="foto_ktp"
                                            class="form-control @error('foto_ktp') is-invalid @enderror" required
                                            accept=".jpg,.png,.jpeg">
                                        <div class="validate-span">
                                            <p>Format file: <span class="text-danger">png, jpeg, jpg</span></p>
                                            <p>Maksimum ukuran file: <span class="text-danger">2MB</span></p>
                                        </div>
                                        @error('foto_ktp')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                   
                                    <div class="col-md-4">
                                        <label for="ijazah_file">Ijazah <span class="text-danger">*</span></label>
                                        <input type="file" name="ijazah_file" id="ijazah_file"
                                            class="form-control @error('ijazah_file') is-invalid @enderror" required
                                            accept=".jpg,.png,.jpeg">
                                        <div class="validate-span">
                                            <p>Format file: <span class="text-danger">png, jpeg, jpg</span></p>
                                            <p>Maksimum ukuran file: <span class="text-danger">2MB</span></p>
                                        </div>
                                        @error('ijazah_file')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>





                            {{--  batas suci  --}}
                            <div class="daftar-submit d-flex justify-content-end align-items-center mt-3">
                                <a href="/">Kembali</a>
                                <button type="submit">Daftar</button>
                            </div>
                        </form>
                    </div><!-- End Contact Form -->

                </div>

            </div>

        </section><!-- /Kontak Section -->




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
    {{--  <script src="{{ asset('vendor/php-email-form/validate.js') }}"></script>  --}}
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
