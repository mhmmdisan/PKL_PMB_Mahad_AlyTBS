@extends('dashboard.layouts.main')

@section('container')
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
            margin-bottom: 15px;
            width: 100%;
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
            border-bottom: 1px solid #1cc88a;
            width: 100%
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


    <div class="d-flex  mb-4 heading-pertemuan ">
        <h1 class="h5 text-gray-800 font-italic">/ Mahasantri / Detail</h1>
    </div>
    <hr class="mb-4">
    <h1 class="h3 mb-2 text-gray-800">Detail Mahasantri</h1>

    <main class="main card-body shadow mb-5">
        <section class="daftar-con contact section">
            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="bag-form mt-3">
                            <h1>BIODATA PRIBADI</h1>
                            <div class="line"></div>
                        </div>
                        <div class="row m-0">
                            <div class="col-md-4">
                                <label>NIM</label>
                                <input type="text" class="form-control" value="{{ $mahasantri->nim }}" readonly>
                            </div>

                            <div class="col-md-4">
                                <label>Nama</label>
                                <input type="text" class="form-control" value="{{ $mahasantri->nama_mhs }}" readonly>
                            </div>

                            <div class="col-md-4">
                                <label>NIK</label>
                                <input type="text" class="form-control" value="{{ $mahasantri->nik_mhs }}" readonly>
                            </div>

                            <div class="col-md-4">
                                <label>Tempat Lahir</label>
                                <input type="text" class="form-control" value="{{ $mahasantri->tempat_lahir_mhs }}" readonly>
                            </div>

                            <div class="col-md-4">
                                <label>Tanggal Lahir</label>
                                <input type="date" class="form-control" value="{{ $mahasantri->tanggal_lahir_mhs }}" readonly>
                            </div>

                            <div class="col-md-4">
                                <label>Jenis Kelamin</label>
                                <select class="form-control" disabled>
                                    <option {{ $mahasantri->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                    <option {{ $mahasantri->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label>Alamat</label>
                                <textarea class="form-control" rows="2" readonly>{{ $mahasantri->alamat_mhs }}</textarea>
                            </div>

                            <div class="col-md-4">
                                <label>Dusun</label>
                                <input type="text" class="form-control" value="{{ $mahasantri->dusun }}" readonly>
                            </div>

                            <div class="col-md-4">
                                <label>Desa</label>
                                <input type="text" class="form-control" value="{{ $mahasantri->desa }}" readonly>
                            </div>

                            <div class="col-md-4">
                                <label>Kecamatan</label>
                                <input type="text" class="form-control" value="{{ $mahasantri->kecamatan }}" readonly>
                            </div>

                            <div class="col-md-4">
                                <label>Kabupaten</label>
                                <input type="text" class="form-control" value="{{ $mahasantri->kabupaten }}" readonly>
                            </div>

                            <div class="col-md-4">
                                <label>Provinsi</label>
                                <input type="text" class="form-control" value="{{ $mahasantri->provinsi }}" readonly>
                            </div>

                            <div class="col-md-4">
                                <label>No HP</label>
                                <input type="text" class="form-control" value="{{ $mahasantri->nomer_hp_mhs }}" readonly>
                            </div>

                            <div class="col-md-4">
                                <label>Email</label>
                                <input type="email" class="form-control" value="{{ $mahasantri->email_mhs }}" readonly>
                            </div>

                            <div class="col-md-4">
                                <label>Alumni TBS</label>
                                <select class="form-control" disabled>
                                    <option {{ $mahasantri->alumni_tbs == 'Alumni TBS' ? 'selected' : '' }}>Alumni TBS</option>
                                    <option {{ $mahasantri->alumni_tbs == 'Dari Luar TBS' ? 'selected' : '' }}>Dari Luar TBS</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label>Tahun Masuk</label>
                                <input type="number" class="form-control" value="{{ $mahasantri->tahun_masuk }}" readonly>
                            </div>

                            <div class="col-md-4">
                                <label>Status Mahasantri</label>
                                <select class="form-control" disabled>
                                    <option {{ $mahasantri->status_mahasantri == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option {{ $mahasantri->status_mahasantri == 'Cuti' ? 'selected' : '' }}>Cuti</option>
                                    <option {{ $mahasantri->status_mahasantri == 'Lulus' ? 'selected' : '' }}>Lulus</option>
                                    <option {{ $mahasantri->status_mahasantri == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                            </div>
                        </div>

                        <div class="daftar-submit d-flex justify-content-end align-items-center mt-3">
                            <a class="btn btn-primary bg-primary text-white" href="/dashboard/mahasantri">Kembali</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

@endsection
