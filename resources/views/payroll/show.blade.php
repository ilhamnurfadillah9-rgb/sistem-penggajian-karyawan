@extends('layouts.app')

@section('title', 'Slip Gaji')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Slip Gaji: {{ $employee->nama }} ({{ $employee->nik }})</h4>
    <a href="{{ route('employees.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<form method="GET" action="{{ route('employees.payroll', $employee) }}" class="card card-body mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-md-6">
            <label for="potongan_lain" class="form-label">Potongan Lain-lain (kasbon/pinjaman, Rp)</label>
            <input type="number" id="potongan_lain" name="potongan_lain"
                   value="{{ request('potongan_lain', 0) }}"
                   class="form-control @error('potongan_lain') is-invalid @enderror">
            @error('potongan_lain') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary w-100">Hitung Ulang</button>
        </div>
    </div>
</form>

<div class="card card-body">
    <p class="mb-1"><strong>Jabatan:</strong> {{ $employee->jabatan }}</p>
    <hr>
    <table class="table table-sm mb-0">
        <tr>
            <td>Gaji Pokok</td>
            <td class="text-end">Rp {{ number_format($slip['gaji_pokok'], 0, ',', '.') }}</td>
        </tr>
        @foreach ($allowances as $allowance)
            <tr>
                <td class="ps-4">Tunjangan {{ ucfirst($allowance->jenis) }}</td>
                <td class="text-end">Rp {{ number_format($allowance->nominal, 0, ',', '.') }}</td>
            </tr>
        @endforeach
        <tr>
            <td>Total Tunjangan</td>
            <td class="text-end">Rp {{ number_format($slip['total_tunjangan'], 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Potongan BPJS (1% gaji pokok + tunjangan jabatan)</td>
            <td class="text-end text-danger">- Rp {{ number_format($slip['potongan_bpjs'], 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Potongan Lain-lain</td>
            <td class="text-end text-danger">- Rp {{ number_format($slip['potongan_lain'], 0, ',', '.') }}</td>
        </tr>
        <tr class="table-primary">
            <th>Gaji Bersih</th>
            <th class="text-end">Rp {{ number_format($slip['gaji_bersih'], 0, ',', '.') }}</th>
        </tr>
    </table>
</div>
@endsection