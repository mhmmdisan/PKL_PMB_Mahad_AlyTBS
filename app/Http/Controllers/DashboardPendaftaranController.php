<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Mahasantri;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Str;



class DashboardPendaftaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dashboard.pendaftar.index', [
            'pendaftarans' => Pendaftaran::all(),
        ]);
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
        //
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
        return view('dashboard.pendaftar.edit', [
            'pendaftar' => $pendaftaran,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pendaftaran $pendaftaran)
    {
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
            'email_mhs' => 'required|email|unique:pendaftarans,email_mhs,' . $pendaftaran->id,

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

        // Handle file uploads
        $fileFields = [
            'kk_file' => 'uploads/kk',
            'foto_3x4' => 'uploads/foto',
            'foto_ktp' => 'uploads/ktp',
            'ijazah_file' => 'uploads/ijazah',
        ];

        foreach ($fileFields as $field => $path) {
            if ($request->hasFile($field)) {
                // Hapus file lama jika ada
                if ($pendaftaran->$field) {
                    Storage::delete($pendaftaran->$field);
                }
                // Simpan file baru
                $validatedData[$field] = $request->file($field)->store($path);
            } else {
                // Jika tidak ada file baru, gunakan file lama
                $validatedData[$field] = $pendaftaran->$field;
            }
        }

        // Update data di database
        $pendaftaran->update($validatedData);

        return redirect('/dashboard/pendaftar')->with('success', 'Data pendaftaran berhasil diperbarui!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pendaftaran $pendaftaran)
    {
        // Cek apakah ada file terkait yang tersimpan di storage
        if ($pendaftaran->file_path) {
            Storage::delete($pendaftaran->file_path);
        }

        // Hapus data dari database
        Pendaftaran::destroy($pendaftaran->id);

        return redirect('/dashboard/pendaftar')->with('success', 'Data pendaftar berhasil dihapus');
    }



    public function verifikasi($id)
    {
        DB::beginTransaction();
        try {
            // Ambil data pendaftar
            $pendaftar = Pendaftaran::findOrFail($id);

            // Cek sudah ada atau belum di table mahasantri
            if (Mahasantri::where('nik_mhs', $pendaftar->nik_mhs)->exists()) {
                return back()->with('error', 'Data sudah ada di tabel mahasantri.');
            }

            // Buat NIM baru
            $tahunMasuk = now()->format('y'); // contoh: '25'
            $lastNim = Mahasantri::where('nim', 'like', $tahunMasuk . '%')->orderBy('nim', 'desc')->first();
            $newNumber = $lastNim ? (int)substr($lastNim->nim, 2) + 1 : 1;
            $nimBaru = $tahunMasuk . str_pad($newNumber, 4, '0', STR_PAD_LEFT);

            // Simpan ke table mahasantris
            Mahasantri::create([
                'nim' => $nimBaru,
                'nik_mhs' => $pendaftar->nik_mhs,
                'nama_mhs' => $pendaftar->nama_mhs,
                'tempat_lahir_mhs' => $pendaftar->tempat_lahir_mhs,
                'tanggal_lahir_mhs' => $pendaftar->tanggal_lahir_mhs,
                'jenis_kelamin' => $pendaftar->jenis_kelamin,
                'email_mhs' => $pendaftar->email_mhs,
                'nomer_hp_mhs' => $pendaftar->nomer_hp_mhs,
                'alamat_mhs' => $pendaftar->alamat_mhs,
                'desa' => $pendaftar->desa,
                'kecamatan' => $pendaftar->kecamatan,
                'kabupaten' => $pendaftar->kabupaten,
                'provinsi' => $pendaftar->provinsi,
                'alumni_tbs' => $pendaftar->alumni_tbs,
                'tahun_masuk' => now()->year,
                'status_mahasantri' => 'Aktif',
            ]);

            // Update status pendaftaran
            $pendaftar->update(['status_pendaftar' => 'Sudah Diterima']);

            DB::commit();
            return back()->with('success', 'Verifikasi berhasil! Data dipindahkan ke tabel mahasantri.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal memverifikasi: ' . $e->getMessage());
        }
    }


    public function tampilkanFile(Request $request)
    {
        $path = $request->query('path');

        // Hanya izinkan akses ke folder tertentu
        if (!Str::startsWith($path, 'private/uploads')) {
            abort(403, 'Akses ditolak.');
        }

        $filePath = storage_path('app/' . $path);

        if (!file_exists($filePath)) {
            abort(404, 'File tidak ditemukan.');
        }

        return response()->file($filePath);
    }

}
