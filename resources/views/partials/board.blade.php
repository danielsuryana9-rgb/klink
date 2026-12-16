{{-- Papan antrean: kolom per dokter berjadwal. Perlu $dokterList dan $kunjunganHariIni (grup per dokter_id). --}}
@if ($dokterList->isEmpty())
    <div class="card p-8 text-center text-muted">Tidak ada dokter yang berjadwal hari ini.</div>
@else
<div class="grid md:grid-cols-2 xl:grid-cols-3 gap-6">
    @foreach ($dokterList as $d)
        @php
            $daftar = ($kunjunganHariIni[$d->id] ?? collect())->where('status', '!=', 'Batal');
            $berikut = $daftar->whereIn('status', ['Terdaftar', 'Dipindahkan'])->first();
        @endphp
        <section>
            <div class="flex items-start justify-between gap-2 mb-3">
                <div>
                    <h3 class="font-display font-bold text-lg leading-tight">{{ $d->nama }}</h3>
                    <p class="text-sm text-muted">{{ $d->spesialisasi }} · {{ jam($d->jadwal_hari?->jam_mulai) }}–{{ jam($d->jadwal_hari?->jam_selesai) }}</p>
                </div>
                <x-badge :s="$d->status_hari" />
            </div>
            <div class="space-y-3">
                @forelse ($daftar as $k)
                    @php $selesai = in_array($k->status, ['Diperiksa', 'Selesai']); $aktif = $berikut && $berikut->id === $k->id && $d->status_hari === 'Hadir'; @endphp
                    <a href="{{ route('kunjungan.show', $k) }}" class="tiket {{ $selesai ? 'selesai' : '' }} {{ $aktif ? 'aktif berdenyut' : '' }} hover:border-brand-500 transition">
                        <div class="no">{{ str_pad($k->no_antrian, 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="px-4 py-3 min-w-0 flex-1">
                            <div class="font-semibold truncate">{{ $k->pasien->nama }}</div>
                            <div class="mt-1"><x-badge :s="$k->status" /></div>
                        </div>
                    </a>
                @empty
                    <div class="rounded-xl border border-dashed border-line px-4 py-6 text-center text-sm text-muted">
                        {{ $d->status_hari === 'Hadir' ? 'Belum ada pasien terdaftar.' : 'Dokter tidak hadir.' }}
                    </div>
                @endforelse
            </div>
        </section>
    @endforeach
</div>
@endif
