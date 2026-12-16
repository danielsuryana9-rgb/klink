@echo off
echo ==^> Memasang dependensi (butuh Composer + PHP 8.2+)
call composer install --no-interaction
if errorlevel 1 exit /b %errorlevel%
echo PERINGATAN: migrate:fresh akan menghapus seluruh data pada database yang dikonfigurasi.
choice /C YN /N /M "Lanjutkan reset database? [Y/N] "
if errorlevel 2 exit /b 1
if not exist database\database.sqlite type nul > database\database.sqlite
echo ==^> Membuat tabel dan data contoh
php artisan migrate:fresh --seed --force
if errorlevel 1 exit /b %errorlevel%
echo ==^> Selesai. Menjalankan server di http://localhost:8000
php artisan serve
