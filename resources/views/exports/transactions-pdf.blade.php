<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan — DompetGua/title>
        <style>
            @page {
                margin: 18mm 14mm 18mm 14mm;
            }

            * {
                box-sizing: border-box;
            }

            body {
                font-family: 'DejaVu Sans', sans-serif;
                font-size: 10px;
                color: #1e293b;
                line-height: 1.45;
                margin: 0;
                padding: 0;
            }

            /* Header Banner */
            .header-banner {
                background-color: #3730a3;
                color: #ffffff;
                padding: 18px 20px;
                border-radius: 10px 10px 0 0;
            }

            .header-banner h1 {
                margin: 0;
                font-size: 16px;
                font-weight: bold;
                letter-spacing: 0.4px;
            }

            .header-banner p {
                margin: 4px 0 0 0;
                font-size: 10px;
                color: #c7d2fe;
            }

            /* Sub-header Metadata */
            .meta-bar {
                background-color: #eef2ff;
                border: 1px solid #c7d2fe;
                border-top: none;
                padding: 9px 16px;
                border-radius: 0 0 10px 10px;
                margin-bottom: 16px;
            }

            .meta-table {
                width: 100%;
                border-collapse: collapse;
            }

            .meta-table td {
                font-size: 9.5px;
                color: #312e81;
                padding: 0;
            }

            .meta-label {
                color: #6366f1;
                font-weight: bold;
            }

            /* Judul Section */
            .section-title {
                font-size: 9.5px;
                font-weight: bold;
                text-transform: uppercase;
                letter-spacing: 0.6px;
                color: #475569;
                margin: 0 0 8px 0;
            }

            /* Kartu Ringkasan 3 Kolom */
            .summary-table {
                width: 100%;
                border-collapse: separate;
                border-spacing: 8px 0;
                margin: 0 -8px 18px -8px;
            }

            .summary-card {
                width: 33.33%;
                padding: 12px 14px;
                border-radius: 8px;
                vertical-align: top;
            }

            .card-income {
                background-color: #ecfdf5;
                border: 1px solid #6ee7b7;
                border-left: 4px solid #10b981;
            }

            .card-expense {
                background-color: #fff1f2;
                border: 1px solid #fda4af;
                border-left: 4px solid #f43f5e;
            }

            .card-balance {
                background-color: #eef2ff;
                border: 1px solid #a5b4fc;
                border-left: 4px solid #4f46e5;
            }

            .card-label {
                font-size: 8.5px;
                font-weight: bold;
                text-transform: uppercase;
                letter-spacing: 0.4px;
                margin-bottom: 4px;
            }

            .card-income .card-label {
                color: #065f46;
            }

            .card-expense .card-label {
                color: #9f1239;
            }

            .card-balance .card-label {
                color: #3730a3;
            }

            .card-value {
                font-size: 13px;
                font-weight: bold;
            }

            .card-income .card-value {
                color: #059669;
            }

            .card-expense .card-value {
                color: #e11d48;
            }

            .card-balance .card-value {
                color: #4338ca;
            }

            .card-balance.negative .card-value {
                color: #e11d48;
            }

            /* Ringkasan Kategori Pengeluaran */
            .cat-box {
                border: 1px solid #e2e8f0;
                border-radius: 8px;
                padding: 10px 14px;
                margin-bottom: 18px;
                background-color: #f8fafc;
            }

            .cat-table {
                width: 100%;
                border-collapse: collapse;
            }

            .cat-table td {
                padding: 4px 0;
                font-size: 9px;
                vertical-align: middle;
            }

            .bar-track {
                width: 100%;
                height: 7px;
                background-color: #e2e8f0;
                border-radius: 4px;
                overflow: hidden;
            }

            .bar-fill {
                height: 7px;
                background-color: #4f46e5;
                border-radius: 4px;
            }

            /* Tabel Rincian Transaksi */
            .tx-table {
                width: 100%;
                border-collapse: collapse;
            }

            .tx-table thead {
                display: table-header-group;
            }

            .tx-table tr {
                page-break-inside: avoid;
            }

            .tx-table th {
                background-color: #1e293b;
                color: #ffffff;
                font-size: 9px;
                font-weight: bold;
                text-transform: uppercase;
                letter-spacing: 0.4px;
                padding: 9px 8px;
                border: 1px solid #1e293b;
            }

            .tx-table td {
                padding: 8px;
                font-size: 9.5px;
                border-bottom: 1px solid #e2e8f0;
                border-left: 1px solid #f1f5f9;
                border-right: 1px solid #f1f5f9;
                vertical-align: middle;
            }

            .tx-table tbody tr:nth-child(even) {
                background-color: #f8fafc;
            }

            .text-center {
                text-align: center;
            }

            .text-left {
                text-align: left;
            }

            .text-right {
                text-align: right;
            }

            /* Badge Tipe */
            .badge {
                display: inline-block;
                padding: 2px 7px;
                border-radius: 4px;
                font-size: 8.5px;
                font-weight: bold;
            }

            .badge-income {
                background-color: #dcfce7;
                color: #15803d;
            }

            .badge-expense {
                background-color: #ffe4e6;
                color: #be123c;
            }

            .amount-income {
                color: #059669;
                font-weight: bold;
                white-space: nowrap;
            }

            .amount-expense {
                color: #e11d48;
                font-weight: bold;
                white-space: nowrap;
            }

            /* Footer Tabel */
            .tx-table tfoot td {
                background-color: #e2e8f0;
                font-weight: bold;
                font-size: 10px;
                color: #0f172a;
                padding: 9px 8px;
                border-top: 2px solid #94a3b8;
                border-bottom: 2px solid #94a3b8;
            }

            /* Page Footer */
            .page-footer {
                position: fixed;
                bottom: -10mm;
                left: 0;
                right: 0;
                font-size: 8.5px;
                color: #94a3b8;
                border-top: 1px solid #e2e8f0;
                padding-top: 4px;
            }

            .page-number:after {
                content: "Halaman " counter(page) " dari " counter(pages);
            }
        </style>
