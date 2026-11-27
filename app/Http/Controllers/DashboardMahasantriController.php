<?php

namespace App\Http\Controllers;

use App\Models\Mahasantri;
use App\Http\Requests\StoreMahasantriRequest;
use Illuminate\Http\Request;


class DashboardMahasantriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dashboard.mahasantri.index', [
            'mahasantris' => Mahasantri::all(),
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
    public function store(StoreMahasantriRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Mahasantri $mahasantri)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */


    public function edit(Mahasantri $mahasantri)
    {
        return view('dashboard.mahasantri.edit', [
            'mahasantri' => $mahasantri,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mahasantri $mahasantri)
    {
        $validated = $request->validate([
            'nim' => 'required|string|unique:mahasantris,nim,' . $mahasantri->id,
            'nik_mhs' => 'required|string|unique:mahasantris,nik_mhs,' . $mahasantri->id,
            'nama_mhs' => 'required|string|max:255',
            'tempat_lahir_mhs' => 'required|string|max:255',
            'tanggal_lahir_mhs' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'email_mhs' => 'required|email|unique:mahasantris,email_mhs,' . $mahasantri->id,
            'nomer_hp_mhs' => 'required|string|max:20',
            'alamat_mhs' => 'required|string',
            'desa' => 'required|string|max:255',
            'kecamatan' => 'required|string|max:255',
            'kabupaten' => 'required|string|max:255',
            'provinsi' => 'required|string|max:255',
            'alumni_tbs' => 'required|in:Alumni TBS,Dari Luar TBS',
            'tahun_masuk' => 'required|digits:4|integer',
            'status_mahasantri' => 'required|in:Aktif,Cuti,Lulus,Nonaktif',
        ]);


        $mahasantri->update($validated);

        return redirect('/dashboard/mahasantri')->with('success', 'Data mahasantri berhasil diperbarui!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mahasantri $mahasantri)
    {
        $mahasantri->delete();

        return redirect()->route('dashboard.mahasantri.index')
            ->with('success', 'Data mahasantri berhasil dihapus!');
    }

    public function detail(Mahasantri $mahasantri)
    {
        return view('dashboard.mahasantri.detail', [
            'mahasantri' => $mahasantri,
        ]);
    }
}
