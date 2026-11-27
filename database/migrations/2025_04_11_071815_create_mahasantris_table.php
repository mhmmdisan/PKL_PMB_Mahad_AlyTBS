<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mahasantris', function (Blueprint $table) {
            $table->id();

            // NIM
            $table->string('nim')->unique();

            // Data dasar
            $table->string('nik_mhs')->unique();
            $table->string('nama_mhs');
            $table->string('tempat_lahir_mhs');
            $table->date('tanggal_lahir_mhs');
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            $table->string('email_mhs')->unique();
            $table->string('nomer_hp_mhs');

            // Alamat
            $table->text('alamat_mhs');
            $table->string('desa');
            $table->string('kecamatan');
            $table->string('kabupaten');
            $table->string('provinsi');

            // Alumni TBS
            $table->enum('alumni_tbs', ['Alumni TBS', 'Dari Luar TBS']);

            // Tahun angkatan
            $table->year('tahun_masuk')->nullable();

            // Status aktif (misalnya: Aktif, Lulus, Cuti, dll)
            $table->enum('status_mahasantri', ['Aktif', 'Cuti', 'Lulus', 'Nonaktif'])->default('Aktif');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mahasantris');
    }
};
