<?php

namespace App\Services;

use App\Models\Employee;

class PayrollCalculator
{
  public const TARIF_BPJS = 0.01;

  public function hitungTotalTunjangan(Employee $employee): int
  {
    return (int) $employee->allowances()->sum('nominal');
  }

  public function hitungPotonganBpjs(Employee $employee): int
  {
    // Dasar potongan: gaji pokok ditambah seluruh tunjangan
    $dasar = $employee->gaji_pokok + $this->hitungTotalTunjangan($employee);

    return (int) round($dasar * self::TARIF_BPJS);
  }

  public function hitungGajiBersih(Employee $employee): int
  {
    return $employee->gaji_pokok
      + $this->hitungTotalTunjangan($employee)
      - $this->hitungPotonganBpjs($employee);
  }
}
