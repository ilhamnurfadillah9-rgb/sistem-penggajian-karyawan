<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Services\PayrollCalculator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PayrollCalculatorTest extends TestCase
{
  use RefreshDatabase;

  private function buatKaryawan(int $gajiPokok, array $tunjangan = []): Employee
  {
    $employee = Employee::create([
      'nik'        => 'T' . uniqid(),
      'nama'       => 'Karyawan Uji',
      'jabatan'    => 'Staf',
      'gaji_pokok' => $gajiPokok,
    ]);

    foreach ($tunjangan as $jenis => $nominal) {
      $employee->allowances()->create(['jenis' => $jenis, 'nominal' => $nominal]);
    }

    return $employee;
  }

  // TC-01: gaji pokok saja
  public function test_tc01_gaji_pokok_tanpa_tunjangan(): void
  {
    $calc = new PayrollCalculator();
    $e = $this->buatKaryawan(5000000);

    $this->assertSame(0, $calc->hitungTotalTunjangan($e));
    $this->assertSame(50000, $calc->hitungPotonganBpjs($e));
    $this->assertSame(4950000, $calc->hitungGajiBersih($e));
  }

  // TC-02: transport + makan tidak menambah dasar BPJS
  public function test_tc02_tunjangan_transport_dan_makan(): void
  {
    $calc = new PayrollCalculator();
    $e = $this->buatKaryawan(5000000, ['transport' => 500000, 'makan' => 300000]);

    $this->assertSame(800000, $calc->hitungTotalTunjangan($e));
    $this->assertSame(50000, $calc->hitungPotonganBpjs($e));
    $this->assertSame(5750000, $calc->hitungGajiBersih($e));
  }

  // TC-03: tunjangan jabatan menambah dasar BPJS
  public function test_tc03_dengan_tunjangan_jabatan(): void
  {
    $calc = new PayrollCalculator();
    $e = $this->buatKaryawan(5000000, ['transport' => 500000, 'makan' => 300000, 'jabatan' => 1000000]);

    $this->assertSame(1800000, $calc->hitungTotalTunjangan($e));
    $this->assertSame(60000, $calc->hitungPotonganBpjs($e));
    $this->assertSame(6740000, $calc->hitungGajiBersih($e));
  }

  // TC-04: kombinasi tunjangan dan potongan lain
  public function test_tc04_kombinasi_tunjangan_dan_potongan_lain(): void
  {
    $calc = new PayrollCalculator();
    $e = $this->buatKaryawan(5000000, ['transport' => 500000, 'makan' => 300000]);

    $this->assertSame(4750000, $calc->hitungGajiBersih($e, 1000000));
  }

  // TC-05: gaji bersih tidak boleh negatif
  public function test_tc05_gaji_bersih_tidak_boleh_negatif(): void
  {
    $calc = new PayrollCalculator();
    $e = $this->buatKaryawan(1000000);

    $this->assertSame(0, $calc->hitungGajiBersih($e, 2000000));
  }
}
