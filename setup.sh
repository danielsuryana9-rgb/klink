#!/usr/bin/env bash
set -e
echo "==> Memasang dependensi (butuh Composer + PHP 8.2+)"
composer install --no-interaction
echo "PERINGATAN: migrate:fresh akan menghapus seluruh data pada database yang dikonfigurasi."
read -r -p "Lanjutkan reset database? [y/N] " confirm
case "$confirm" in
    [yY]|[yY][eE][sS]) ;;
    *) echo "Setup dibatalkan; database tidak diubah."; exit 1 ;;
esac
[ -f database/database.sqlite ] || touch database/database.sqlite
echo "==> Membuat tabel dan data contoh"
php artisan migrate:fresh --seed --force
echo "==> Selesai. Menjalankan server di http://localhost:8000"
php artisan serve