</head>

<body>
    @php
        $indoMonths = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];
    @endphp

    <!-- Footer Halaman Otomatis -->
    <div class="page-footer">
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td class="text-left">DompetGua — Laporan Keuangan Pribadi</td>
                <td class="text-right"><span class="page-number"></span></td>
            </tr>
        </table>
    </div>

    <!-- Header Banner -->
    <div class="header-banner">
        <h1>DOMPETGUA — LAPORAN KEUANGAN PRIBADI</h1>
        <p>Ringkasan Arus Kas &amp; Rincian Riwayat Transaksi</p>
    </div>

    <!-- Metadata -->
    <div class="meta-bar">
        <table class="meta-table">
            <tr>
                <td style="width: 45%;"><span class="meta-label">Pemilik:</span> {{ $user->name }} ({{ $user->email }})
                </td>
                <td style="width: 30%;"><span class="meta-label">Periode:</span> {{ $periodLabel }}</td>
                <td style="width: 25%; text-align: right;"><span class="meta-label">Dicetak:</span> {{ $printedAt }}
                </td>
            </tr>
        </table>
    </div>

    <!-- Ringkasan Arus Kas -->
    <p class="section-title">Ringkasan Arus Kas</p>
    <table class="summary-table">
        <tr>
            <td class="summary-card card-income">
                <div class="card-label">Total Pemasukan</div>
                <div class="card-value">Rp {{ number_format($totalIncome, 0, ',', '.') }}</div>
            </td>
            <td class="summary-card card-expense">
                <div class="card-label">Total Pengeluaran</div>
                <div class="card-value">Rp {{ number_format($totalExpense, 0, ',', '.') }}</div>
            </td>
            <td class="summary-card card-balance {{ $balance < 0 ? 'negative' : '' }}">
                <div class="card-label">Sisa Saldo Bersih</div>
                <div class="card-value">
                    {{ $balance < 0 ? '-' : '' }}Rp {{ number_format(abs($balance), 0, ',', '.') }}
                </div>
            </td>
        </tr>
    </table>

    <!-- Proporsi Pengeluaran per Kategori -->
    @if ($expenseByCategory->isNotEmpty())
        <p class="section-title">Proporsi Pengeluaran per Kategori</p>
        <div class="cat-box">
            <table class="cat-table">
                @foreach ($expenseByCategory as $cat)
                    <tr>
                        <td style="width: 28%; font-weight: bold; color: #334155;">{{ $cat['category'] }}</td>
                        <td style="width: 42%; padding-right: 10px;">
                            <div class="bar-track">
                                <div class="bar-fill" style="width: {{ min(100, max(2, $cat['percentage'])) }}%;"></div>
                            </div>
                        </td>
                        <td style="width: 10%; text-align: right; color: #64748b;">{{ $cat['percentage'] }}%</td>
                        <td style="width: 20%; text-align: right; font-weight: bold; color: #e11d48;">
                            Rp {{ number_format($cat['amount'], 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </table>
        </div>
    @endif

    <!-- Tabel Rincian Riwayat Transaksi -->
    <p class="section-title">Rincian Riwayat Transaksi ({{ $transactions->count() }} Transaksi)</p>
    <table class="tx-table">
        <thead>
            <tr>
                <th style="width: 6%;" class="text-center">No</th>
                <th style="width: 17%;" class="text-center">Tanggal</th>
                <th style="width: 31%;" class="text-left">Judul / Keterangan</th>
                <th style="width: 18%;" class="text-center">Kategori</th>
                <th style="width: 12%;" class="text-center">Tipe</th>
                <th style="width: 16%;" class="text-right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $index => $trx)
                @php
                    $isIncome = $trx->type === 'income';
                    $d = \Carbon\Carbon::parse($trx->date);
                    $tgl = $d->format('d') . ' ' . ($indoMonths[(int) $d->format('n')] ?? $d->format('M')) . ' ' . $d->format('Y');
                @endphp
                <tr>
                    <td class="text-center" style="color: #64748b;">{{ $index + 1 }}</td>
                    <td class="text-center" style="color: #475569; white-space: nowrap;">{{ $tgl }}</td>
                    <td class="text-left" style="font-weight: bold; color: #0f172a;">{{ $trx->title }}</td>
                    <td class="text-center" style="color: #334155;">{{ $trx->category }}</td>
                    <td class="text-center">
                        <span class="badge {{ $isIncome ? 'badge-income' : 'badge-expense' }}">
                            {{ $isIncome ? 'Pemasukan' : 'Pengeluaran' }}
                        </span>
                    </td>
                    <td class="text-right {{ $isIncome ? 'amount-income' : 'amount-expense' }}">
                        {{ $isIncome ? '+' : '-' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center" style="padding: 20px; color: #64748b; font-style: italic;">
                        Belum ada data transaksi pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
        @if ($transactions->isNotEmpty())
            <tfoot>
                <tr>
                    <td colspan="4" class="text-right">TOTAL SISA SALDO PERIODE INI</td>
                    <td class="text-center">{{ $transactions->count() }} Data</td>
                    <td class="text-right" style="color: {{ $balance < 0 ? '#e11d48' : '#3730a3' }};">
                        {{ $balance < 0 ? '-' : '' }}Rp {{ number_format(abs($balance), 0, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
        @endif
    </table>
</body>

</html>