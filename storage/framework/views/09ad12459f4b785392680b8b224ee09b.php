<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Klinik Sehat Bersama'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script>
        tailwind.config = {
            theme: { extend: {
                fontFamily: { display: ['"Bricolage Grotesque"', 'Figtree', 'sans-serif'], sans: ['Figtree', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
                colors: {
                    ink: '#10242B', muted: '#5B6E75', line: '#DCE4E2', paper: '#F3F6F5', pine: '#0E2A2E',
                    kunyit: { 400: '#F6BD60', 500: '#F0A93B', 600: '#D98E1B' },
                    brand: { 50: '#E8F6F4', 100: '#C9ECE7', 200: '#9ADAD1', 500: '#12958E', 600: '#0B7A75', 700: '#0A625E', 800: '#0A4E4B' },
                },
            } },
        };
    </script>
    <style type="text/tailwindcss">
        @layer components {
            .btn { @apply inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2 text-sm font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed; }
            .btn-primary { @apply bg-brand-600 text-white hover:bg-brand-700; }
            .btn-ghost { @apply bg-white text-ink border border-line hover:bg-paper; }
            .btn-danger { @apply bg-white text-rose-700 border border-rose-200 hover:bg-rose-50; }
            .btn-amber { @apply bg-kunyit-500 text-pine hover:bg-kunyit-600; }
            .btn-sm { @apply px-3 py-1.5 text-xs; }
            .input { @apply block w-full rounded-lg border-line bg-white text-sm text-ink placeholder:text-slate-400 focus:border-brand-500 focus:ring-brand-500; }
            .label { @apply block text-sm font-medium text-ink mb-1; }
            .card { @apply bg-white rounded-2xl border border-line; }
            .card-h { @apply px-5 py-4 border-b border-line flex items-center justify-between gap-3; }
            .tbl { @apply w-full text-sm; }
            .tbl th { @apply text-left font-semibold text-muted text-xs px-4 py-2.5 bg-paper border-b border-line whitespace-nowrap; }
            .tbl td { @apply px-4 py-3 border-b border-line/70 align-top; }
            .tbl tr:last-child td { border-bottom: 0; }
            .err { @apply text-xs text-rose-600 mt-1; }
        }
    </style>
    <style>
        .tiket { display: flex; position: relative; background: #fff; border: 1px solid #DCE4E2; border-radius: 14px; }
        .tiket .no { width: 68px; flex: none; display: flex; align-items: center; justify-content: center; font-family: 'Bricolage Grotesque', sans-serif; font-weight: 800; font-size: 1.9rem; border-right: 2px dashed #DCE4E2; position: relative; }
        .tiket .no::before, .tiket .no::after { content: ''; position: absolute; right: -9px; width: 16px; height: 16px; border-radius: 50%; background: #F3F6F5; border: 1px solid #DCE4E2; }
        .tiket .no::before { top: -9px; clip-path: inset(50% 0 0 0); }
        .tiket .no::after { bottom: -9px; clip-path: inset(0 0 50% 0); }
        .tiket.aktif { border-color: #0B7A75; box-shadow: 0 0 0 2px #C9ECE7; }
        .tiket.aktif .no { background: #F0A93B; color: #0E2A2E; border-radius: 13px 0 0 13px; border-right-color: #0E2A2E55; }
        .tiket.selesai { opacity: .55; }
        @media (prefers-reduced-motion: no-preference) { .berdenyut { animation: denyut 2.2s ease-in-out infinite; } }
        @keyframes denyut { 0%,100% { box-shadow: 0 0 0 2px #C9ECE7; } 50% { box-shadow: 0 0 0 6px #C9ECE755; } }
        [x-cloak] { display: none !important; }
    </style>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
</head>
<body class="bg-paper text-ink font-sans antialiased">
    <?php echo $__env->yieldContent('body'); ?>
</body>
</html>
<?php /**PATH D:\pictures\SI\klinik\resources\views/layouts/base.blade.php ENDPATH**/ ?>