<?php

return [
    'nama' => 'Klinik Sehat Bersama',
    'alamat' => 'Kediri, Jawa Timur',

    // Biaya tetap yang dikenakan pada setiap kunjungan yang diperiksa.
    'biaya_pendaftaran' => 15000,

    // Kebijakan kondisi khusus #5: pasien batal setelah daftar.
    // 0 = pendaftaran yang dibatalkan tidak dikenai biaya dan tidak punya tagihan.
    'biaya_pendaftaran_batal' => 0,

    'hari' => [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'],
    'jenis_biaya' => ['Daftar' => 'Pendaftaran', 'Periksa' => 'Pemeriksaan', 'Tindakan' => 'Tindakan', 'Obat' => 'Obat'],
];
