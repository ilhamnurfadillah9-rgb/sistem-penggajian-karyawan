<?php

namespace App\Services;

use App\Models\Employee;

class PayrollCalculator
{
  public function tarifBpjs(): float
  {
    return (float) config('payroll.tarif_bpjs');
  }

  public function hitungTotalTunjangan(Employee $employee): int
  {
    return (int) $employee->allowances()->sum('nominal');
  }

  public function hitungPotonganBpjs(Employee $employee): int
  {
    // Dasar potongan: gaji pokok ditambah tunjangan jabatan (tunjangan tetap)
    $tunjanganTetap = (int) $employee->allowances()->where('jenis', 'jabatan')->sum('nominal');
    $dasar = $employee->gaji_pokok + $tunjanganTetap;

    return (int) round($dasar * $this->tarifBpjs());
  }

  public function hitungGajiBersih(Employee $employee, int $potonganLain = 0): int
  {
    $hasil = $employee->gaji_pokok
      + $this->hitungTotalTunjangan($employee)
      - $this->hitungPotonganBpjs($employee)
      - $potonganLain;

    // Perbaikan bug: gaji bersih tidak boleh bernilai negatif
    return max(0, $hasil);
  }
}
