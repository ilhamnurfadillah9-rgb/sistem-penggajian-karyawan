@extends('layouts.app')

@section('title', 'Tambah Karyawan')

@section('content')
<h4 class="mb-3">Tambah Karyawan</h4>

<form action="{{ route('employees.store') }}" method="POST" class="card card-body">
    @csrf

    <div class="mb-3">
        <label for="nik" class="form-label">NIK</label>
        <input type="text" id="nik" name="nik" value="{{ old('nik') }}"
               class="form-control @error('nik') is-invalid @enderror">
        @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label for="nama" class="form-label">Nama</label>
        <input type="text" id="nama" name="nama" value="{{ old('nama') }}"
               class="form-control @error('nama') is-invalid @enderror">
        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label for="jabatan" class="form-label">Jabatan</label>
        <input type="text" id="jabatan" name="jabatan" value="{{ old('jabatan') }}"
               class="form-control @error('jabatan') is-invalid @enderror">
        @error('jabatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label for="gaji_pokok" class="form-label">Gaji Pokok (Rp)</label>
        <input type="number" id="gaji_pokok" name="gaji_pokok" value="{{ old('gaji_pokok') }}"
               class="form-control @error('gaji_pokok') is-invalid @enderror">
        @error('gaji_pokok') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('employees.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection