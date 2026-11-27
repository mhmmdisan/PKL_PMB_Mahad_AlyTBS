@extends('dashboard.layouts.main')

@section('container')
<div class="d-flex mb-4 heading-pertemuan">
    <h1 class="h5 text-gray-800 font-italic"> Mahasantri</h1>
</div>
<hr class="mb-4">
<h1 class="h3 mb-2 text-gray-800">Data Mahasantri</h1>

@if (session()->has('success'))
<div class="alert alert-success" role="alert">
    {{ session('success') }}
</div>
@elseif (session()->has('gagal'))
<div class="alert alert-danger" role="alert">
    {{ session('gagal') }}
</div>
@endif

<div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>NIM</th>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>Jenis Kelamin</th>
                        <th>Alumni</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($mahasantris as $mahasantri)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $mahasantri->nim }}</td>
                        <td>{{ $mahasantri->nik_mhs }}</td>
                        <td>{{ $mahasantri->nama_mhs }}</td>
                        <td>{{ $mahasantri->jenis_kelamin }}</td>
                        <td>{{ $mahasantri->alumni_tbs }}</td>
                        <td>{{ $mahasantri->status_mahasantri }}</td>
                        <td class="text-center">
                            <a href="/dashboard/mahasantri/{{ $mahasantri->id }}/detail"
                                class="btn btn-sm btn-info">Detail</a>
                            <a href="/dashboard/mahasantri/{{ $mahasantri->id }}/edit" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection