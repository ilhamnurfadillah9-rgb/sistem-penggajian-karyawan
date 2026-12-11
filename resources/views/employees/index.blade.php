@extends('layouts.app')

@section('title', 'Data Karyawan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Karyawan</h4>
    <a href="{{ route('employees.create') }}" class="btn btn-primary">Tambah Karyawan</a>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-striped bg-white">
        <thead class="table-primary">
            <tr>
                <th>No</th>
                <th>NIK</th>
                <th>Nama</th>
                <th>Jabatan</th>
                <th class="text-end">Gaji Pokok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($employees as $employee)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $employee->nik }}</td>
                    <td>{{ $employee->nama }}</td>
                    <td>{{ $employee->jabatan }}</td>
                    <td class="text-end">Rp {{ number_format($employee->gaji_pokok, 0, ',', '.') }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('employees.allowances.index', $employee) }}"
                               class="btn btn-sm btn-info">Tunjangan</a>
                               <a href="{{ route('employees.payroll', $employee) }}"
   class="btn btn-sm btn-success">Slip Gaji</a>
                            <form action="{{ route('employees.destroy', $employee) }}" method="POST"
                                  onsubmit="return confirm('Hapus data karyawan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Belum ada data karyawan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection