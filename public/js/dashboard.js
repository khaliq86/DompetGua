const CATEGORIES = {
    expense: [
        'Makanan & Minuman',
        'Transportasi',
        'Tagihan & Utilitas',
        'Belanja',
        'Hiburan',
        'Kesehatan',
        'Lainnya'
    ],
    income: [
        'Gaji',
        'Investasi/Bonus',
        'Lainnya'
    ]
};

const CATEGORY_COLORS = {
    'Makanan & Minuman': '#f43f5e',
    'Transportasi': '#f59e0b',
    'Tagihan & Utilitas': '#6366f1',
    'Belanja': '#ec4899',
    'Hiburan': '#8b5cf6',
    'Kesehatan': '#14b8a6',
    'Gaji': '#10b981',
    'Investasi/Bonus': '#06b6d4',
    'Lainnya': '#64748b'
};

const MONTH_NAMES = [
    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
];
const DAY_NAMES = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

// Ambil data dari elemen JSON yang dikirim oleh Laravel Blade
const dataElement = document.getElementById('dashboard-data');
const appData = dataElement ? JSON.parse(dataElement.textContent) : {};

const rawTransactions = appData.transactions || [];
const calendarTransactions = appData.calendarTransactions || [];
const categoryData = appData.categoryData || {};
const totalIncome = Number(appData.totalIncome || 0);
const totalExpense = Number(appData.totalExpense || 0);
const activeFilterMonth = appData.activeFilterMonth || null;
const serverTodayDate = appData.todayDate || new Date().toISOString().slice(0, 10);

let doughnutChartInstance = null;
let barChartInstance = null;

// Kelompokkan transaksi per tanggal (YYYY-MM-DD)
const txByDate = {};
calendarTransactions.forEach(tx => {
    if (!txByDate[tx.date]) {
        txByDate[tx.date] = { items: [], income: 0, expense: 0 };
    }
    txByDate[tx.date].items.push(tx);
    if (tx.type === 'income') {
        txByDate[tx.date].income += tx.amount;
    } else {
        txByDate[tx.date].expense += tx.amount;
    }
});

const todayDate = new Date();
const todayStr = formatDateYMD(todayDate.getFullYear(), todayDate.getMonth() + 1, todayDate.getDate());

let calYear = todayDate.getFullYear();
let calMonth = todayDate.getMonth();
let selectedDateStr = todayStr;

if (activeFilterMonth && activeFilterMonth !== 'all' && activeFilterMonth.includes('-')) {
    const [fy, fm] = activeFilterMonth.split('-').map(Number);
    calYear = fy;
    calMonth = fm - 1;
    selectedDateStr = (fy === todayDate.getFullYear() && (fm - 1) === todayDate.getMonth())
        ? todayStr
        : formatDateYMD(fy, fm, 1);
}

