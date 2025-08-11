@extends('layouts.app')

@section('content')
<h2>Edit Mahasiswa</h2>

<form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>NIM</label>
        <input type="text" name="nim" value="{{ old('nim', $mahasiswa->nim) }}" class="form-control">
        @error('nim') <div class="text-danger">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" value="{{ old('nama', $mahasiswa->nama) }}" class="form-control">
        @error('nama') <div class="text-danger">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control">{{ old('alamat', $mahasiswa->alamat) }}</textarea>
        @error('alamat') <div class="text-danger">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label>Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $mahasiswa->tanggal_lahir) }}" class="form-control">
        @error('tanggal_lahir') <div class="text-danger">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label>Program Studi</label>
        <input type="text" name="program_studi" value="{{ old('program_studi', $mahasiswa->program_studi) }}" class="form-control">
        @error('program_studi') <div class="text-danger">{{ $message }}</div> @enderror
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
