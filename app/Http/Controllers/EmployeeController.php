<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::orderBy('nama')->get();
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nik'        => ['required', 'string', 'max:20', 'unique:employees,nik'],
            'nama'       => ['required', 'string', 'max:100'],
            'jabatan'    => ['required', 'string', 'max:100'],
            'gaji_pokok' => ['required', 'integer', 'min:0'],
        ]);

        Employee::create($data);

        return redirect()->route('employees.index')
            ->with('success', 'Data karyawan berhasil ditambahkan.');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Data karyawan berhasil dihapus.');
    }
}
