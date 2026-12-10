@extends('layouts.app')

@section('title', 'Tunjangan Karyawan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Tunjangan: {{ $employee->nama }} ({{ $employee->nik }})</h4>
    <a href="{{ route('employees.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<form action="{{ route('employees.allowances.store', $employee) }}" method="POST" class="card card-body mb-4">
    @csrf
    <div class="row g-3">
        <div class="col-md-5">
            <label for="jenis" class="form-label">Jenis Tunjangan</label>
            <select id="jenis" name="jenis" class="form-select @error('jenis') is-invalid @enderror">
                <option value="">-- Pilih --</option>
                @foreach (\App\Models\Allowance::JENIS as $jenis)
                    <option value="{{ $jenis }}" @selected(old('jenis') === $jenis)>{{ ucfirst($jenis) }}</option>
                @endforeach
            </select>
            @error('jenis') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-5">
            <label for="nominal" class="form-label">Nominal (Rp)</label>
            <input type="number" id="nominal" name="nominal" value="{{ old('nominal') }}"
                   class="form-control @error('nominal') is-invalid @enderror">
            @error('nominal') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">Tambah</button>
        </div>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-bordered table-striped bg-white">
        <thead class="table-primary">
            <tr>
                <th>No</th>
                <th>Jenis</th>
                <th class="text-end">Nominal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($allowances as $allowance)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ ucfirst($allowance->jenis) }}</td>
                    <td class="text-end">Rp {{ number_format($allowance->nominal, 0, ',', '.') }}</td>
                    <td>
                        <form action="{{ route('employees.allowances.destroy', [$employee, $allowance]) }}" method="POST"
                              onsubmit="return confirm('Hapus tunjangan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">Belum ada tunjangan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection