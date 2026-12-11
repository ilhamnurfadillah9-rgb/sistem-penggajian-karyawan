@extends('layouts.app')

@section('title', 'Slip Gaji')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Slip Gaji: {{ $employee->nama }} ({{ $employee->nik }})</h4>
    <a href="{{ route('employees.index') }}" class="btn btn-secondary">Kembali</a>
</div>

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
            <td>Potongan BPJS (1% gaji pokok)</td>
            <td class="text-end text-danger">- Rp {{ number_format($slip['potongan_bpjs'], 0, ',', '.') }}</td>
        </tr>
        <tr class="table-primary">
            <th>Gaji Bersih</th>
            <th class="text-end">Rp {{ number_format($slip['gaji_bersih'], 0, ',', '.') }}</th>
        </tr>
    </table>
</div>
@endsection