<x-app-layout>
    <!-- Pastikan Tailwind CSS & Chart.js selalu termuat sempurna -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                DompetKu — Pencatat Keuangan Pribadi
            </h2>
            <span class="text-sm text-gray-500">Halo, {{ Auth::user()->name }}</span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Notifikasi Sukses -->
            @if (session('success'))
                <div
                    class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-lg flex justify-between items-center">
                    <span>{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()"
                        class="text-emerald-600 font-bold text-lg leading-none">&times;</button>
                </div>
            @endif

            <!-- Notifikasi Error Validasi -->
            @if ($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-lg">
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- 1. Kartu Ringkasan Saldo -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <p class="text-sm font-medium text-gray-500">Saldo Bersih</p>
                    <p class="text-2xl font-bold mt-2 {{ $balance >= 0 ? 'text-indigo-600' : 'text-rose-600' }}">
                        Rp {{ number_format($balance, 0, ',', '.') }}
                    </p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <p class="text-sm font-medium text-gray-500">Total Pemasukan</p>
                    <p class="text-2xl font-bold text-emerald-600 mt-2">
                        + Rp {{ number_format($totalIncome, 0, ',', '.') }}
                    </p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <p class="text-sm font-medium text-gray-500">Total Pengeluaran</p>
                    <p class="text-2xl font-bold text-rose-600 mt-2">
                        - Rp {{ number_format($totalExpense, 0, ',', '.') }}
                    </p>
                </div>
            </div>

            <!-- 2. Form Tambah Transaksi & Grafik -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Form Input -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Tambah Transaksi</h3>
                    <form action="{{ route('transactions.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="addType" class="block text-sm font-medium text-gray-700 mb-1">Tipe
                                Transaksi</label>
                            <select id="addType" name="type" onchange="syncCategories('addType', 'addCategory')"
                                class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                <option value="expense">Pengeluaran (-)</option>
                                <option value="income">Pemasukan (+)</option>
                            </select>
                        </div>

                        <div>
                            <label for="addTitle" class="block text-sm font-medium text-gray-700 mb-1">Judul /
                                Keterangan</label>
                            <input id="addTitle" type="text" name="title" required placeholder="Contoh: Makan Siang"
                                class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label for="addAmount" class="block text-sm font-medium text-gray-700 mb-1">Nominal
                                (Rp)</label>
                            <input id="addAmount" type="number" name="amount" required min="1" step="any"
                                placeholder="50000"
                                class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label for="addCategory"
                                class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                            <select id="addCategory" name="category" required
                                class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            </select>
                        </div>

                        <div>
                            <label for="addDate" class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                            <input id="addDate" type="date" name="date" required value="{{ date('Y-m-d') }}"
                                class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        </div>

                        <button type="submit"
                            class="w-full bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white font-semibold py-2.5 px-4 rounded-lg transition text-sm cursor-pointer">
                            Simpan Transaksi
                        </button>
                    </form>
                </div>

                <!-- Grafik Analitik -->
                <div
                    class="lg:col-span-2 bg-white p-6 rounded-xl shadow-sm border border-gray-200 flex flex-col justify-between">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Ringkasan Visual</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center my-auto">
                        <!-- Tinggi dikunci 240px agar kanvas tidak meluap menutupi elemen di bawahnya -->
                        <div style="position: relative; height: 240px; width: 100%; overflow: hidden;">
                            <canvas id="categoryChart"></canvas>
                        </div>
                        <div style="position: relative; height: 240px; width: 100%; overflow: hidden;">
                            <canvas id="comparisonChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Filter & Tabel Riwayat Transaksi -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div
                    class="p-6 border-b border-gray-200 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <h3 class="text-lg font-semibold text-gray-800">Riwayat Transaksi</h3>

                    <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-center gap-2">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari transaksi..."
                            class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">

                        <input type="month" name="month" value="{{ request('month') }}"
                            class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">

                        <select name="type"
                            class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                            <option value="">Semua Tipe</option>
                            <option value="income" @selected(request('type') === 'income')>Pemasukan</option>
                            <option value="expense" @selected(request('type') === 'expense')>Pengeluaran</option>
                        </select>

                        <button type="submit"
                            class="bg-gray-800 hover:bg-gray-900 text-white px-4 py-2 rounded-lg text-sm font-medium cursor-pointer">
                            Filter
                        </button>

                        @if(request()->hasAny(['search', 'month', 'type']))
                            <a href="{{ route('dashboard') }}"
                                class="text-sm text-gray-500 hover:text-gray-700 px-2">Reset</a>
                        @endif
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50 text-gray-600 font-medium">
                            <tr>
                                <th class="px-6 py-3 text-left">Tanggal</th>
                                <th class="px-6 py-3 text-left">Judul</th>
                                <th class="px-6 py-3 text-left">Kategori</th>
                                <th class="px-6 py-3 text-right">Nominal</th>
                                <th class="px-6 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse ($transactions as $trx)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-500">
                                        {{ $trx->date->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4 font-medium text-gray-800">
                                        {{ $trx->title }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span
                                            class="px-2.5 py-1 rounded-full text-xs font-medium {{ $trx->type === 'income' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                            {{ $trx->category }}
                                        </span>
                                    </td>
                                    <td
                                        class="px-6 py-4 whitespace-nowrap text-right font-semibold {{ $trx->type === 'income' ? 'text-emerald-600' : 'text-rose-600' }}">
                                        {{ $trx->type === 'income' ? '+' : '-' }} Rp
                                        {{ number_format($trx->amount, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center space-x-3">
                                        <button type="button" onclick="openEditModal(this)" data-id="{{ $trx->id }}"
                                            data-title="{{ $trx->title }}" data-amount="{{ (float) $trx->amount }}"
                                            data-type="{{ $trx->type }}" data-category="{{ $trx->category }}"
                                            data-date="{{ $trx->date->format('Y-m-d') }}"
                                            class="text-indigo-600 hover:text-indigo-900 font-medium cursor-pointer">
                                            Edit
                                        </button>

                                        <form action="{{ route('transactions.destroy', $trx) }}" method="POST"
                                            class="inline"
                                            onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-rose-600 hover:text-rose-900 font-medium cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                                        Belum ada data transaksi. Mulai catat transaksi pertamamu di formulir di atas!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit Transaksi (Tersembunyi secara default) -->
    <div id="editModal" style="display: none;" class="fixed inset-0 z-50 items-center justify-center bg-black/50 p-4">
        <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-xl">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Edit Transaksi</h3>
            <form id="editForm" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="editType" class="block text-sm font-medium text-gray-700 mb-1">Tipe Transaksi</label>
                    <select id="editType" name="type" onchange="syncCategories('editType', 'editCategory')"
                        class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm">
                        <option value="expense">Pengeluaran (-)</option>
                        <option value="income">Pemasukan (+)</option>
                    </select>
                </div>

                <div>
                    <label for="editTitle" class="block text-sm font-medium text-gray-700 mb-1">Judul</label>
                    <input id="editTitle" type="text" name="title" required
                        class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm">
                </div>

                <div>
                    <label for="editAmount" class="block text-sm font-medium text-gray-700 mb-1">Nominal (Rp)</label>
                    <input id="editAmount" type="number" name="amount" required min="1" step="any"
                        class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm">
                </div>

                <div>
                    <label for="editCategory" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select id="editCategory" name="category" required
                        class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm">
                    </select>
                </div>

                <div>
                    <label for="editDate" class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                    <input id="editDate" type="date" name="date" required
                        class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm">
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeEditModal()"
                        class="px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-4 py-2 text-sm bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const categoryList = {
            expense: ['Makanan & Minuman', 'Transportasi', 'Tagihan & Utilitas', 'Belanja', 'Hiburan', 'Kesehatan', 'Lainnya'],
            income: ['Gaji', 'Bonus', 'Freelance', 'Investasi', 'Hadiah', 'Lainnya']
        };

        function syncCategories(typeSelectId, categorySelectId, selectedValue = null) {
            const typeEl = document.getElementById(typeSelectId);
            const catEl = document.getElementById(categorySelectId);
            if (!typeEl || !catEl) return;

            const options = categoryList[typeEl.value] || [];
            catEl.innerHTML = '';

            options.forEach(function (cat) {
                const opt = document.createElement('option');
                opt.value = cat;
                opt.textContent = cat;
                if (selectedValue === cat) {
                    opt.selected = true;
                }
                catEl.appendChild(opt);
            });
        }

        function openEditModal(btn) {
            const id = btn.getAttribute('data-id');
            const title = btn.getAttribute('data-title');
            const amount = btn.getAttribute('data-amount');
            const type = btn.getAttribute('data-type');
            const category = btn.getAttribute('data-category');
            const date = btn.getAttribute('data-date');

            document.getElementById('editForm').action = '/transactions/' + id;
            document.getElementById('editType').value = type;
            document.getElementById('editTitle').value = title;
            document.getElementById('editAmount').value = amount;
            document.getElementById('editDate').value = date;

            syncCategories('editType', 'editCategory', category);

            const modal = document.getElementById('editModal');
            modal.style.display = 'flex';
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        document.addEventListener('DOMContentLoaded', function () {
            // Isi opsi kategori pertama kali saat halaman dibuka
            syncCategories('addType', 'addCategory');

            // Tutup modal jika area gelap di luar kotak diklik
            const editModal = document.getElementById('editModal');
            editModal.addEventListener('click', function (e) {
                if (e.target === editModal) {
                    closeEditModal();
                }
            });

            // Inisialisasi Grafik
            const categoryData = @json($expenseByCategory);
            const totalIncome = @json((float) $totalIncome);
            const totalExpense = @json((float) $totalExpense);

            const catLabels = Object.keys(categoryData);
            const catValues = Object.values(categoryData);

            new Chart(document.getElementById('categoryChart'), {
                type: 'doughnut',
                data: {
                    labels: catLabels.length ? catLabels : ['Belum ada pengeluaran'],
                    datasets: [{
                        data: catValues.length ? catValues : [1],
                        backgroundColor: catValues.length
                            ? ['#6366f1', '#f43f5e', '#f59e0b', '#10b981', '#8b5cf6', '#ec4899', '#64748b']
                            : ['#e5e7eb'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } },
                        title: { display: true, text: 'Proporsi Pengeluaran' }
                    }
                }
            });

            new Chart(document.getElementById('comparisonChart'), {
                type: 'bar',
                data: {
                    labels: ['Pemasukan', 'Pengeluaran'],
                    datasets: [{
                        label: 'Nominal (Rp)',
                        data: [totalIncome, totalExpense],
                        backgroundColor: ['#10b981', '#f43f5e'],
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        title: { display: true, text: 'Pemasukan vs Pengeluaran' }
                    },
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });
        });
    </script>
</x-app-layout>