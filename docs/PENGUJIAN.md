# Dokumentasi Pengujian

Pengujian dijalankan dengan `php artisan test` (lingkungan Testing, SQLite in-memory).

| ID | Fungsi | Langkah | Hasil diharapkan | Hasil aktual |
|---|---|---|---|---|
| TC-01 | Hitung gaji tanpa tunjangan | Gaji pokok 5.000.000 | BPJS 50.000, bersih 4.950.000 | Lulus |
| TC-02 | Tunjangan transport + makan | Pokok 5.000.000, transport 500.000, makan 300.000 | Tunjangan 800.000, BPJS 50.000, bersih 5.750.000 | Lulus |
| TC-03 | Dengan tunjangan jabatan | TC-02 + jabatan 1.000.000 | Tunjangan 1.800.000, BPJS 60.000, bersih 6.740.000 | Lulus |
| TC-04 | Kombinasi tunjangan dan potongan lain | TC-02 + potongan lain 1.000.000 | Bersih 4.750.000 | Lulus |
| TC-05 | Potongan melebihi pendapatan | Pokok 1.000.000, potongan lain 2.000.000 | Bersih 0 (tidak negatif) | Gagal (-1.010.000), Lulus setelah perbaikan |
| TC-06 | Validasi tambah karyawan | NIK kosong, gaji -100 | Ditolak, data tidak tersimpan | Lulus |

## Bug yang ditemukan
- **Gejala:** gaji bersih bernilai negatif ketika potongan lain-lain melebihi pendapatan (TC-05 gagal).
- **Penyebab:** hitungGajiBersih() tidak membatasi hasil minimum.
- **Perbaikan:** hasil dibatasi minimal 0 dengan max(0, ...).
- **Uji ulang:** seluruh test lulus.