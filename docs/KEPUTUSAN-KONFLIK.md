# Catatan Penyelesaian Merge Conflict

**File:** app/Services/PayrollCalculator.php (method hitungPotonganBpjs)

## Penyebab
Dua branch mengubah baris yang sama dari versi dasar yang sama:
- gaji-bpjs-pokok: dasar potongan = gaji pokok
- gaji-bpjs-bruto: dasar potongan = gaji pokok + seluruh tunjangan

## Keputusan
Dasar potongan BPJS = gaji pokok + tunjangan jabatan (tunjangan tetap).
Tunjangan transport dan makan tidak dihitung karena bersifat variabel.

## Dampak pada perhitungan
- Tanpa tunjangan jabatan: potongan = 1% gaji pokok.
- Dengan tunjangan jabatan: potongan naik sebesar 1% dari tunjangan tersebut.