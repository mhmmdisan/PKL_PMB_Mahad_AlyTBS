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
        <h1 class="h5 text-gray-800 font-italic">/ Mahasantri / Edit</h1>
    </div>
    <hr class="mb-4">
    <h1 class="h3 mb-2 text-gray-800">Edit Mahasantri</h1>

    <main class="main card-body shadow mb-5">
        <section class="daftar-con contact section">
            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row">
                    <div class="col-lg-12">
                        <form action="/dashboard/mahasantri/{{ $mahasantri->id }}" method="post" class="php-email-form"
                            data-aos="fade-up" data-aos-delay="200" enctype="multipart/form-data">
                            @csrf
                            @method('put')
                            <div class="row mt-3">
                                <div class="bag-form">
                                    <h1>BIODATA PRIBADI</h1>
                                    <div class="line"></div>
                                </div>
                                <div class="row m-0">
                                    <div class="col-md-4">
                                        <label for="nim">NIM <span class="text-danger">*</span></label>
                                        <input type="text" name="nim" id="nim"
                                            class="form-control @error('nim') is-invalid @enderror"
                                            value="{{ old('nim', $mahasantri->nim) }}" required>
                                        @error('nim')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="nama_mhs">Nama <span class="text-danger">*</span></label>
                                        <input type="text" name="nama_mhs" id="nama_mhs"
                                            class="form-control @error('nama_mhs') is-invalid @enderror"
                                            value="{{ old('nama_mhs', $mahasantri->nama_mhs) }}" required>
                                        @error('nama_mhs')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="nik_mhs">NIK <span class="text-danger">*</span></label>
                                        <input type="text" name="nik_mhs" id="nik_mhs"
                                            class="form-control @error('nik_mhs') is-invalid @enderror"
                                            value="{{ old('nik_mhs', $mahasantri->nik_mhs) }}" required>
                                        @error('nik_mhs')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="tempat_lahir_mhs">Tempat Lahir <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="tempat_lahir_mhs" id="tempat_lahir_mhs"
                                            class="form-control @error('tempat_lahir_mhs') is-invalid @enderror"
                                            value="{{ old('tempat_lahir_mhs', $mahasantri->tempat_lahir_mhs) }}" required>
                                        @error('tempat_lahir_mhs')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="tanggal_lahir_mhs">Tanggal Lahir <span
                                                class="text-danger">*</span></label>
                                        <input type="date" name="tanggal_lahir_mhs" id="tanggal_lahir_mhs"
                                            class="form-control @error('tanggal_lahir_mhs') is-invalid @enderror"
                                            value="{{ old('tanggal_lahir_mhs', $mahasantri->tanggal_lahir_mhs) }}" required>
                                        @error('tanggal_lahir_mhs')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="jenis_kelamin">Jenis Kelamin <span class="text-danger">*</span></label>
                                        <select name="jenis_kelamin" id="jenis_kelamin"
                                            class="form-control @error('jenis_kelamin') is-invalid @enderror" required>
                                            <option value="" disabled>Pilih Jenis Kelamin</option>
                                            <option value="Laki-laki"
                                                {{ old('jenis_kelamin', $mahasantri->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>
                                                Laki-laki</option>
                                            <option value="Perempuan"
                                                {{ old('jenis_kelamin', $mahasantri->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>
                                                Perempuan</option>
                                        </select>
                                        @error('jenis_kelamin')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="alamat_mhs">Alamat <span class="text-danger">*</span></label>
                                        <textarea name="alamat_mhs" id="alamat_mhs" class="form-control @error('alamat_mhs') is-invalid @enderror" required>{{ old('alamat_mhs', $mahasantri->alamat_mhs) }}</textarea>
                                        @error('alamat_mhs')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="dusun">Dusun</label>
                                        <input type="text" name="dusun" id="dusun"
                                            class="form-control @error('dusun') is-invalid @enderror"
                                            value="{{ old('dusun', $mahasantri->dusun) }}">
                                        @error('dusun')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="desa">Desa <span class="text-danger">*</span></label>
                                        <input type="text" name="desa" id="desa"
                                            class="form-control @error('desa') is-invalid @enderror"
                                            value="{{ old('desa', $mahasantri->desa) }}" required>
                                        @error('desa')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="kecamatan">Kecamatan <span class="text-danger">*</span></label>
                                        <input type="text" name="kecamatan" id="kecamatan"
                                            class="form-control @error('kecamatan') is-invalid @enderror"
                                            value="{{ old('kecamatan', $mahasantri->kecamatan) }}" required>
                                        @error('kecamatan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="kabupaten">Kabupaten <span class="text-danger">*</span></label>
                                        <input type="text" name="kabupaten" id="kabupaten"
                                            class="form-control @error('kabupaten') is-invalid @enderror"
                                            value="{{ old('kabupaten', $mahasantri->kabupaten) }}" required>
                                        @error('kabupaten')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="provinsi">Provinsi <span class="text-danger">*</span></label>
                                        <input type="text" name="provinsi" id="provinsi"
                                            class="form-control @error('provinsi') is-invalid @enderror"
                                            value="{{ old('provinsi', $mahasantri->provinsi) }}" required>
                                        @error('provinsi')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="nomer_hp_mhs">No HP <span class="text-danger">*</span></label>
                                        <input type="text" name="nomer_hp_mhs" id="nomer_hp_mhs"
                                            class="form-control @error('nomer_hp_mhs') is-invalid @enderror"
                                            value="{{ old('nomer_hp_mhs', $mahasantri->nomer_hp_mhs) }}" required>
                                        @error('nomer_hp_mhs')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="email_mhs">Email <span class="text-danger">*</span></label>
                                        <input type="email" name="email_mhs" id="email_mhs"
                                            class="form-control @error('email_mhs') is-invalid @enderror"
                                            value="{{ old('email_mhs', $mahasantri->email_mhs) }}" required>
                                        @error('email_mhs')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="alumni_tbs">Alumni TBS <span class="text-danger">*</span></label>
                                        <select name="alumni_tbs" id="alumni_tbs"
                                            class="form-control @error('alumni_tbs') is-invalid @enderror" required>
                                            <option value="" disabled>Pilih Status</option>
                                            <option value="Alumni TBS"
                                                {{ old('alumni_tbs', $mahasantri->alumni_tbs) == 'Alumni TBS' ? 'selected' : '' }}>
                                                Alumni TBS</option>
                                            <option value="Dari Luar TBS"
                                                {{ old('alumni_tbs', $mahasantri->alumni_tbs) == 'Dari Luar TBS' ? 'selected' : '' }}>
                                                Dari Luar TBS</option>
                                        </select>
                                        @error('alumni_tbs')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="tahun_masuk">Tahun Masuk <span class="text-danger">*</span></label>
                                        <input type="number" name="tahun_masuk" id="tahun_masuk"
                                            class="form-control @error('tahun_masuk') is-invalid @enderror"
                                            value="{{ old('tahun_masuk', $mahasantri->tahun_masuk) }}" required>
                                        @error('tahun_masuk')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="status_mahasantri">Status Mahasantri <span
                                                class="text-danger">*</span></label>
                                        <select name="status_mahasantri" id="status_mahasantri"
                                            class="form-control @error('status_mahasantri') is-invalid @enderror"
                                            required>
                                            <option value="" disabled>Pilih Status</option>
                                            <option value="Aktif"
                                                {{ old('status_mahasantri', $mahasantri->status_mahasantri) == 'Aktif' ? 'selected' : '' }}>
                                                Aktif</option>
                                            <option value="Cuti"
                                                {{ old('status_mahasantri', $mahasantri->status_mahasantri) == 'Cuti' ? 'selected' : '' }}>
                                                Cuti</option>
                                            <option value="Lulus"
                                                {{ old('status_mahasantri', $mahasantri->status_mahasantri) == 'Lulus' ? 'selected' : '' }}>
                                                Lulus</option>
                                            <option value="Nonaktif"
                                                {{ old('status_mahasantri', $mahasantri->status_mahasantri) == 'Nonaktif' ? 'selected' : '' }}>
                                                Nonaktif</option>
                                        </select>
                                        @error('status_mahasantri')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="daftar-submit d-flex justify-content-end align-items-center mt-3">
                                <a class="btn btn-primary bg-primary text-white" href="/dashboard/mahasantri">Kembali</a>
                                <button class="btn btn-success bg-success text-white" type="submit">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