// ==================== UTILITAS ====================
function formatDateYMD(year, month1Based, day) {
    return `${year}-${String(month1Based).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
}

function escapeHTML(str) {
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}

function formatRupiah(number) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(number);
}

// ==================== KONTROL RESPONSIF HP ====================
function toggleMobileForm(forceOpen = false) {
    if (window.innerWidth >= 768) return;
    const body = document.getElementById('mobile-form-body');
    const chevron = document.getElementById('mobile-form-chevron');
    const hint = document.getElementById('mobile-form-hint');

    const isHidden = body.classList.contains('hidden');
    if (forceOpen || isHidden) {
        body.classList.remove('hidden');
        if (chevron) chevron.classList.add('rotate-180');
        if (hint) hint.textContent = 'Ketuk untuk menutup formulir';
    } else {
        body.classList.add('hidden');
        if (chevron) chevron.classList.remove('rotate-180');
        if (hint) hint.textContent = 'Ketuk untuk membuka formulir input';
    }
}

function switchMobileChart(type) {
    const catWrap = document.getElementById('wrap-chart-cat');
    const barWrap = document.getElementById('wrap-chart-bar');
    const btnCat = document.getElementById('btn-chart-cat');
    const btnBar = document.getElementById('btn-chart-bar');

    const activeCls = 'px-2.5 py-1 rounded-md bg-white dark:bg-slate-900 text-indigo-600 dark:text-indigo-400 shadow-sm';
    const inactiveCls = 'px-2.5 py-1 rounded-md text-slate-500 dark:text-slate-400';

    if (type === 'category') {
        catWrap.classList.remove('hidden');
        barWrap.classList.add('hidden');
        barWrap.classList.remove('flex');
        btnCat.className = activeCls;
        btnBar.className = inactiveCls;
    } else {
        catWrap.classList.add('hidden');
        barWrap.classList.remove('hidden');
        barWrap.classList.add('flex');
        btnBar.className = activeCls;
        btnCat.className = inactiveCls;
        if (barChartInstance) barChartInstance.resize();
    }
}

// ==================== KALENDER INTERAKTIF ====================
function changeCalendarMonth(delta) {
    calMonth += delta;
    if (calMonth < 0) {
        calMonth = 11;
        calYear--;
    } else if (calMonth > 11) {
        calMonth = 0;
        calYear++;
    }
    renderCalendar();
}

function goToToday() {
    const now = new Date();
    calYear = now.getFullYear();
    calMonth = now.getMonth();
    selectedDateStr = formatDateYMD(calYear, calMonth + 1, now.getDate());
    renderCalendar();
    renderDailyDetails(selectedDateStr);
}

function selectCalendarDate(dateStr) {
    selectedDateStr = dateStr;
    renderCalendar();
    renderDailyDetails(dateStr);
}

function prefillSelectedDate() {
    toggleMobileForm(true);
    const dateInput = document.getElementById('add-date');
    const titleInput = document.getElementById('add-title');
    const formSection = document.getElementById('form-section');
    if (dateInput) dateInput.value = selectedDateStr;
    if (formSection) formSection.scrollIntoView({ behavior: 'smooth', block: 'center' });
    if (titleInput) setTimeout(() => titleInput.focus(), 350);
}

function renderCalendar() {
    const titleEl = document.getElementById('cal-month-title');
    const gridEl = document.getElementById('calendar-grid');
    if (!titleEl || !gridEl) return;

    titleEl.textContent = `${MONTH_NAMES[calMonth]} ${calYear}`;

    const firstDayOfWeek = new Date(calYear, calMonth, 1).getDay();
    const daysInMonth = new Date(calYear, calMonth + 1, 0).getDate();

    let html = '';

    for (let i = 0; i < firstDayOfWeek; i++) {
        html += `<div class="h-11 sm:h-14 lg:h-16 rounded-xl bg-slate-50/40 dark:bg-slate-800/20"></div>`;
    }

    for (let day = 1; day <= daysInMonth; day++) {
        const dateStr = formatDateYMD(calYear, calMonth + 1, day);
        const summary = txByDate[dateStr];
        const isSelected = dateStr === selectedDateStr;
        const isToday = dateStr === todayStr;

        let cellClasses = 'h-11 sm:h-14 lg:h-16 p-1 sm:p-1.5 rounded-xl border transition-all flex flex-col justify-between items-center cursor-pointer select-none ';
        if (isSelected) {
            cellClasses += 'bg-indigo-600 text-white border-indigo-600 shadow-md shadow-indigo-500/25';
        } else if (isToday) {
            cellClasses += 'bg-indigo-50/70 dark:bg-indigo-950/50 text-indigo-700 dark:text-indigo-300 border-indigo-300 dark:border-indigo-700 hover:bg-indigo-100/70';
        } else {
            cellClasses += 'bg-slate-50/80 dark:bg-slate-800/50 text-slate-700 dark:text-slate-200 border-slate-200/70 dark:border-slate-700/70 hover:border-indigo-400 dark:hover:border-indigo-500 hover:bg-white dark:hover:bg-slate-800';
        }

        let indicatorsHtml = '<div class="flex items-center justify-center gap-1 h-2">';
        if (summary) {
            if (summary.income > 0) {
                indicatorsHtml += `<span class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full ${isSelected ? 'bg-emerald-300' : 'bg-emerald-500'}"></span>`;
            }
            if (summary.expense > 0) {
                indicatorsHtml += `<span class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full ${isSelected ? 'bg-rose-300' : 'bg-rose-500'}"></span>`;
            }
        }
        indicatorsHtml += '</div>';

        html += `
            <button type="button" onclick="selectCalendarDate('${dateStr}')" class="${cellClasses}">
                <span class="text-xs sm:text-sm font-bold leading-none mt-0.5">${day}</span>
                ${indicatorsHtml}
            </button>
        `;
    }

    gridEl.innerHTML = html;
}

function renderDailyDetails(dateStr) {
    const labelEl = document.getElementById('selected-date-label');
    const incEl = document.getElementById('daily-income-total');
    const expEl = document.getElementById('daily-expense-total');
    const listEl = document.getElementById('daily-transaction-list');
    if (!labelEl || !incEl || !expEl || !listEl) return;

    const [y, m, d] = dateStr.split('-').map(Number);
    const dateObj = new Date(y, m - 1, d);
    const dayName = DAY_NAMES[dateObj.getDay()];

    labelEl.textContent = `${dayName}, ${d} ${MONTH_NAMES[m - 1]} ${y}`;

    const dayData = txByDate[dateStr] || { items: [], income: 0, expense: 0 };
    incEl.textContent = formatRupiah(dayData.income);
    expEl.textContent = formatRupiah(dayData.expense);

    if (dayData.items.length === 0) {
        listEl.innerHTML = `
            <div class="py-6 px-4 text-center rounded-xl border border-dashed border-slate-200 dark:border-slate-800">
                <div class="w-9 h-9 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-400 flex items-center justify-center mx-auto mb-2">
                    <i data-lucide="calendar-off" class="w-4 h-4"></i>
                </div>
                <p class="text-xs font-semibold text-slate-600 dark:text-slate-300">Tidak ada transaksi</p>
                <p class="text-[11px] text-slate-400 mt-0.5">Belum ada pemasukan/pengeluaran pada tanggal ini.</p>
                <button type="button" onclick="prefillSelectedDate()"
                        class="mt-2.5 inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition cursor-pointer">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Tambah Transaksi</span>
                </button>
            </div>
        `;
        if (typeof lucide !== 'undefined') lucide.createIcons();
        return;
    }

    listEl.innerHTML = dayData.items.map(tx => {
        const isIncome = tx.type === 'income';
        const safeTitle = escapeHTML(tx.title);
        const safeCat = escapeHTML(tx.category);
        const jsEscapedTitle = tx.title.replace(/\\/g, '\\\\').replace(/'/g, "\\'");

        return `
            <div class="p-2.5 sm:p-3 rounded-xl bg-slate-50/90 dark:bg-slate-800/50 border border-slate-200/70 dark:border-slate-700/70 flex items-center justify-between gap-2">
                <div class="flex items-center gap-2 min-w-0">
                    <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg flex items-center justify-center shrink-0 ${isIncome ? 'bg-emerald-100 dark:bg-emerald-950 text-emerald-600 dark:text-emerald-400' : 'bg-rose-100 dark:bg-rose-950 text-rose-600 dark:text-rose-400'}">
                        <i data-lucide="${isIncome ? 'arrow-down-left' : 'arrow-up-right'}" class="w-3.5 h-3.5 sm:w-4 sm:h-4"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-slate-800 dark:text-slate-100 truncate">${safeTitle}</p>
                        <p class="text-[10px] sm:text-[11px] text-slate-400 truncate">${safeCat}</p>
                    </div>
                </div>

                <div class="flex items-center gap-1.5 shrink-0">
                    <span class="text-xs font-bold ${isIncome ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400'}">
                        ${isIncome ? '+' : '-'} ${formatRupiah(tx.amount)}
                    </span>
                    <div class="flex items-center">
                        <button type="button"
                                onclick="openEditModal(this)"
                                data-id="${tx.id}"
                                data-title="${safeTitle}"
                                data-amount="${tx.amount}"
                                data-type="${tx.type}"
                                data-category="${safeCat}"
                                data-date="${tx.date}"
                                title="Edit"
                                class="p-1 rounded-lg text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 cursor-pointer">
                            <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                        </button>
                        <button type="button"
                                onclick="openDeleteModal('${tx.id}', '${jsEscapedTitle}', '${formatRupiah(tx.amount)}')"
                                title="Hapus"
                                class="p-1 rounded-lg text-slate-400 hover:text-rose-600 dark:hover:text-rose-400 cursor-pointer">
                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
    }).join('');

    if (typeof lucide !== 'undefined') lucide.createIcons();
}

// ==================== FORM, MODAL, GRAFIK & EXPORT ====================
function syncCategories(mode, selectedValue = null) {
    const container = mode === 'add' ? document : document.getElementById('edit-form');
    const checkedRadio = container.querySelector('input[name="type"]:checked');
    const selectEl = document.getElementById(mode === 'add' ? 'add-category' : 'edit-category');
    if (!checkedRadio || !selectEl) return;

    const options = CATEGORIES[checkedRadio.value] || [];
    selectEl.innerHTML = options.map(cat =>
        `<option value="${cat}" ${selectedValue === cat ? 'selected' : ''}>${cat}</option>`
    ).join('');
}

function toggleDarkMode() {
    const isDark = document.documentElement.classList.toggle('dark');
    localStorage.setItem('dompetku_theme_v1', isDark ? 'dark' : 'light');
    renderCharts();
}

function openEditModal(btn) {
    const id = btn.getAttribute('data-id');
    const title = btn.getAttribute('data-title');
    const amount = btn.getAttribute('data-amount');
    const type = btn.getAttribute('data-type');
    const category = btn.getAttribute('data-category');
    const date = btn.getAttribute('data-date');

    const form = document.getElementById('edit-form');
    form.action = '/transactions/' + id;
    document.getElementById('edit-title').value = title;
    document.getElementById('edit-amount').value = amount;
    document.getElementById('edit-date').value = date;

    const radio = form.querySelector(`input[name="type"][value="${type}"]`);
    if (radio) radio.checked = true;

    syncCategories('edit', category);

    const modal = document.getElementById('edit-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeEditModal() {
    const modal = document.getElementById('edit-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function openDeleteModal(id, title, formattedAmount) {
    document.getElementById('delete-form').action = '/transactions/' + id;
    document.getElementById('delete-modal-desc').textContent =
        `Apakah Anda yakin ingin menghapus "${title}" sebesar ${formattedAmount}?`;

    const modal = document.getElementById('delete-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeDeleteModal() {
    const modal = document.getElementById('delete-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function toggleExportMenu(type) {
    const excelMenu = document.getElementById('export-menu-excel');
    const pdfMenu = document.getElementById('export-menu-pdf');

    if (type === 'excel') {
        if (pdfMenu) pdfMenu.classList.add('hidden');
        if (excelMenu) excelMenu.classList.toggle('hidden');
    } else if (type === 'pdf') {
        if (excelMenu) excelMenu.classList.add('hidden');
        if (pdfMenu) pdfMenu.classList.toggle('hidden');
    }
}

document.addEventListener('click', function (e) {
    const excelWrapper = document.getElementById('export-excel-wrapper');
    const pdfWrapper = document.getElementById('export-pdf-wrapper');
    const excelMenu = document.getElementById('export-menu-excel');
    const pdfMenu = document.getElementById('export-menu-pdf');

    if (excelWrapper && excelMenu && !excelWrapper.contains(e.target)) {
        excelMenu.classList.add('hidden');
    }
    if (pdfWrapper && pdfMenu && !pdfWrapper.contains(e.target)) {
        pdfMenu.classList.add('hidden');
    }
});

function renderCharts() {
    if (typeof Chart === 'undefined') return;

    const isDark = document.documentElement.classList.contains('dark');
    const textColor = isDark ? '#94a3b8' : '#64748b';
    const gridColor = isDark ? 'rgba(51, 65, 85, 0.4)' : 'rgba(226, 232, 240, 0.7)';

    const doughnutLabels = Object.keys(categoryData);
    const doughnutValues = Object.values(categoryData);
    const doughnutColors = doughnutLabels.map(cat => CATEGORY_COLORS[cat] || '#64748b');

    if (doughnutChartInstance) doughnutChartInstance.destroy();
    const doughnutCanvas = document.getElementById('expenseDoughnutChart');
    if (doughnutCanvas) {
        doughnutChartInstance = new Chart(doughnutCanvas, {
            type: 'doughnut',
            data: {
                labels: doughnutLabels,
                datasets: [{
                    data: doughnutValues,
                    backgroundColor: doughnutColors,
                    borderWidth: 2,
                    borderColor: isDark ? '#0f172a' : '#ffffff',
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '66%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: textColor, boxWidth: 10, padding: 8, font: { size: 10, family: 'Inter' } }
                    },
                    tooltip: {
                        callbacks: {
                            label: function (ctx) {
                                const val = ctx.raw || 0;
                                const pct = totalExpense > 0 ? Math.round((val / totalExpense) * 100) : 0;
                                return ` ${ctx.label}: ${formatRupiah(val)} (${pct}%)`;
                            }
                        }
                    }
                }
            }
        });
    }

    if (barChartInstance) barChartInstance.destroy();
    const barCanvas = document.getElementById('comparisonBarChart');
    if (barCanvas) {
        barChartInstance = new Chart(barCanvas, {
            type: 'bar',
            data: {
                labels: ['Pemasukan', 'Pengeluaran'],
                datasets: [{
                    label: 'Total (IDR)',
                    data: [totalIncome, totalExpense],
                    backgroundColor: ['#10b981', '#f43f5e'],
                    borderRadius: 10,
                    barThickness: 40
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: ctx => ` ${formatRupiah(ctx.raw || 0)}`
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: textColor, font: { size: 11, weight: '600', family: 'Inter' } }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: gridColor },
                        border: { display: false },
                        ticks: {
                            color: textColor,
                            font: { size: 10, family: 'Inter' },
                            callback: function (v) {
                                if (v >= 1000000) return 'Rp ' + (v / 1000000).toFixed(1) + 'jt';
                                if (v >= 1000) return 'Rp ' + (v / 1000).toFixed(0) + 'rb';
                                return 'Rp ' + v;
                            }
                        }
                    }
                }
            }
        });
    }
}

document.addEventListener('DOMContentLoaded', function () {
    if (typeof lucide !== 'undefined') lucide.createIcons();
    syncCategories('add');
    renderCharts();
    renderCalendar();
    renderDailyDetails(selectedDateStr);

    ['edit-modal', 'delete-modal'].forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            el.addEventListener('click', e => {
                if (e.target === el) {
                    el.classList.add('hidden');
                    el.classList.remove('flex');
                }
            });
        }
    });
});