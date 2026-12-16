@extends('layouts.base')
@section('title', 'Masuk · Klinik Sehat Bersama')
@section('body')
<div class="min-h-screen grid lg:grid-cols-[1.1fr_1fr]">
    <section class="bg-pine text-white px-8 sm:px-14 py-12 flex flex-col justify-between relative overflow-hidden">
        <div class="flex items-center gap-3">
            <span class="grid place-items-center w-11 h-11 rounded-xl bg-kunyit-500 text-pine">
                <svg viewBox="0 0 24 24" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
            </span>
            <span class="font-display font-extrabold text-xl">Klinik Sehat Bersama</span>
        </div>

        <div class="my-14 max-w-xl">
            <h1 class="font-display font-extrabold text-4xl sm:text-5xl leading-[1.05] tracking-tight">Dari nomor antrean sampai tagihan, satu alur yang rapi.</h1>
            <p class="mt-5 text-white/70 text-lg max-w-md">Pendaftaran, pemeriksaan, resep, kasir, dan klaim asuransi tercatat dalam satu sistem.</p>
        </div>

        <div class="space-y-3 max-w-sm" aria-hidden="true">
            <div class="tiket text-ink" style="--n:1"><div class="no bg-kunyit-500 rounded-l-[13px]">07</div><div class="px-4 py-3"><div class="font-semibold">Dewi Lestari</div><div class="text-xs text-muted">dr. Rahma W. · Sedang diperiksa</div></div></div>
            <div class="tiket text-ink ml-6 opacity-90"><div class="no">08</div><div class="px-4 py-3"><div class="font-semibold">Budi Santoso</div><div class="text-xs text-muted">dr. Rahma W. · Menunggu</div></div></div>
            <div class="tiket text-ink ml-12 opacity-70"><div class="no">09</div><div class="px-4 py-3"><div class="font-semibold">Sari Rahayu</div><div class="text-xs text-muted">dr. Rahma W. · Menunggu</div></div></div>
        </div>
    </section>

    <section class="flex items-center justify-center px-6 py-12">
        <div class="w-full max-w-sm" x-data="{ email: '{{ old('email') }}', password: '' }">
            <h2 class="font-display font-bold text-3xl">Masuk</h2>
            <p class="text-muted mt-1">Gunakan akun sesuai peran Anda di klinik.</p>

            @if (session('error'))
                <div class="mt-5 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 px-4 py-3 text-sm">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="mt-5 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 px-4 py-3 text-sm">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.proses') }}" class="mt-6 space-y-4">@csrf
                <div>
                    <label class="label" for="email">Email</label>
                    <input id="email" name="email" type="email" x-model="email" class="input" required autofocus autocomplete="username">
                </div>
                <div>
                    <label class="label" for="password">Kata sandi</label>
                    <input id="password" name="password" type="password" x-model="password" class="input" required autocomplete="current-password">
                </div>
                <label class="flex items-center gap-2 text-sm text-muted"><input type="checkbox" name="ingat" value="1" class="rounded border-line text-brand-600 focus:ring-brand-500"> Ingat saya</label>
                <button class="btn btn-primary w-full py-2.5">Masuk</button>
            </form>

            <div class="mt-8 pt-6 border-t border-line">
                <div class="grid gap-2">
                    @foreach ([['Petugas Administrasi', 'admin@klinik.test'], ['Dokter (dr. Rahma Wulandari)', 'dokter1@klinik.test'], ['Petugas Kasir', 'kasir@klinik.test']] as [$peran, $mail])
                        <button type="button" @click="email = '{{ $mail }}'; password = 'password'" class="flex items-center justify-between rounded-lg border border-line bg-white px-3 py-2 text-left hover:border-brand-500 transition">
                            <span class="text-sm font-medium">{{ $peran }}</span><span class="text-xs text-muted">{{ $mail }}</span>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
