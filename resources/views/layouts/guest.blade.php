<!DOCTYPE html>
<html lang="id" class="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>DompetGua — Personal Expense Tracker</title>

    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap"
        rel="stylesheet">

    <!-- Tailwind CSS & Konfigurasi Tema -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="{{ asset('js/tailwind-setup.js') }}"></script>

    <!-- Lucide Icons via CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body
    class="font-sans bg-slate-50 text-slate-800 dark:bg-slate-950 dark:text-slate-100 min-h-screen antialiased selection:bg-indigo-500 selection:text-white">
    <div
        class="min-h-screen flex items-center justify-center p-4 bg-gradient-to-br from-indigo-50 via-slate-50 to-emerald-50 dark:from-slate-950 dark:via-slate-900 dark:to-indigo-950 relative">

        <!-- Tombol Ganti Tema (Pojok Kanan Atas) -->
        <button type="button" onclick="toggleGuestTheme()" title="Ganti Tema Gelap/Terang"
            class="absolute top-5 right-5 p-2.5 rounded-xl bg-white/80 hover:bg-white dark:bg-slate-900/80 dark:hover:bg-slate-800 border border-slate-200/80 dark:border-slate-800 text-slate-600 dark:text-slate-300 shadow-sm transition-colors cursor-pointer">
            <i data-lucide="moon" class="w-4 h-4 block dark:hidden"></i>
            <i data-lucide="sun" class="w-4 h-4 hidden dark:block text-amber-400"></i>
        </button>

        <!-- Kartu Utama -->
        <div
            class="w-full max-w-md bg-white dark:bg-slate-900 rounded-2xl shadow-xl border border-slate-200/80 dark:border-slate-800 p-6 sm:p-8 transition-all">
            <!-- Brand Header -->
            <div class="flex flex-col items-center text-center mb-6">
                <a href="/"
                    class="w-12 h-12 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white flex items-center justify-center shadow-lg shadow-indigo-500/30 mb-3 transition-colors">
                    <i data-lucide="wallet" class="w-6 h-6"></i>
                </a>
                <h1 class="font-display text-2xl font-bold tracking-tight text-slate-900 dark:text-white">DompetGua</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Kelola pemasukan dan pengeluaran pribadi
                    dengan cerdas.</p>
            </div>

            {{ $slot }}
        </div>
    </div>
    <script src="{{ asset('js/guest.js') }}"></script>
</body>

</html>