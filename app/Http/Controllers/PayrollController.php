<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Services\PayrollCalculator;

class PayrollController extends Controller
{
    public function show(Employee $employee, PayrollCalculator $calculator)
    {
        $allowances = $employee->allowances()->get();

        $slip = [
            'gaji_pokok'      => $employee->gaji_pokok,
            'total_tunjangan' => $calculator->hitungTotalTunjangan($employee),
            'potongan_bpjs'   => $calculator->hitungPotonganBpjs($employee),
            'gaji_bersih'     => $calculator->hitungGajiBersih($employee),
        ];

        return view('payroll.show', compact('employee', 'allowances', 'slip'));
    }
}
