@extends('dashboard.layouts.main')

@section('container')
<div class="d-flex  mb-4 heading-pertemuan ">
    <h1 class="h5 text-gray-800 font-italic"> Pendaftar</h1>
    <div></div>
</div>
<hr class="mb-4">

<h1 class="h3 mb-2 text-gray-800">Data Pendaftar</h1>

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
                        <th>Nik</th>
                        <th>Nama</th>
                        <th>Alumni</th>
                        <th>Dokumen</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pendaftarans as $pendaftar)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $pendaftar->nik_mhs }}</td>
                        <td>{{ $pendaftar->nama_mhs }}</td>
                        <td>{{ $pendaftar->alumni_tbs }}</td>
                        <td>
                            @if ($pendaftar->foto_3x4)
                            <a href="#" data-toggle="modal" data-target="#modalFoto3x4{{ $pendaftar->id }}">Foto
                                3x4</a><br>
                            @endif
                            @if ($pendaftar->foto_ktp)
                            <a href="#" data-toggle="modal" data-target="#modalKtp{{ $pendaftar->id }}">KTP</a><br>
                            @endif
                            @if ($pendaftar->kk_file)
                            <a href="#" data-toggle="modal" data-target="#modalKk{{ $pendaftar->id }}">KK</a><br>
                            @endif
                            @if ($pendaftar->ijazah_file)
                            <a href="#" data-toggle="modal" data-target="#modalIjazah{{ $pendaftar->id }}">Ijazah</a>
                            @endif
                        </td>
                        <td class="text-center">
                            @if ($pendaftar->status_pendaftar == 'Sudah Diterima')
                            <a class="btn btn-sm btn-success">{{ $pendaftar->status_pendaftar }}</a>
                            @else
                            <a class="btn btn-sm btn-danger">{{ $pendaftar->status_pendaftar }}</a>
                            @endif
                        </td>
                        <td class="text-center">
                            <form action="/dashboard/pendaftar/{{ $pendaftar->id }}/verifikasi" method="post"
                                class="d-inline">
                                @method('put')
                                @csrf
                                <button class="btn btn-sm btn-primary"
                                    onclick="return confirm('Verifikasi pendaftar ini?')">
                                    Verifikasi
                                </button>
                            </form>
                            <a href="/dashboard/pendaftar/{{ $pendaftar->id }}/edit" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="/dashboard/pendaftar/{{ $pendaftar->id }}" method="post" class="d-inline">
                                @method('delete')
                                @csrf
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

{{-- Modal Preview Dokumen --}}
@foreach ($pendaftarans as $pendaftar)
{{-- Modal Foto 3x4 --}}
<div class="modal fade" id="modalFoto3x4{{ $pendaftar->id }}" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Foto 3x4</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body text-center">
                <img src="{{ route('pendaftar.tampilkanFile', ['path' => 'private/' . $pendaftar->foto_3x4]) }}"
                    class="img-fluid border" alt="Foto 3x4">
            </div>
        </div>
    </div>
</div>

{{-- Modal KTP --}}
<div class="modal fade" id="modalKtp{{ $pendaftar->id }}" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Foto KTP</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body text-center">
                <img src="{{ route('pendaftar.tampilkanFile', ['path' => 'private/' . $pendaftar->foto_ktp]) }}"
                    class="img-fluid border" alt="KTP">


            </div>
        </div>
    </div>
</div>

{{-- Modal KK --}}
<div class="modal fade" id="modalKk{{ $pendaftar->id }}" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Kartu Keluarga</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body text-center">
                <img src="{{ route('pendaftar.tampilkanFile', ['path' => 'private/' . $pendaftar->foto_3x4]) }}"
                    class="img-fluid border" alt="KTP">
            </div>
        </div>
    </div>
</div>

{{-- Modal Ijazah --}}
<div class="modal fade" id="modalIjazah{{ $pendaftar->id }}" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ijazah</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body text-center">
                <img src="{{ route('pendaftar.tampilkanFile', ['path' => 'private/' . $pendaftar->ijazah_file]) }}"
                    class="img-fluid border" alt="KTP">
            </div>
        </div>
    </div>
</div>
@endforeach