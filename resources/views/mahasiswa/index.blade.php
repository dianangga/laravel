@extends('layouts.app')

@section('content')
<h2>Daftar Mahasiswa</h2>

{{-- Form Pencarian --}}
<form method="GET" class="row mb-3">
    <div class="col-md-4">
        <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari NIM / Nama">
    </div>
    <div class="col-md-2">
        <button class="btn btn-primary">Cari</button>
    </div>
    <div class="col-md-2">
        <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Reset</a>
    </div>
</form>

{{-- Tombol Tambah --}}
<a href="{{ route('mahasiswa.create') }}" class="btn btn-success mb-3">Tambah Mahasiswa</a>

{{-- Pesan Sukses --}}
@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

{{-- Tabel --}}
<table class="table table-bordered">
    <thead>
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Tanggal Lahir</th>
            <th>Program Studi</th>
            <th width="150px">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($mahasiswas as $m)
        <tr>
            <td>{{ $m->nim }}</td>
            <td>{{ $m->nama }}</td>
            <td>{{ $m->alamat }}</td>
            <td>{{ $m->tanggal_lahir }}</td>
            <td>{{ $m->program_studi }}</td>
            <td>
                <a href="{{ route('mahasiswa.edit', $m->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('mahasiswa.destroy', $m->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center">Tidak ada data</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{-- Pagination --}}
{{ $mahasiswas->links() }}
@endsection
