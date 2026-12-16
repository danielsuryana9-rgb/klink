@extends('layouts.base')
@php
    $u = auth()->user();
    $menu = match ($u->role) {
        'admin' => [
            ['Beranda', 'dashboard', 'home', 'dashboard'],
            ['Pendaftaran', 'pendaftaran.index', 'clipboard', 'pendaftaran.*'],
            ['Kunjungan', 'kunjungan.index', 'calendar', 'kunjungan.*'],
            ['Kehadiran dokter', 'kehadiran.index', 'swap', 'kehadiran.*'],
            ['Pasien', 'pasien.index', 'users', 'pasien.*'],
            ['Dokter & jadwal', 'dokter.index', 'stethoscope', 'dokter.*'],
        ],
        'dokter' => [
            ['Beranda', 'dashboard', 'home', 'dashboard'],
            ['Antrean saya', 'antrean.index', 'stethoscope', ['antrean.*', 'pemeriksaan.*']],
        ],
        default => [
            ['Beranda', 'dashboard', 'home', 'dashboard'],
            ['Kasir & tagihan', 'kasir.index', 'wallet', 'kasir.*'],
        ],
    };
    $master = $u->role === 'admin' ? [['Obat', 'obat', 'pill'], ['Tindakan', 'tindakan', 'bandage'], ['Diagnosis', 'diagnosis', 'clipboard'], ['Asuransi', 'asuransi', 'shield']] : [];
@endphp

@section('body')
<div x-data="{ buka: false }" class="min-h-screen">
    {{-- Sidebar --}}
    <div x-show="buka" x-cloak @click="buka = false" class="fixed inset-0 bg-pine/60 z-30 lg:hidden"></div>
    <aside :class="buka ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'" class="fixed inset-y-0 left-0 z-40 w-64 bg-pine text-white flex flex-col transition-transform">
        <div class="px-5 py-5 flex items-center gap-3">
            <span class="grid place-items-center w-10 h-10 rounded-xl bg-kunyit-500 text-pine">
                <svg viewBox="0 0 24 24" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
            </span>
            <div class="leading-tight">
                <div class="font-display font-extrabold text-lg">Sehat Bersama</div>
                <div class="text-xs text-white/60">Sistem informasi klinik</div>
            </div>
        </div>
        <nav class="flex-1 overflow-y-auto px-3 py-2 space-y-1">
            @foreach ($menu as [$label, $rute, $ikon, $pola])
                @php $aktif = request()->routeIs($pola); @endphp
                <a href="{{ route($rute) }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ $aktif ? 'bg-white/[0.12] text-white ring-1 ring-white/15' : 'text-white/70 hover:bg-white/[0.08] hover:text-white' }}">
                    <x-icon :name="$ikon" class="w-5 h-5 {{ $aktif ? 'text-kunyit-400' : '' }}" /> {{ $label }}
                </a>
            @endforeach
            @if ($master)
                <div class="pt-5 pb-1 px-3 text-xs font-semibold text-white/40">Data master</div>
                @foreach ($master as [$label, $jenis, $ikon])
                    @php $aktif = request()->route('jenis') === $jenis; @endphp
                    <a href="{{ route('master.index', $jenis) }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ $aktif ? 'bg-white/[0.12] text-white ring-1 ring-white/15' : 'text-white/70 hover:bg-white/[0.08] hover:text-white' }}">
                        <x-icon :name="$ikon" class="w-5 h-5 {{ $aktif ? 'text-kunyit-400' : '' }}" /> {{ $label }}
                    </a>
                @endforeach
            @endif
        </nav>
        <div class="p-3 border-t border-white/10">
            <div class="flex items-center gap-3 px-2 py-2">
                <span class="grid place-items-center w-9 h-9 rounded-full bg-brand-600 font-bold text-sm">{{ mb_strtoupper(mb_substr($u->name, 0, 1)) }}</span>
                <div class="min-w-0 flex-1">
                    <div class="text-sm font-semibold truncate">{{ $u->name }}</div>
                    <div class="text-xs text-white/60">{{ $u->label_peran }}</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="w-full flex items-center gap-3 rounded-lg px-3 py-2 text-sm text-white/70 hover:bg-white/[0.08] hover:text-white"><x-icon name="logout" class="w-5 h-5" /> Keluar</button>
            </form>
        </div>
    </aside>

    {{-- Konten --}}
    <div class="lg:pl-64">
        <header class="sticky top-0 z-20 bg-paper/90 backdrop-blur border-b border-line">
            <div class="flex items-center gap-3 px-4 sm:px-8 h-14">
                <button @click="buka = true" class="lg:hidden p-2 -ml-2 rounded-lg hover:bg-white" aria-label="Buka menu"><x-icon name="menu" /></button>
                <div class="text-sm text-muted">{{ tgl(now(), 'dddd, D MMMM Y') }}</div>
                <div class="ml-auto text-sm font-medium text-brand-700 hidden sm:block">{{ config('klinik.nama') }}</div>
            </div>
        </header>

        <main class="px-4 sm:px-8 py-6 max-w-7xl">
            {{-- Pesan --}}
            <div class="space-y-2 mb-5">
                @if (session('success'))
                    <div x-data="{ s: true }" x-show="s" x-init="setTimeout(() => s = false, 6000)" class="flex items-start gap-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 px-4 py-3 text-sm"><x-icon name="check" class="w-5 h-5 mt-0.5 text-emerald-600 shrink-0" /><span>{{ session('success') }}</span></div>
                @endif
                @if (session('warning'))
                    <div class="flex items-start gap-3 rounded-xl bg-amber-50 border border-amber-300 text-amber-900 px-4 py-3 text-sm"><x-icon name="alert" class="w-5 h-5 mt-0.5 text-amber-600 shrink-0" /><span>{{ session('warning') }}</span></div>
                @endif
                @if (session('error'))
                    <div class="flex items-start gap-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 px-4 py-3 text-sm"><x-icon name="alert" class="w-5 h-5 mt-0.5 text-rose-600 shrink-0" /><span>{{ session('error') }}</span></div>
                @endif
                @if ($errors->any())
                    <div class="rounded-xl bg-rose-50 border border-rose-200 text-rose-900 px-4 py-3 text-sm">
                        <div class="font-semibold mb-1">Periksa kembali isian Anda:</div>
                        <ul class="list-disc pl-5 space-y-0.5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif
            </div>

            <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
                <div>
                    <h1 class="font-display font-bold text-2xl sm:text-3xl tracking-tight">@yield('judul')</h1>
                    @hasSection('sub')<p class="text-muted mt-1 max-w-2xl">@yield('sub')</p>@endif
                </div>
                <div class="flex flex-wrap gap-2">@yield('aksi')</div>
            </div>

            @yield('content')
        </main>
    </div>
</div>
@endsection
