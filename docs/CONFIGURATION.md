# Dokumentasi Configuration Management

## Perbedaan lingkungan
| Aspek | Development | Testing | Production |
|---|---|---|---|
| File | .env (dari .env.example) | .env.testing | .env (dari .env.production.example) |
| APP_ENV | local | testing | production |
| APP_DEBUG | true | true | false |
| LOG_LEVEL | debug | debug | error |
| Database | MySQL lokal (sistem_penggajian) | SQLite in-memory | MySQL server produksi |
| Data | Data simulasi | Dibuat di dalam test | Data nyata, tanpa data simulasi |

## Cara menggunakan
- Development: salin .env.example menjadi .env, isi sesuai lokal, jalankan php artisan key:generate.
- Testing: php artisan test (otomatis memakai .env.testing).
- Production: salin .env.production.example menjadi .env di server, isi nilai rahasia di server.

## Pengelolaan informasi sensitif
- .env dan .env.production diabaikan lewat .gitignore, tidak pernah masuk repository.
- Yang di-commit hanya template (*.example) dan .env.testing yang tidak berisi kredensial asli.
- APP_KEY pada .env.testing dibuat khusus untuk testing.

## Dokumentasi .gitignore
- /vendor, /node_modules: dependensi, dipasang ulang lewat composer dan npm.
- .env, .env.backup, .env.production: berisi kredensial.
- /storage/*.key, /auth.json: kunci dan kredensial lain.
- /.idea, /.vscode: pengaturan editor lokal.

## Parameter yang dikelola lewat konfigurasi
- PAYROLL_TARIF_BPJS (config/payroll.php): tarif potongan BPJS, default 0.01.

## Riwayat perubahan konfigurasi
- Tarif BPJS dipindah dari konstanta di PayrollCalculator ke config/payroll.php agar dapat diatur per lingkungan.
- Ditambahkan .env.testing dan .env.production.example.