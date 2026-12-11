<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Services\PayrollCalculator;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    public function show(Request $request, Employee $employee, PayrollCalculator $calculator)
    {
        $validated = $request->validate([
            'potongan_lain' => ['nullable', 'integer', 'min:0'],
        ]);

        $potonganLain = (int) ($validated['potongan_lain'] ?? 0);
        $allowances = $employee->allowances()->get();

        $slip = [
            'gaji_pokok'      => $employee->gaji_pokok,
            'total_tunjangan' => $calculator->hitungTotalTunjangan($employee),
            'potongan_bpjs'   => $calculator->hitungPotonganBpjs($employee),
            'potongan_lain'   => $potonganLain,
            'gaji_bersih'     => $calculator->hitungGajiBersih($employee, $potonganLain),
        ];

        return view('payroll.show', compact('employee', 'allowances', 'slip'));
    }
}
