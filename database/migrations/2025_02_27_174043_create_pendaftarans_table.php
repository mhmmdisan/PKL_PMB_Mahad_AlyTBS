<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pendaftarans', function (Blueprint $table) {
            $table->id();
            $table->string('nik_mhs');
            $table->string('nama_mhs');
            $table->string('tempat_lahir_mhs');
            $table->date('tanggal_lahir_mhs');
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            $table->enum('status_pernikahan', ['Belum Menikah', 'Menikah']);
            $table->text('alamat_mhs');
            $table->string('dusun')->nullable();
            $table->string('desa');
            $table->string('kecamatan');
            $table->string('kabupaten');
            $table->string('provinsi');
            $table->string('nomer_hp_mhs');
            $table->string('email_mhs')->unique();


            // alumni tbs
            $table->enum('alumni_tbs', ['Alumni TBS', 'Dari Luar TBS']);


            // Data Ayah
            $table->string('nama_ayah');
            $table->string('nik_ayah')->nullable();
            $table->enum('status_ayah', ['Masih Hidup', 'Sudah Meninggal', 'Tidak Diketahui']);
            $table->string('tempat_lahir_ayah')->nullable();
            $table->date('tanggal_lahir_ayah')->nullable();
            $table->enum('pendidikan_ayah', ['SD/Sederajat', 'SMP/Sederajat', 'SMA/Sederajat', 'D1', 'D2', 'D3', 'D4/S1', 'S2', 'S3', 'Pondok Pesantren', 'Tidak Bersekolah']);
            $table->string('pekerjaan_ayah');
            $table->enum('penghasilan_ayah', ['<500.000', '500.000 - 1.000.000', '1.000.000 - 2.000.000', '2.000.000 - 3.000.000', '3.000.000 - 4.000.000', '4.000.000 - 5.000.000', '>5.000.000']);
            $table->string('no_hp_ayah')->nullable();

            // Data Ibu
            $table->string('nama_ibu');
            $table->string('nik_ibu')->nullable();
            $table->enum('status_ibu', ['Masih Hidup', 'Sudah Meninggal', 'Tidak Diketahui']);
            $table->string('tempat_lahir_ibu')->nullable();
            $table->date('tanggal_lahir_ibu')->nullable();
            $table->enum('pendidikan_ibu', ['SD/Sederajat', 'SMP/Sederajat', 'SMA/Sederajat', 'D1', 'D2', 'D3', 'D4/S1', 'S2', 'S3', 'Pondok Pesantren', 'Tidak Bersekolah']);
            $table->string('pekerjaan_ibu');
            $table->enum('penghasilan_ibu', ['<500.000', '500.000 - 1.000.000', '1.000.000 - 2.000.000', '2.000.000 - 3.000.000', '3.000.000 - 4.000.000', '4.000.000 - 5.000.000', '>5.000.000']);
            $table->string('no_hp_ibu')->nullable();

            // Data Sekolah
            $table->enum('biaya_kuliah', ['Orang Tua', 'Pribadi', 'Lainnya'])->default('Orang Tua');
            $table->string('nama_sma_ma');
            $table->text('alamat_sma_ma');
            $table->string('desa_sma');
            $table->string('kecamatan_sma');
            $table->string('kabupaten_sma');
            $table->string('provinsi_sma');
            $table->string('jurusan_sma');
            $table->year('tahun_masuk_sma');
            $table->year('tahun_keluar_sma');

            // Upload Berkas
            $table->string('kk_file');
            $table->string('foto_3x4');
            $table->string('foto_ktp');
            $table->string('ijazah_file');

            // password
            // $table->string('password')->nullable();

            // bukti bayar pendaftaran
            // $table->string('bukti_bayar_pendaftaran')->nullable();

            $table->enum('status_pendaftar', ['Belum Diterima', 'Sudah Diterima'])->default('Belum Diterima')->nullable();



            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pendaftarans');
    }
};
