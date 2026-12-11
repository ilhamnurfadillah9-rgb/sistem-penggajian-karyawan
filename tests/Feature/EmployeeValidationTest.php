<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeValidationTest extends TestCase
{
  use RefreshDatabase;

  // TC-06: NIK kosong dan gaji negatif ditolak
  public function test_tc06_nik_kosong_dan_gaji_negatif_ditolak(): void
  {
    $response = $this->post(route('employees.store'), [
      'nik'        => '',
      'nama'       => 'Budi',
      'jabatan'    => 'Staf',
      'gaji_pokok' => -100,
    ]);

    $response->assertSessionHasErrors(['nik', 'gaji_pokok']);
    $this->assertDatabaseCount('employees', 0);
  }
}
