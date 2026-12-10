<?php

namespace App\Http\Controllers;

use App\Models\Allowance;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AllowanceController extends Controller
{
    public function index(Employee $employee)
    {
        $allowances = $employee->allowances()->latest()->get();
        return view('allowances.index', compact('employee', 'allowances'));
    }

    public function store(Request $request, Employee $employee)
    {
        $data = $request->validate([
            'jenis'   => ['required', Rule::in(Allowance::JENIS)],
            'nominal' => ['required', 'integer', 'min:0'],
        ]);

        $employee->allowances()->create($data);

        return redirect()->route('employees.allowances.index', $employee)
            ->with('success', 'Tunjangan berhasil ditambahkan.');
    }

    public function destroy(Employee $employee, Allowance $allowance)
    {
        abort_unless($allowance->employee_id === $employee->id, 404);

        $allowance->delete();

        return redirect()->route('employees.allowances.index', $employee)
            ->with('success', 'Tunjangan berhasil dihapus.');
    }
}
