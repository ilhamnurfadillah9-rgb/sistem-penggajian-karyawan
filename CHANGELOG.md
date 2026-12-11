# Changelog

## [1.0.0] - 2026-12-11
### Ditambahkan
- Data karyawan (tambah, tampil, hapus) dengan validasi.
- Tunjangan per karyawan (transport, makan, jabatan).
- Perhitungan gaji dan slip gaji (potongan BPJS dan potongan lain-lain).
- Konfigurasi Development, Testing, Production (config/payroll.php).
- 6 skenario pengujian otomatis dan dokumentasi pengujian.

### Diperbaiki
- Gaji bersih tidak lagi bernilai negatif ketika potongan melebihi pendapatan.

### Keputusan
- Dasar potongan BPJS: gaji pokok + tunjangan jabatan (hasil penyelesaian merge conflict).