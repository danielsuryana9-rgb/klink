# Sistem Informasi Klinik Sehat Bersama

Laravel 11 + SQLite + Tailwind (CDN) + Alpine.js. Dibuat untuk UTS Ganjil 2026-2027, D3 Manajemen Informatika, Polinema Kediri.
Fokus: **database** (22 tabel) dan **desain UI/UX**. Seluruh antarmuka berbahasa Indonesia.

## Cara menjalankan (±3 menit)

Syarat: **PHP 8.2+** (ekstensi `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`), **Composer**, dan **internet** (Tailwind, Alpine, dan font dimuat dari CDN).
XAMPP/Laragon sudah cukup.

```bash
# Windows: klik dua kali setup.bat   |   Linux/Mac: ./setup.sh
# atau manual:
composer install
php artisan migrate:fresh --seed
php artisan serve
```
Buka http://localhost:8000

**Perhatian:** `migrate:fresh` menghapus seluruh data database sebelum membuat ulang tabel dan data contoh. Skrip `setup.bat`/`setup.sh` selalu meminta konfirmasi sebelum reset. Jalankan perintah reset manual tersebut hanya jika memang ingin menghapus data.

Folder `vendor/` tidak disertakan di ZIP, jadi `composer install` wajib dijalankan sekali. `.env` sudah berisi `APP_KEY`.
Untuk MySQL: ubah `DB_CONNECTION=mysql` dan isi `DB_*` di `.env`, buat database kosong, lalu jalankan `php artisan migrate:fresh --seed`.

## Akun contoh (kata sandi: `password`)

| Peran | Email |
|---|---|
| Petugas Administrasi | admin@klinik.test |
| Dokter (dr. Rahma Wulandari) | dokter1@klinik.test (dokter1 s.d. dokter6) |
| Petugas Kasir | kasir@klinik.test |

Halaman login punya tombol pengisi otomatis.

## Pemetaan ke soal UTS

| Kebutuhan soal | Di mana |
|---|---|
| Daftar via petugas, cari pasien dari No. identitas, pasien lama/baru, catat keluhan per kunjungan | Menu **Pendaftaran** |
| Pasien daftar berkali-kali, ke dokter berbeda | tabel `kunjungan` (1 pasien : N kunjungan) |
| Jadwal praktik vs kehadiran dokter | `jadwal_praktik` (rencana) dan `kehadiran_dokter` (fakta per tanggal); menu **Kehadiran dokter** |
| Dokter tidak hadir, pasien dipindahkan dan dicatat | Menu **Kehadiran dokter**, tabel `pemindahan_pasien` |
| Petugas mencatat keluhan saat pendaftaran; dokter mencatat hasil pemeriksaan, diagnosis, tindakan, dan catatan | Menu **Pendaftaran** dan **Antrean saya** |
| Banyak diagnosis dan tindakan per kunjungan | `kunjungan_diagnosis`, `kunjungan_tindakan` |
| Resep, banyak obat, stok habis tetap bisa disimpan | `resep`, `detail_resep`; peringatan di form dokter |
| Hitung biaya (daftar, periksa, tindakan, obat) | Kasir > Buat tagihan, tabel `tagihan` + `detail_tagihan` |
| Tunai atau asuransi; total, ditanggung asuransi, ditanggung pasien; uang tunai berlebih menghasilkan kembalian | `pembayaran`, `klaim_asuransi`, `klaim_detail` |
| Klaim ditolak menjadi Belum Lunas | `TagihanService::hitungUlang` |
| Kasir hanya bisa tutup bila semua status jelas | `TagihanService::tutup` + daftar syarat di halaman kasir |

### 7 kondisi khusus

1. **Dokter tidak hadir**: tandai di Kehadiran dokter, lalu pindahkan satu per satu atau semua. Tercatat di `pemindahan_pasien`.
2. **Obat stok habis**: peringatan muncul saat dokter memilih obat dan setelah menyimpan. Resep tetap tersimpan (Amoxicillin sengaja stok 0).
3. **Dua asuransi**: pasien Dewi Lestari punya polis Primer dan Sekunder. Klaim ke primer dulu, sisanya baru ke sekunder.
4. **Klaim hanya sebagian tindakan**: klaim dihitung per item. Tindakan bertanda non-asuransi (mis. Peeling kimia) masuk tanggungan pasien.
5. **Pasien batal**: tombol Batalkan di detail kunjungan. Status Batal + alasan + waktu, tanpa tagihan.
6. **Diagnosis diubah setelah tagihan**: dokter membuka pasien dari daftar "Sudah diperiksa", wajib mengisi alasan. Tercatat di `riwayat_perubahan_diagnosis` dan tagihan direvisi. Transaksi yang sudah ditutup ditolak.
7. **Resep belum ditebus**: biaya obat baru masuk tagihan setelah kasir menekan Tebus obat. Transaksi tidak bisa ditutup selama resep masih berstatus Dibuat.

## Skenario demo cepat
1. Login **admin** > Kehadiran dokter > tandai dokter pertama *Tidak Hadir* > Pindahkan semua.
2. Login **dokter** (dokter yang menerima pasien) > Panggil > isi diagnosis, tindakan, resep (coba Amoxicillin) > Simpan.
3. Login **kasir** > Buka pasien > Buat tagihan > Tebus obat > Ajukan klaim > Catat keputusan > bayar sisa tunai > Tutup transaksi.

Seeder membuat 6 dokter (setiap hari ada minimal 2 dokter berjadwal) dan 5 kunjungan contoh untuk hari ini.
Jika hari ini tidak ada dokter yang berjadwal, daftarkan kunjungan manual di menu Pendaftaran.

## Struktur
- `database/migrations`: 4 file migrasi (master, kunjungan, resep, tagihan) + tabel bawaan Laravel
- `app/Models`: 22 model
- `app/Services`: aturan bisnis (Pendaftaran, Pemeriksaan, Tagihan, Klaim)
- `resources/views`: tampilan Blade; `docs/ERD.md`: ERD (Mermaid)

## Asumsi
Tebus obat dilakukan kasir; biaya pendaftaran tetap Rp15.000 (`config/klinik.php`); pendaftaran yang dibatalkan tidak dikenai biaya; keputusan perusahaan asuransi disimulasikan dengan kasir mencatat hasilnya.
