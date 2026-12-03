<!DOCTYPE html>
<html lang="id" class="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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

    <!-- Chart.js & Lucide Icons -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body {
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }

        .dark ::-webkit-scrollbar-thumb {
            background: #475569;
        }

        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
    </style>
</head>

<body
    class="bg-slate-50 text-slate-800 dark:bg-slate-950 dark:text-slate-100 min-h-screen flex flex-col overflow-x-hidden antialiased selection:bg-indigo-500 selection:text-white">

    <!-- ==================== TOP NAVIGATION HEADER ==================== -->
    <header
        class="sticky top-0 z-30 bg-white/85 dark:bg-slate-900/85 backdrop-blur-md border-b border-slate-200/80 dark:border-slate-800">
        <div class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8 h-14 sm:h-16 flex items-center justify-between gap-2">
            <!-- Logo -->
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2 min-w-0">
                <div
                    class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-indigo-600 text-white flex items-center justify-center shadow-md shadow-indigo-500/20 shrink-0">
                    <i data-lucide="wallet" class="w-4 h-4 sm:w-5 sm:h-5"></i>
                </div>
                <div class="truncate">
                    <span
                        class="font-display font-bold text-base sm:text-lg tracking-tight text-slate-900 dark:text-white">DompetGua</span>
                    <span
                        class="hidden sm:inline-block ml-2 text-[11px] font-semibold px-2 py-0.5 rounded-full bg-indigo-50 dark:bg-indigo-950 text-indigo-600 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-800">IDR</span>
                </div>
            </a>

            <!-- Right Controls: Dark Mode, User Profile, Logout -->
            <div class="flex items-center gap-1.5 sm:gap-3 shrink-0">
                <button type="button" onclick="toggleDarkMode()" title="Ganti Tema Gelap/Terang"
                    class="p-2 sm:p-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 transition-colors cursor-pointer">
                    <i data-lucide="moon" class="w-4 h-4 block dark:hidden"></i>
                    <i data-lucide="sun" class="w-4 h-4 hidden dark:block text-amber-400"></i>
                </button>

                <a href="{{ route('profile.edit') }}" title="Pengaturan Profil"
                    class="flex items-center gap-2 pl-1.5 sm:pl-3 border-l border-slate-200 dark:border-slate-800 hover:opacity-80 transition">
                    <div
                        class="w-8 h-8 rounded-full bg-indigo-100 dark:bg-indigo-900/70 text-indigo-700 dark:text-indigo-300 font-bold text-xs flex items-center justify-center">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="hidden md:block text-left">
                        <p class="text-xs font-semibold text-slate-800 dark:text-slate-200 leading-none">
                            {{ Auth::user()->name }}</p>
                        <p class="text-[11px] text-slate-400 mt-0.5">{{ Auth::user()->email }}</p>
                    </div>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Keluar dari Akun"
                        class="flex items-center gap-1.5 px-2.5 sm:px-3 py-2 rounded-xl text-xs font-semibold text-rose-600 dark:text-rose-400 bg-rose-50 hover:bg-rose-100 dark:bg-rose-950/40 dark:hover:bg-rose-900/60 transition-colors cursor-pointer">
                        <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                        <span class="hidden sm:inline">Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- ==================== MAIN CONTENT CONTAINER ==================== -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-3.5 sm:px-6 lg:px-8 py-4 sm:py-6 lg:py-8 space-y-4 sm:space-y-6">

        <!-- Notifikasi Sukses -->
        @if (session('success'))
            <div
                class="bg-emerald-600 text-white px-3.5 py-2.5 sm:px-4 sm:py-3 rounded-xl shadow-md flex items-center justify-between text-xs sm:text-sm font-medium">
                <div class="flex items-center gap-2">
                    <i data-lucide="check-circle" class="w-4 h-4 shrink-0"></i>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()"
                    class="text-white/80 hover:text-white font-bold text-lg leading-none cursor-pointer">&times;</button>
            </div>
        @endif

        <!-- Notifikasi Error Validasi -->
        @if ($errors->any())
            <div class="bg-rose-600 text-white px-3.5 py-2.5 sm:px-4 sm:py-3 rounded-xl shadow-md text-xs sm:text-sm">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Top Bar: Greeting & Global Month Filter + Export -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="font-display text-lg sm:text-2xl font-bold text-slate-900 dark:text-white">
                    Halo, {{ explode(' ', Auth::user()->name)[0] }}!
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400">Pantau arus kas dan alokasi
                    pengeluaranmu secara real-time.</p>
            </div>

           <div class="grid grid-cols-2 sm:flex items-center gap-2">
                <!-- Filter Bulan Global -->
                <form method="GET" action="{{ route('dashboard') }}" class="relative col-span-2 sm:col-span-1">
                    @if(request('search')) <input type="hidden" name="search" value="{{ request('search') }}"> @endif
                    @if(request('type')) <input type="hidden" name="type" value="{{ request('type') }}"> @endif
                    @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif

                    <select name="month" onchange="this.form.submit()"
                            class="w-full appearance-none pl-3 pr-8 py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl text-xs sm:text-sm font-medium text-slate-700 dark:text-slate-200 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 cursor-pointer">
                        <option value="all" @selected(request('month', 'all') === 'all')>Semua Waktu</option>
                        @foreach ($availableMonths as $ym => $label)
                            <option value="{{ $ym }}" @selected(request('month') === $ym)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <i data-lucide="calendar" class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-slate-400 absolute right-2.5 top-2.5 pointer-events-none"></i>
                </form>

                <!-- Dropdown 1: Export Excel (.xlsx) -->
                <div class="relative col-span-1" id="export-excel-wrapper">
                    <button type="button" onclick="toggleExportMenu('excel')"
                            class="w-full flex items-center justify-center gap-1.5 px-3 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs sm:text-sm font-semibold shadow-sm shadow-emerald-500/20 transition-all cursor-pointer">
                        <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5 sm:w-4 sm:h-4 shrink-0"></i>
                        <span>Excel</span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 opacity-80"></i>
                    </button>

                    <div id="export-menu-excel"
                         class="hidden absolute left-0 sm:left-auto sm:right-0 mt-2 w-56 bg-white dark:bg-slate-900 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-800 py-2 z-30">
                        <div class="px-3.5 py-1.5 text-[10px] font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">
                            Ekspor Excel (.xlsx)
                        </div>

                        <a href="{{ route('transactions.export.excel', ['month' => 'all']) }}"
                           class="flex items-center justify-between px-3.5 py-2 text-xs font-semibold text-slate-700 dark:text-slate-200 hover:bg-emerald-50 dark:hover:bg-emerald-950/60 transition-colors">
                            <span class="flex items-center gap-2">
                                <i data-lucide="layers" class="w-3.5 h-3.5 text-emerald-500"></i>
                                Semua Waktu
                            </span>
                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-500">Semua</span>
                        </a>

                        @if (request('month') && request('month') !== 'all' && isset($availableMonths[request('month')]))
                            <a href="{{ route('transactions.export.excel', ['month' => request('month')]) }}"
                               class="flex items-center justify-between px-3.5 py-2 text-xs font-semibold text-emerald-700 dark:text-emerald-300 bg-emerald-50/70 dark:bg-emerald-950/40 hover:bg-emerald-100/80 transition-colors">
                                <span class="flex items-center gap-2">
                                    <i data-lucide="calendar-check" class="w-3.5 h-3.5 text-emerald-600"></i>
                                    {{ $availableMonths[request('month')] }}
                                </span>
                                <span class="text-[10px] px-1.5 py-0.5 rounded bg-emerald-100 dark:bg-emerald-900 text-emerald-700 dark:text-emerald-300">Aktif</span>
                            </a>
                        @endif

                        @if ($availableMonths->isNotEmpty())
                            <div class="my-1 border-t border-slate-100 dark:border-slate-800"></div>
                            <div class="px-3.5 py-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                Pilih Bulan
                            </div>
                            <div class="max-h-40 overflow-y-auto">
                                @foreach ($availableMonths as $ym => $label)
                                    @if (request('month') !== $ym)
                                        <a href="{{ route('transactions.export.excel', ['month' => $ym]) }}"
                                           class="flex items-center gap-2 px-3.5 py-1.5 text-xs text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
                                            <i data-lucide="calendar" class="w-3.5 h-3.5 text-slate-400"></i>
                                            <span>{{ $label }}</span>
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Dropdown 2: Export PDF (.pdf) -->
                <div class="relative col-span-1" id="export-pdf-wrapper">
                    <button type="button" onclick="toggleExportMenu('pdf')"
                            class="w-full flex items-center justify-center gap-1.5 px-3 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs sm:text-sm font-semibold shadow-sm shadow-rose-500/20 transition-all cursor-pointer">
                        <i data-lucide="file-text" class="w-3.5 h-3.5 sm:w-4 sm:h-4 shrink-0"></i>
                        <span>PDF</span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 opacity-80"></i>
                    </button>

                    <div id="export-menu-pdf"
                         class="hidden absolute right-0 mt-2 w-56 bg-white dark:bg-slate-900 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-800 py-2 z-30">
                        <div class="px-3.5 py-1.5 text-[10px] font-bold uppercase tracking-wider text-rose-600 dark:text-rose-400">
                            Ekspor Dokumen PDF (.pdf)
                        </div>

                        <a href="{{ route('transactions.export.pdf', ['month' => 'all']) }}"
                           class="flex items-center justify-between px-3.5 py-2 text-xs font-semibold text-slate-700 dark:text-slate-200 hover:bg-rose-50 dark:hover:bg-rose-950/60 transition-colors">
                            <span class="flex items-center gap-2">
                                <i data-lucide="layers" class="w-3.5 h-3.5 text-rose-500"></i>
                                Semua Waktu
                            </span>
                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-500">Semua</span>
                        </a>

                        @if (request('month') && request('month') !== 'all' && isset($availableMonths[request('month')]))
                            <a href="{{ route('transactions.export.pdf', ['month' => request('month')]) }}"
                               class="flex items-center justify-between px-3.5 py-2 text-xs font-semibold text-rose-700 dark:text-rose-300 bg-rose-50/70 dark:bg-rose-950/40 hover:bg-rose-100/80 transition-colors">
                                <span class="flex items-center gap-2">
                                    <i data-lucide="calendar-check" class="w-3.5 h-3.5 text-rose-600"></i>
                                    {{ $availableMonths[request('month')] }}
                                </span>
                                <span class="text-[10px] px-1.5 py-0.5 rounded bg-rose-100 dark:bg-rose-900 text-rose-700 dark:text-rose-300">Aktif</span>
                            </a>
                        @endif

                        @if ($availableMonths->isNotEmpty())
                            <div class="my-1 border-t border-slate-100 dark:border-slate-800"></div>
                            <div class="px-3.5 py-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                Pilih Bulan
                            </div>
                            <div class="max-h-40 overflow-y-auto">
                                @foreach ($availableMonths as $ym => $label)
                                    @if (request('month') !== $ym)
                                        <a href="{{ route('transactions.export.pdf', ['month' => $ym]) }}"
                                           class="flex items-center gap-2 px-3.5 py-1.5 text-xs text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
                                            <i data-lucide="calendar" class="w-3.5 h-3.5 text-slate-400"></i>
                                            <span>{{ $label }}</span>
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- 3 Summary Cards -->
        <section class="grid grid-cols-2 md:grid-cols-3 gap-3 sm:gap-5">
            <div
                class="col-span-2 md:col-span-1 bg-gradient-to-br from-indigo-600 to-indigo-700 dark:from-indigo-600 dark:to-slate-900 rounded-2xl p-4 sm:p-6 text-white shadow-lg shadow-indigo-500/15 relative overflow-hidden">
                <div class="absolute -right-6 -top-6 w-24 h-24 rounded-full bg-white/10 blur-xl pointer-events-none">
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-indigo-100">Sisa
                        Saldo</span>
                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-white/15 flex items-center justify-center">
                        <i data-lucide="landmark" class="w-4 h-4 sm:w-5 sm:h-5 text-white"></i>
                    </div>
                </div>
                <div class="mt-2 sm:mt-4">
                    <h3 class="font-display text-xl sm:text-2xl lg:text-3xl font-extrabold tracking-tight truncate">
                        Rp {{ number_format($balance, 0, ',', '.') }}
                    </h3>
                    <p class="text-[11px] sm:text-xs text-indigo-100/90 mt-1 flex items-center gap-1.5">
                        @if ($balance > 0)
                            <span class="inline-block w-2 h-2 rounded-full bg-emerald-300 shrink-0"></span>
                            <span class="truncate">Arus kas surplus (Sehat)</span>
                        @elseif ($balance < 0)
                            <span class="inline-block w-2 h-2 rounded-full bg-rose-300 shrink-0"></span>
                            <span class="truncate">Pengeluaran melebihi pemasukan</span>
                        @else
                            <span>Saldo berimbang</span>
                        @endif
                    </p>
                </div>
            </div>

            <div
                class="col-span-1 bg-white dark:bg-slate-900 rounded-2xl p-3.5 sm:p-6 border border-slate-200/80 dark:border-slate-800 shadow-sm min-w-0">
                <div class="flex items-center justify-between gap-1">
                    <span
                        class="text-[10px] sm:text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 truncate">Pemasukan</span>
                    <div
                        class="w-7 h-7 sm:w-9 sm:h-9 rounded-lg sm:rounded-xl bg-emerald-50 dark:bg-emerald-950/70 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                        <i data-lucide="trending-up" class="w-3.5 h-3.5 sm:w-5 sm:h-5"></i>
                    </div>
                </div>
                <div class="mt-2 sm:mt-4">
                    <h3
                        class="font-display text-sm sm:text-xl lg:text-2xl font-bold text-emerald-600 dark:text-emerald-400 tracking-tight truncate">
                        Rp {{ number_format($totalIncome, 0, ',', '.') }}
                    </h3>
                    <p class="text-[11px] text-slate-400 mt-1">{{ $incomeCount }} transaksi</p>
                </div>
            </div>

            <div
                class="col-span-1 bg-white dark:bg-slate-900 rounded-2xl p-3.5 sm:p-6 border border-slate-200/80 dark:border-slate-800 shadow-sm min-w-0">
                <div class="flex items-center justify-between gap-1">
                    <span
                        class="text-[10px] sm:text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 truncate">Pengeluaran</span>
                    <div
                        class="w-7 h-7 sm:w-9 sm:h-9 rounded-lg sm:rounded-xl bg-rose-50 dark:bg-rose-950/70 text-rose-600 dark:text-rose-400 flex items-center justify-center shrink-0">
                        <i data-lucide="trending-down" class="w-3.5 h-3.5 sm:w-5 sm:h-5"></i>
                    </div>
                </div>
                <div class="mt-2 sm:mt-4">
                    <h3
                        class="font-display text-sm sm:text-xl lg:text-2xl font-bold text-rose-600 dark:text-rose-400 tracking-tight truncate">
                        Rp {{ number_format($totalExpense, 0, ',', '.') }}
                    </h3>
                    <p class="text-[11px] text-slate-400 mt-1">{{ $expenseCount }} transaksi</p>
                </div>
            </div>
        </section>

        <!-- Form Tambah Transaksi & Visualisasi Grafik -->
        <section id="form-section" class="grid grid-cols-1 md:grid-cols-12 gap-4 sm:gap-6">
            <div
                class="md:col-span-5 bg-white dark:bg-slate-900 rounded-2xl p-4 sm:p-6 border border-slate-200/80 dark:border-slate-800 shadow-sm h-fit">
                <button type="button" onclick="toggleMobileForm()"
                    class="w-full flex items-center justify-between md:cursor-default text-left">
                    <div class="flex items-center gap-2.5">
                        <div
                            class="w-8 h-8 rounded-lg bg-indigo-600 md:bg-indigo-50 dark:md:bg-indigo-950 text-white md:text-indigo-600 dark:md:text-indigo-400 flex items-center justify-center">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <h3 class="font-display font-bold text-sm sm:text-base text-slate-900 dark:text-white">Catat
                                Transaksi Baru</h3>
                            <p class="text-[11px] text-slate-400 md:hidden" id="mobile-form-hint">Ketuk untuk membuka
                                formulir input</p>
                        </div>
                    </div>
                    <span
                        class="md:hidden p-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">
                        <i data-lucide="chevron-down" id="mobile-form-chevron"
                            class="w-4 h-4 transition-transform duration-200"></i>
                    </span>
                </button>

                <div id="mobile-form-body"
                    class="hidden md:block mt-4 pt-4 border-t border-slate-100 dark:border-slate-800 md:border-none md:pt-0">
                    <form action="{{ route('transactions.store') }}" method="POST" class="space-y-3.5">
                        @csrf

                        <div>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1.5">Tipe
                                Transaksi</label>
                            <div class="grid grid-cols-2 gap-2 p-1 bg-slate-100 dark:bg-slate-800 rounded-xl">
                                <label class="cursor-pointer">
                                    <input type="radio" name="type" value="expense" checked
                                        onchange="syncCategories('add')" class="peer sr-only">
                                    <div
                                        class="py-2 text-center text-xs font-semibold rounded-lg text-slate-600 dark:text-slate-400 peer-checked:bg-rose-600 peer-checked:text-white shadow-sm transition-all flex items-center justify-center gap-1.5">
                                        <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
                                        <span>Pengeluaran</span>
                                    </div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="type" value="income" onchange="syncCategories('add')"
                                        class="peer sr-only">
                                    <div
                                        class="py-2 text-center text-xs font-semibold rounded-lg text-slate-600 dark:text-slate-400 peer-checked:bg-emerald-600 peer-checked:text-white shadow-sm transition-all flex items-center justify-center gap-1.5">
                                        <i data-lucide="arrow-down-left" class="w-3.5 h-3.5"></i>
                                        <span>Pemasukan</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div>
                            <label for="add-title"
                                class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1.5">Judul /
                                Keterangan</label>
                            <input id="add-title" type="text" name="title" required
                                placeholder="Contoh: Makan Siang, Gaji..."
                                class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:text-white">
                        </div>

                        <div>
                            <label for="add-amount"
                                class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1.5">Nominal
                                (Rupiah)</label>
                            <div class="relative">
                                <span class="absolute left-3.5 top-2.5 text-sm font-semibold text-slate-400">Rp</span>
                                <input id="add-amount" type="number" name="amount" required min="1" step="any"
                                    placeholder="50000"
                                    class="w-full pl-10 pr-4 py-2.5 bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 rounded-xl text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:text-white">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="add-category"
                                    class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1.5">Kategori</label>
                                <select id="add-category" name="category" required
                                    class="w-full px-3 py-2.5 bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:text-white">
                                </select>
                            </div>
                            <div>
                                <label for="add-date"
                                    class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1.5">Tanggal</label>
                                <input id="add-date" type="date" name="date" required value="{{ date('Y-m-d') }}"
                                    class="w-full px-3 py-2.5 bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:text-white">
                            </div>
                        </div>

                        <button type="submit"
                            class="w-full py-2.5 px-4 bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white font-semibold text-sm rounded-xl shadow-md shadow-indigo-500/20 transition-all flex items-center justify-center gap-2 mt-1 cursor-pointer">
                            <i data-lucide="save" class="w-4 h-4"></i>
                            <span>Simpan Transaksi</span>
                        </button>
                    </form>
                </div>
            </div>

            <div
                class="md:col-span-7 bg-white dark:bg-slate-900 rounded-2xl p-4 sm:p-6 border border-slate-200/80 dark:border-slate-800 shadow-sm flex flex-col justify-between">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3 sm:mb-4">
                    <div class="flex items-center gap-2.5">
                        <div
                            class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-950 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                            <i data-lucide="pie-chart" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <h3 class="font-display font-bold text-sm sm:text-base text-slate-900 dark:text-white">
                                Visualisasi & Analitik</h3>
                            <p class="text-[11px] sm:text-xs text-slate-400">Proporsi pengeluaran & perbandingan arus
                                kas</p>
                        </div>
                    </div>

                    <div
                        class="flex sm:hidden p-0.5 bg-slate-100 dark:bg-slate-800 rounded-lg text-[11px] font-semibold">
                        <button type="button" id="btn-chart-cat" onclick="switchMobileChart('category')"
                            class="px-2.5 py-1 rounded-md bg-white dark:bg-slate-900 text-indigo-600 dark:text-indigo-400 shadow-sm">
                            Kategori
                        </button>
                        <button type="button" id="btn-chart-bar" onclick="switchMobileChart('bar')"
                            class="px-2.5 py-1 rounded-md text-slate-500 dark:text-slate-400">
                            Arus Kas
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6 items-center my-auto pt-1">
                    <div id="wrap-chart-cat" class="flex flex-col items-center">
                        <span
                            class="hidden sm:block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-3">Pengeluaran
                            per Kategori</span>
                        <div style="position: relative; width: 100%; height: 195px; overflow: hidden;"
                            class="flex items-center justify-center">
                            <canvas id="expenseDoughnutChart"
                                class="{{ $expenseByCategory->isEmpty() ? 'opacity-0' : '' }}"></canvas>
                            @if ($expenseByCategory->isEmpty())
                                <div
                                    class="absolute inset-0 flex flex-col items-center justify-center text-slate-400 text-xs text-center">
                                    <i data-lucide="inbox" class="w-6 h-6 mb-1 opacity-50"></i>
                                    <span>Belum ada data pengeluaran</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div id="wrap-chart-bar" class="hidden sm:flex flex-col items-center">
                        <span
                            class="hidden sm:block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-3">Pemasukan
                            vs Pengeluaran</span>
                        <div style="position: relative; width: 100%; height: 195px; overflow: hidden;"
                            class="flex items-center justify-center">
                            <canvas id="comparisonBarChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==================== KALENDER INTERAKTIF & DETAIL HARIAN ==================== -->
        <section class="grid grid-cols-1 md:grid-cols-12 gap-4 sm:gap-6">
            <div
                class="md:col-span-7 bg-white dark:bg-slate-900 rounded-2xl p-4 sm:p-6 border border-slate-200/80 dark:border-slate-800 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                    <div class="flex items-center gap-2">
                        <div
                            class="w-8 h-8 rounded-lg bg-indigo-50 dark:bg-indigo-950 text-indigo-600 dark:text-indigo-400 flex items-center justify-center shrink-0">
                            <i data-lucide="calendar-days" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <h3 class="font-display font-bold text-sm sm:text-base text-slate-900 dark:text-white"
                                id="cal-month-title">Kalender Keuangan</h3>
                            <p class="text-[11px] sm:text-xs text-slate-400">Ketuk tanggal untuk rincian harian</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-1">
                        <button type="button" onclick="changeCalendarMonth(-1)" title="Bulan Sebelumnya"
                            class="p-1.5 sm:p-2 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 transition-colors cursor-pointer">
                            <i data-lucide="chevron-left" class="w-4 h-4"></i>
                        </button>
                        <button type="button" onclick="goToToday()"
                            class="px-2.5 py-1.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 dark:bg-indigo-950/70 dark:hover:bg-indigo-900 text-indigo-600 dark:text-indigo-400 text-xs font-semibold transition-colors cursor-pointer">
                            Hari Ini
                        </button>
                        <button type="button" onclick="changeCalendarMonth(1)" title="Bulan Berikutnya"
                            class="p-1.5 sm:p-2 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 transition-colors cursor-pointer">
                            <i data-lucide="chevron-right" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-7 gap-1 sm:gap-1.5 text-center mb-1.5">
                    <div class="text-[10px] sm:text-[11px] font-semibold uppercase tracking-wider text-rose-500 py-1">
                        Min</div>
                    <div class="text-[10px] sm:text-[11px] font-semibold uppercase tracking-wider text-slate-400 py-1">
                        Sen</div>
                    <div class="text-[10px] sm:text-[11px] font-semibold uppercase tracking-wider text-slate-400 py-1">
                        Sel</div>
                    <div class="text-[10px] sm:text-[11px] font-semibold uppercase tracking-wider text-slate-400 py-1">
                        Rab</div>
                    <div class="text-[10px] sm:text-[11px] font-semibold uppercase tracking-wider text-slate-400 py-1">
                        Kam</div>
                    <div class="text-[10px] sm:text-[11px] font-semibold uppercase tracking-wider text-slate-400 py-1">
                        Jum</div>
                    <div class="text-[10px] sm:text-[11px] font-semibold uppercase tracking-wider text-slate-400 py-1">
                        Sab</div>
                </div>

                <div id="calendar-grid" class="grid grid-cols-7 gap-1 sm:gap-1.5"></div>

                <div
                    class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-800 flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-400">
                    <div class="flex items-center gap-3">
                        <span class="flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Pemasukan
                        </span>
                        <span class="flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-rose-500"></span> Pengeluaran
                        </span>
                    </div>
                    <span class="hidden sm:inline">Tanggal aktif disorot biru</span>
                </div>
            </div>

            <div
                class="md:col-span-5 bg-white dark:bg-slate-900 rounded-2xl p-4 sm:p-6 border border-slate-200/80 dark:border-slate-800 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-start justify-between gap-2 mb-3.5">
                        <div>
                            <span
                                class="text-[10px] sm:text-[11px] font-semibold uppercase tracking-wider text-indigo-600 dark:text-indigo-400">Rincian
                                Harian</span>
                            <h3 class="font-display font-bold text-sm sm:text-base text-slate-900 dark:text-white mt-0.5"
                                id="selected-date-label">
                                Hari Ini
                            </h3>
                        </div>
                        <button type="button" onclick="prefillSelectedDate()"
                            class="flex items-center gap-1 px-2.5 py-1.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 dark:bg-indigo-950/70 dark:hover:bg-indigo-900 text-indigo-600 dark:text-indigo-400 text-xs font-semibold transition-colors cursor-pointer shrink-0">
                            <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                            <span>Catat</span>
                        </button>
                    </div>

                    <div class="grid grid-cols-2 gap-2.5 mb-3.5">
                        <div
                            class="p-2.5 sm:p-3 rounded-xl bg-emerald-50/70 dark:bg-emerald-950/40 border border-emerald-200/60 dark:border-emerald-800/50 min-w-0">
                            <p class="text-[10px] sm:text-[11px] font-semibold text-emerald-700 dark:text-emerald-400">
                                Pemasukan</p>
                            <p class="font-display font-bold text-xs sm:text-sm text-emerald-600 dark:text-emerald-300 mt-0.5 truncate"
                                id="daily-income-total">
                                Rp 0
                            </p>
                        </div>
                        <div
                            class="p-2.5 sm:p-3 rounded-xl bg-rose-50/70 dark:bg-rose-950/40 border border-rose-200/60 dark:border-rose-800/50 min-w-0">
                            <p class="text-[10px] sm:text-[11px] font-semibold text-rose-700 dark:text-rose-400">
                                Pengeluaran</p>
                            <p class="font-display font-bold text-xs sm:text-sm text-rose-600 dark:text-rose-300 mt-0.5 truncate"
                                id="daily-expense-total">
                                Rp 0
                            </p>
                        </div>
                    </div>

                    <div id="daily-transaction-list" class="space-y-2 max-h-64 overflow-y-auto pr-0.5"></div>
                </div>
            </div>
        </section>

        <!-- ==================== RIWAYAT TRANSAKSI ==================== -->
        <section
            class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm overflow-hidden">
            <div class="p-4 sm:p-6 border-b border-slate-200/80 dark:border-slate-800 space-y-3.5">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5">
                        <div
                            class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 flex items-center justify-center shrink-0">
                            <i data-lucide="list-ordered" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <h3 class="font-display font-bold text-sm sm:text-base text-slate-900 dark:text-white">
                                Riwayat Transaksi</h3>
                            <p class="text-[11px] sm:text-xs text-slate-400">Menampilkan {{ $transactions->count() }}
                                transaksi</p>
                        </div>
                    </div>

                    @if (request()->hasAny(['search', 'type', 'category', 'month']))
                        <a href="{{ route('dashboard') }}"
                            class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:underline shrink-0">
                            Reset Filter
                        </a>
                    @endif
                </div>

                <form method="GET" action="{{ route('dashboard') }}"
                    class="grid grid-cols-2 md:grid-cols-3 gap-2.5 sm:gap-3">
                    @if(request('month')) <input type="hidden" name="month" value="{{ request('month') }}"> @endif

                    <div class="relative col-span-2 md:col-span-1">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-2.5"></i>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari judul transaksi..."
                            class="w-full pl-9 pr-3 py-2 bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:text-white">
                    </div>

                    <div class="col-span-1">
                        <select name="type" onchange="this.form.submit()"
                            class="w-full px-2.5 sm:px-3.5 py-2 bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:text-white">
                            <option value="all" @selected(request('type', 'all') === 'all')>Semua Tipe</option>
                            <option value="income" @selected(request('type') === 'income')>Pemasukan (+)</option>
                            <option value="expense" @selected(request('type') === 'expense')>Pengeluaran (-)</option>
                        </select>
                    </div>

                    <div class="col-span-1">
                        <select name="category" onchange="this.form.submit()"
                            class="w-full px-2.5 sm:px-3.5 py-2 bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:text-white">
                            <option value="all" @selected(request('category', 'all') === 'all')>Semua Kategori</option>
                            @foreach (['Makanan & Minuman', 'Transportasi', 'Tagihan & Utilitas', 'Belanja', 'Hiburan', 'Kesehatan', 'Gaji', 'Investasi/Bonus', 'Lainnya'] as $cat)
                                <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                </form>
            </div>

            <!-- Tampilan Kartu Khusus HP -->
            <div class="block md:hidden divide-y divide-slate-100 dark:divide-slate-800">
                @forelse ($transactions as $trx)
                    @php $isIncome = $trx->type === 'income'; @endphp
                    <div
                        class="p-3.5 flex items-center justify-between gap-2.5 hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition-colors">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div
                                class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 {{ $isIncome ? 'bg-emerald-50 dark:bg-emerald-950/70 text-emerald-600 dark:text-emerald-400' : 'bg-rose-50 dark:bg-rose-950/70 text-rose-600 dark:text-rose-400' }}">
                                <i data-lucide="{{ $isIncome ? 'arrow-down-left' : 'arrow-up-right' }}" class="w-4 h-4"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-semibold text-slate-800 dark:text-slate-100 truncate">
                                    {{ $trx->title }}</p>
                                <div class="flex items-center gap-1.5 mt-0.5 text-[11px] text-slate-400">
                                    <span
                                        class="truncate max-w-[110px] font-medium {{ $isIncome ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-500 dark:text-slate-400' }}">
                                        {{ $trx->category }}
                                    </span>
                                    <span>&bull;</span>
                                    <span class="shrink-0">{{ $trx->date->format('d M Y') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col items-end gap-1 shrink-0">
                            <span
                                class="text-xs font-bold whitespace-nowrap {{ $isIncome ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                {{ $isIncome ? '+' : '-' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                            </span>
                            <div class="flex items-center gap-1">
                                <button type="button" onclick="openEditModal(this)" data-id="{{ $trx->id }}"
                                    data-title="{{ $trx->title }}" data-amount="{{ (float) $trx->amount }}"
                                    data-type="{{ $trx->type }}" data-category="{{ $trx->category }}"
                                    data-date="{{ $trx->date->format('Y-m-d') }}"
                                    class="px-2 py-0.5 rounded bg-indigo-50 dark:bg-indigo-950/70 text-indigo-600 dark:text-indigo-400 text-[10px] font-semibold">
                                    Edit
                                </button>
                                <button type="button"
                                    onclick="openDeleteModal('{{ $trx->id }}', '{{ addslashes($trx->title) }}', 'Rp {{ number_format($trx->amount, 0, ',', '.') }}')"
                                    class="px-2 py-0.5 rounded bg-rose-50 dark:bg-rose-950/70 text-rose-600 dark:text-rose-400 text-[10px] font-semibold">
                                    Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="py-10 px-4 text-center">
                        <div
                            class="w-11 h-11 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-400 flex items-center justify-center mx-auto mb-2.5">
                            <i data-lucide="receipt" class="w-5 h-5"></i>
                        </div>
                        <h4 class="text-sm font-semibold text-slate-700 dark:text-slate-300">Tidak ada transaksi</h4>
                        <p class="text-xs text-slate-400 mt-1">Belum ada catatan transaksi yang sesuai filter.</p>
                    </div>
                @endforelse
            </div>

            <!-- Tampilan Tabel Khusus Tablet & Desktop -->
            <div class="hidden md:block">
                <table class="w-full table-fixed text-left border-collapse">
                    <thead>
                        <tr
                            class="bg-slate-50/80 dark:bg-slate-800/40 text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 border-b border-slate-200/80 dark:border-slate-800">
                            <th class="w-[34%] py-3.5 px-5 lg:px-6">Transaksi</th>
                            <th class="w-[22%] py-3.5 px-3">Kategori</th>
                            <th class="w-[15%] py-3.5 px-3">Tanggal</th>
                            <th class="w-[18%] py-3.5 px-3 text-right">Nominal</th>
                            <th class="w-[11%] py-3.5 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80 text-sm">
                        @forelse ($transactions as $trx)
                            @php $isIncome = $trx->type === 'income'; @endphp
                            <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                                <td class="py-3.5 px-5 lg:px-6">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div
                                            class="w-8 h-8 lg:w-9 lg:h-9 rounded-xl flex items-center justify-center shrink-0 {{ $isIncome ? 'bg-emerald-50 dark:bg-emerald-950/70 text-emerald-600 dark:text-emerald-400' : 'bg-rose-50 dark:bg-rose-950/70 text-rose-600 dark:text-rose-400' }}">
                                            <i data-lucide="{{ $isIncome ? 'arrow-down-left' : 'arrow-up-right' }}"
                                                class="w-4 h-4"></i>
                                        </div>
                                        <p class="font-semibold text-slate-800 dark:text-slate-100 truncate">
                                            {{ $trx->title }}</p>
                                    </div>
                                </td>
                                <td class="py-3.5 px-3">
                                    <span
                                        class="inline-block max-w-full truncate px-2.5 py-1 rounded-lg text-xs font-medium border {{ $isIncome ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 border-emerald-200/60 dark:border-emerald-800/60' : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300 border-slate-200 dark:border-slate-700' }}">
                                        {{ $trx->category }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-3 text-slate-500 dark:text-slate-400 text-xs whitespace-nowrap">
                                    {{ $trx->date->format('d M Y') }}
                                </td>
                                <td
                                    class="py-3.5 px-3 text-right font-bold whitespace-nowrap {{ $isIncome ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                    {{ $isIncome ? '+' : '-' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1">
                                        <button type="button" onclick="openEditModal(this)" data-id="{{ $trx->id }}"
                                            data-title="{{ $trx->title }}" data-amount="{{ (float) $trx->amount }}"
                                            data-type="{{ $trx->type }}" data-category="{{ $trx->category }}"
                                            data-date="{{ $trx->date->format('Y-m-d') }}" title="Edit Transaksi"
                                            class="p-1.5 rounded-lg text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-950/60 dark:hover:text-indigo-400 transition-colors cursor-pointer">
                                            <i data-lucide="pencil" class="w-4 h-4"></i>
                                        </button>

                                        <button type="button"
                                            onclick="openDeleteModal('{{ $trx->id }}', '{{ addslashes($trx->title) }}', 'Rp {{ number_format($trx->amount, 0, ',', '.') }}')"
                                            title="Hapus Transaksi"
                                            class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/60 dark:hover:text-rose-400 transition-colors cursor-pointer">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 px-4 text-center">
                                    <div
                                        class="w-12 h-12 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                        <i data-lucide="receipt" class="w-6 h-6"></i>
                                    </div>
                                    <h4 class="font-semibold text-slate-700 dark:text-slate-300">Tidak ada transaksi
                                        ditemukan</h4>
                                    <p class="text-xs text-slate-400 mt-1 max-w-xs mx-auto">Coba ubah filter pencarian atau
                                        catat transaksi pertamamu melalui formulir di atas.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-200/80 dark:border-slate-800 py-4 text-center text-xs text-slate-400">
        <p>&copy; {{ date('Y') }} Dompetgua — Aplikasi Pencatat Keuangan Pribadi.</p>
    </footer>

    <!-- ==================== MODAL EDIT TRANSAKSI ==================== -->
    <div id="edit-modal"
        class="fixed inset-0 z-40 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div
            class="bg-white dark:bg-slate-900 rounded-2xl max-w-md w-full p-5 sm:p-6 border border-slate-200 dark:border-slate-800 shadow-2xl">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-display font-bold text-base sm:text-lg text-slate-900 dark:text-white">Edit Transaksi
                </h3>
                <button type="button" onclick="closeEditModal()"
                    class="p-1.5 rounded-lg text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form id="edit-form" method="POST" class="space-y-3.5">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1.5">Tipe
                        Transaksi</label>
                    <div class="grid grid-cols-2 gap-2 p-1 bg-slate-100 dark:bg-slate-800 rounded-xl">
                        <label class="cursor-pointer">
                            <input type="radio" name="type" value="expense" onchange="syncCategories('edit')"
                                class="peer sr-only">
                            <div
                                class="py-2 text-center text-xs font-semibold rounded-lg text-slate-600 dark:text-slate-400 peer-checked:bg-rose-600 peer-checked:text-white transition-all">
                                Pengeluaran
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="type" value="income" onchange="syncCategories('edit')"
                                class="peer sr-only">
                            <div
                                class="py-2 text-center text-xs font-semibold rounded-lg text-slate-600 dark:text-slate-400 peer-checked:bg-emerald-600 peer-checked:text-white transition-all">
                                Pemasukan
                            </div>
                        </label>
                    </div>
                </div>

                <div>
                    <label for="edit-title"
                        class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1.5">Judul /
                        Keterangan</label>
                    <input type="text" id="edit-title" name="title" required
                        class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:text-white">
                </div>

                <div>
                    <label for="edit-amount"
                        class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1.5">Nominal
                        (Rupiah)</label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-2.5 text-sm font-semibold text-slate-400">Rp</span>
                        <input type="number" id="edit-amount" name="amount" required min="1" step="any"
                            class="w-full pl-10 pr-4 py-2.5 bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 rounded-xl text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:text-white">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="edit-category"
                            class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1.5">Kategori</label>
                        <select id="edit-category" name="category" required
                            class="w-full px-3 py-2.5 bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:text-white"></select>
                    </div>
                    <div>
                        <label for="edit-date"
                            class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1.5">Tanggal</label>
                        <input type="date" id="edit-date" name="date" required
                            class="w-full px-3 py-2.5 bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:text-white">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="closeEditModal()"
                        class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-4 py-2 rounded-xl text-sm font-semibold bg-indigo-600 hover:bg-indigo-700 text-white shadow-md shadow-indigo-500/20 transition-all cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ==================== MODAL KONFIRMASI HAPUS ==================== -->
    <div id="delete-modal"
        class="fixed inset-0 z-40 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div
            class="bg-white dark:bg-slate-900 rounded-2xl max-w-sm w-full p-5 sm:p-6 border border-slate-200 dark:border-slate-800 shadow-2xl text-center">
            <div
                class="w-12 h-12 rounded-full bg-rose-50 dark:bg-rose-950 text-rose-600 dark:text-rose-400 flex items-center justify-center mx-auto mb-3.5">
                <i data-lucide="trash-2" class="w-6 h-6"></i>
            </div>
            <h3 class="font-display font-bold text-base sm:text-lg text-slate-900 dark:text-white">Hapus Transaksi?</h3>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1.5" id="delete-modal-desc">
                Transaksi yang dihapus tidak dapat dikembalikan.
            </p>
            <form id="delete-form" method="POST" class="grid grid-cols-2 gap-3 mt-5">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeDeleteModal()"
                    class="py-2.5 px-4 rounded-xl text-sm font-semibold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                    class="py-2.5 px-4 rounded-xl text-sm font-semibold bg-rose-600 hover:bg-rose-700 text-white shadow-md shadow-rose-500/20 transition-all cursor-pointer">
                    Ya, Hapus
                </button>
            </form>
        </div>
    </div>

<!-- Data Dinamis dari Laravel untuk JavaScript -->
    @php
        $dashboardPayload = [
            'transactions' => $transactions,
            'calendarTransactions' => $calendarTransactions,
            'categoryData' => $expenseByCategory,
            'totalIncome' => (float) $totalIncome,
            'totalExpense' => (float) $totalExpense,
            'activeFilterMonth' => request('month'),
            'todayDate' => date('Y-m-d'),
        ];
    @endphp
    <script id="dashboard-data" type="application/json">
        @json($dashboardPayload)
    </script>

    <!-- File JavaScript Eksternal Dashboard -->
    <script src="{{ asset('js/dashboard.js') }}"></script>
</body>
</html>