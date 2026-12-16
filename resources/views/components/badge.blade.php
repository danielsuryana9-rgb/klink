@props(['s'])
@php
$warna = [
 'Terdaftar' => 'bg-sky-100 text-sky-800', 'Dipindahkan' => 'bg-amber-100 text-amber-800', 'Diperiksa' => 'bg-teal-100 text-teal-800',
 'Selesai' => 'bg-slate-200 text-slate-700', 'Batal' => 'bg-rose-100 text-rose-700',
 'Hadir' => 'bg-emerald-100 text-emerald-800', 'Tidak Hadir' => 'bg-rose-100 text-rose-700',
 'Dibuat' => 'bg-amber-100 text-amber-800', 'Ditebus' => 'bg-emerald-100 text-emerald-800',
 'Lunas' => 'bg-emerald-100 text-emerald-800', 'Belum Lunas' => 'bg-rose-100 text-rose-700',
 'Menunggu Klaim' => 'bg-amber-100 text-amber-800', 'Belum Dibayar' => 'bg-slate-200 text-slate-700',
 'Terbuka' => 'bg-sky-100 text-sky-800', 'Ditutup' => 'bg-slate-700 text-white',
 'Diajukan' => 'bg-amber-100 text-amber-800', 'Disetujui' => 'bg-emerald-100 text-emerald-800',
 'Sebagian' => 'bg-orange-100 text-orange-800', 'Ditolak' => 'bg-rose-100 text-rose-700',
 'Tersedia' => 'bg-emerald-100 text-emerald-800', 'Tidak Tersedia' => 'bg-rose-100 text-rose-700',
 'Primer' => 'bg-teal-100 text-teal-800', 'Sekunder' => 'bg-violet-100 text-violet-800',
];
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold whitespace-nowrap ' . ($warna[$s] ?? 'bg-slate-100 text-slate-700')]) }}>{{ $s }}</span>
