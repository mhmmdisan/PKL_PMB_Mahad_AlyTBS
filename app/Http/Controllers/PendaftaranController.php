<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use App\Http\Requests\UpdatePendaftaranRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use App\Mail\SendCredentialsMail;
use Illuminate\Support\Facades\Mail;
use App\Models\Mahasantri;
use Illuminate\Support\Facades\DB;

class PendaftaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('daftar.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        // dd($request->all());
        // Validasi input
        $validatedData = $request->validate([
            // Biodata Pribadi
            'nama_mhs' => 'required|string|max:255',
            'nik_mhs' => 'required|string|max:16',
            'tempat_lahir_mhs' => 'required|string|max:255',
            'tanggal_lahir_mhs' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'status_pernikahan' => 'required|in:Belum Menikah,Menikah',
            'alamat_mhs' => 'required|string',
            'dusun' => 'required|string|max:255',
            'desa' => 'required|string|max:255',
            'kecamatan' => 'required|string|max:255',
            'kabupaten' => 'required|string|max:255',
            'provinsi' => 'required|string|max:255',
            'nomer_hp_mhs' => 'required|string|max:15',
            'email_mhs' => 'required|email|unique:pendaftarans,email_mhs',

            'alumni_tbs' => 'required|in:Alumni TBS,Dari Luar TBS',


            // Data Sekolah
            'biaya_kuliah' => 'required|in:Orang Tua,Pribadi,Lainnya',
            'nama_sma_ma' => 'required|string|max:255',
            'alamat_sma_ma' => 'required|string',
            'desa_sma' => 'required|string|max:255',
            'kecamatan_sma' => 'required|string|max:255',
            'kabupaten_sma' => 'required|string|max:255',
            'provinsi_sma' => 'required|string|max:255',
            'jurusan_sma' => 'required|string|max:255',
            'tahun_masuk_sma' => 'required|digits:4',
            'tahun_keluar_sma' => 'required|digits:4',

            // Upload Berkas
            'kk_file' => 'required|file|mimes:jpg,png,jpeg|max:2048',
            'foto_3x4' => 'required|file|mimes:jpg,png,jpeg|max:1024',
            'foto_ktp' => 'required|file|mimes:jpg,png,jpeg|max:1024',
            'ijazah_file' => 'required|file|mimes:jpg,png,jpeg|max:2048',

            // Data Ayah
            'nama_ayah' => 'required|string|max:255',
            'nik_ayah' => 'nullable|string|max:16',
            'status_ayah' => 'required|in:Masih Hidup,Sudah Meninggal,Tidak Diketahui',
            'tempat_lahir_ayah' => 'nullable|string|max:255',
            'tanggal_lahir_ayah' => 'nullable|date',
            'pendidikan_ayah' => 'required|in:SD/Sederajat,SMP/Sederajat,SMA/Sederajat,D1,D2,D3,D4/S1,S2,S3,Pondok Pesantren,Tidak Bersekolah',
            'pekerjaan_ayah' => 'required|string|max:255',
            'penghasilan_ayah' => 'required|in:<500.000,500.000 - 1.000.000,1.000.000 - 2.000.000,2.000.000 - 3.000.000,3.000.000 - 4.000.000,4.000.000 - 5.000.000,>5.000.000',
            'no_hp_ayah' => 'nullable|string|max:15',

            // Data Ibu
            'nama_ibu' => 'required|string|max:255',
            'nik_ibu' => 'nullable|string|max:16',
            'status_ibu' => 'required|in:Masih Hidup,Sudah Meninggal,Tidak Diketahui',
            'tempat_lahir_ibu' => 'nullable|string|max:255',
            'tanggal_lahir_ibu' => 'nullable|date',
            'pendidikan_ibu' => 'required|in:SD/Sederajat,SMP/Sederajat,SMA/Sederajat,D1,D2,D3,D4/S1,S2,S3,Pondok Pesantren,Tidak Bersekolah',
            'pekerjaan_ibu' => 'required|string|max:255',
            'penghasilan_ibu' => 'required|in:<500.000,500.000 - 1.000.000,1.000.000 - 2.000.000,2.000.000 - 3.000.000,3.000.000 - 4.000.000,4.000.000 - 5.000.000,>5.000.000',
            'no_hp_ibu' => 'nullable|string|max:15',
        ]);


        // Simpan file upload
        $validatedData['kk_file'] = $request->file('kk_file')->store('uploads/kk');
        $validatedData['foto_3x4'] = $request->file('foto_3x4')->store('uploads/foto');
        $validatedData['foto_ktp'] = $request->file('foto_ktp')->store('uploads/ktp');
        $validatedData['ijazah_file'] = $request->file('ijazah_file')->store('uploads/ijazah');


        // Buat password acak
        // $password = Str::random(8);
        // $validatedData['password'] = Hash::make($password);

        $biaya_uang_gedung = ($validatedData['alumni_tbs'] === 'Alumni TBS') ? '0' : '750.000,-';

        // Simpan ke database
        $pendaftaran = Pendaftaran::create($validatedData);

        // Kirim email dengan password yang belum di-hash (agar user bisa login)
        Mail::to($pendaftaran->email_mhs)->send(new SendCredentialsMail($pendaftaran->nama_mhs, $pendaftaran->email_mhs,  $pendaftaran->alumni_tbs, $biaya_uang_gedung));

        return redirect('/')->with('success', 'Pendaftaran berhasil! Silakan cek email untuk kredensial login.');
    }


    /**
     * Display the specified resource.
     */
    public function show(Pendaftaran $pendaftaran)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pendaftaran $pendaftaran)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePendaftaranRequest $request, Pendaftaran $pendaftaran)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pendaftaran $pendaftaran)
    {
        //
    }



  
}
