<?php

use Carbon\Carbon;

if (! function_exists('rupiah')) {
    function rupiah($angka): string
    {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    }
}

if (! function_exists('tgl')) {
    function tgl($tanggal, string $format = 'D MMM Y'): string
    {
        if (! $tanggal) {
            return '-';
        }

        return Carbon::parse($tanggal)->locale('id')->isoFormat($format);
    }
}

if (! function_exists('jam')) {
    function jam($waktu): string
    {
        return $waktu ? substr((string) $waktu, 0, 5) : '-';
    }
}
