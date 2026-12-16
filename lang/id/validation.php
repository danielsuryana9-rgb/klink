<?php

return [
    'required' => ':attribute wajib diisi.',
    'string' => ':attribute harus berupa teks.',
    'email' => ':attribute harus berupa alamat email yang valid.',
    'integer' => ':attribute harus berupa angka bulat.',
    'numeric' => ':attribute harus berupa angka.',
    'date' => ':attribute bukan tanggal yang valid.',
    'array' => ':attribute tidak valid.',
    'boolean' => ':attribute tidak valid.',
    'exists' => ':attribute yang dipilih tidak valid.',
    'in' => ':attribute yang dipilih tidak valid.',
    'unique' => ':attribute sudah dipakai.',
    'before_or_equal' => ':attribute tidak boleh setelah :date.',
    'max' => [
        'string' => ':attribute maksimal :max karakter.',
        'numeric' => ':attribute maksimal :max.',
        'array' => ':attribute maksimal :max item.',
    ],
    'min' => [
        'string' => ':attribute minimal :min karakter.',
        'numeric' => ':attribute minimal :min.',
        'array' => ':attribute minimal :min item.',
    ],
    'attributes' => [
        'no_identitas' => 'Nomor identitas', 'nama' => 'Nama', 'jenis_kelamin' => 'Jenis kelamin',
        'tgl_lahir' => 'Tanggal lahir', 'alamat' => 'Alamat', 'no_telp' => 'No. telepon', 'alergi' => 'Alergi',
        'email' => 'Email', 'password' => 'Kata sandi', 'keluhan' => 'Keluhan', 'hasil_pemeriksaan' => 'Hasil pemeriksaan',
        'diagnosis' => 'Diagnosis', 'alasan_batal' => 'Alasan pembatalan', 'jumlah' => 'Jumlah', 'kode' => 'Kode',
        'harga' => 'Harga', 'stok' => 'Stok', 'satuan' => 'Satuan', 'tarif' => 'Tarif', 'spesialisasi' => 'Spesialisasi',
        'tarif_konsultasi' => 'Tarif konsultasi', 'no_polis' => 'Nomor polis', 'prioritas' => 'Prioritas',
        'persen_tanggungan' => 'Persentase tanggungan', 'perusahaan_asuransi_id' => 'Perusahaan asuransi',
        'menanggung' => 'Komponen yang ditanggung', 'dokter_id' => 'Dokter', 'tanggal' => 'Tanggal', 'status' => 'Status',
        'polis_id' => 'Polis', 'keputusan' => 'Keputusan', 'dokter_tujuan_id' => 'Dokter tujuan',
    ],
];
