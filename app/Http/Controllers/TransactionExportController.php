<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TransactionExportController extends Controller
{
    private const MONTH_NAMES = [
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

    /**
     * Siapkan data transaksi & ringkasan berdasarkan filter bulan.
     */
    private function prepareExportData(Request $request): array
    {
        $user = Auth::user();
        $month = $request->query('month', 'all');

        $query = Transaction::where('user_id', $user->id)
            ->orderBy('date', 'desc')
            ->orderBy('id', 'desc');

        $periodLabel = 'Semua Waktu';
        $fileSlug = 'Semua_Waktu';

        if ($month && $month !== 'all' && preg_match('/^\d{4}-\d{2}$/', $month)) {
            [$year, $monthNum] = array_map('intval', explode('-', $month));
            $query->whereYear('date', $year)->whereMonth('date', $monthNum);

            $monthName = self::MONTH_NAMES[$monthNum] ?? $month;
            $periodLabel = "{$monthName} {$year}";
            $fileSlug = "{$monthName}_{$year}";
        }

        $transactions = $query->get();

        $totalIncome = (float) $transactions->where('type', 'income')->sum('amount');
        $totalExpense = (float) $transactions->where('type', 'expense')->sum('amount');
        $balance = $totalIncome - $totalExpense;

        // Ringkasan pengeluaran per kategori (untuk tampilan PDF)
        $expenseByCategory = $transactions
            ->where('type', 'expense')
            ->groupBy('category')
            ->map(function ($items, $category) use ($totalExpense) {
                $amount = (float) $items->sum('amount');
                $percentage = $totalExpense > 0 ? round(($amount / $totalExpense) * 100, 1) : 0;

                return [
                    'category' => $category,
                    'amount' => $amount,
                    'percentage' => $percentage,
                ];
            })
            ->sortByDesc('amount')
            ->values();

        return [
            'user' => $user,
            'transactions' => $transactions,
            'periodLabel' => $periodLabel,
            'fileSlug' => $fileSlug,
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'balance' => $balance,
            'expenseByCategory' => $expenseByCategory,
            'printedAt' => now()->format('d/m/Y H:i'),
        ];
    }

    /**
     * Ekspor Laporan ke Format Excel (.xlsx).
     */
    public function exportExcel(Request $request): StreamedResponse
    {
        $data = $this->prepareExportData($request);
        $user = $data['user'];
        $transactions = $data['transactions'];
        $periodLabel = $data['periodLabel'];
        $fileSlug = $data['fileSlug'];
        $printedAt = $data['printedAt'];

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Keuangan');
        $sheet->getDefaultRowDimension()->setRowHeight(22);

        // 1. Banner Judul Utama
        $sheet->mergeCells('A1:F1');
        $sheet->setCellValue('A1', 'DOMPETGUA — LAPORAN KEUANGAN PRIBADI');
        $sheet->getRowDimension(1)->setRowHeight(36);
        $sheet->getStyle('A1:F1')->applyFromArray([
            'font' => [
                'name' => 'Calibri',
                'bold' => true,
                'size' => 15,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4338CA'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_LEFT,
                'vertical' => Alignment::VERTICAL_CENTER,
                'indent' => 1,
            ],
        ]);

        // Sub-header Info Akun & Periode
        $sheet->mergeCells('A2:F2');
        $sheet->setCellValue('A2', "Pemilik: {$user->name} ({$user->email})   |   Periode: {$periodLabel}   |   Dicetak: {$printedAt}");
        $sheet->getRowDimension(2)->setRowHeight(24);
        $sheet->getStyle('A2:F2')->applyFromArray([
            'font' => [
                'name' => 'Calibri',
                'size' => 10,
                'bold' => true,
                'color' => ['rgb' => '3730A3'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'EEF2FF'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_LEFT,
                'vertical' => Alignment::VERTICAL_CENTER,
                'indent' => 1,
            ],
            'borders' => [
                'bottom' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['rgb' => 'C7D2FE']],
            ],
        ]);

        $sheet->getRowDimension(3)->setRowHeight(10);

        // 2. Kartu Ringkasan Arus Kas
        $sheet->mergeCells('A4:F4');
        $sheet->setCellValue('A4', 'RINGKASAN ARUS KAS');
        $sheet->getRowDimension(4)->setRowHeight(22);
        $sheet->getStyle('A4')->applyFromArray([
            'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => '475569']],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);

        $sheet->mergeCells('A5:B5');
        $sheet->mergeCells('A6:B6');
        $sheet->mergeCells('C5:D5');
        $sheet->mergeCells('C6:D6');
        $sheet->mergeCells('E5:F5');
        $sheet->mergeCells('E6:F6');

        $sheet->getRowDimension(5)->setRowHeight(20);
        $sheet->getRowDimension(6)->setRowHeight(28);

        $sheet->setCellValue('A5', 'TOTAL PEMASUKAN');
        $sheet->setCellValue('C5', 'TOTAL PENGELUARAN');
        $sheet->setCellValue('E5', 'SISA SALDO BERSIH');

        $currencyFormat = '"Rp "#,##0;-"Rp "#,##0;"Rp "0';

        // Kartu Pemasukan
        $sheet->getStyle('A5:B6')->applyFromArray([
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'ECFDF5']],
            'borders' => ['outline' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '6EE7B7']]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getStyle('A5')->getFont()->setBold(true)->setSize(9)->getColor()->setRGB('065F46');
        $sheet->getStyle('A6')->getFont()->setBold(true)->setSize(13)->getColor()->setRGB('059669');
        $sheet->getStyle('A6')->getNumberFormat()->setFormatCode($currencyFormat);

        // Kartu Pengeluaran
        $sheet->getStyle('C5:D6')->applyFromArray([
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FFF1F2']],
            'borders' => ['outline' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'FDA4AF']]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getStyle('C5')->getFont()->setBold(true)->setSize(9)->getColor()->setRGB('9F1239');
        $sheet->getStyle('C6')->getFont()->setBold(true)->setSize(13)->getColor()->setRGB('E11D48');
        $sheet->getStyle('C6')->getNumberFormat()->setFormatCode($currencyFormat);

        // Kartu Sisa Saldo
        $sheet->getStyle('E5:F6')->applyFromArray([
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'EEF2FF']],
            'borders' => ['outline' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'A5B4FC']]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getStyle('E5')->getFont()->setBold(true)->setSize(9)->getColor()->setRGB('3730A3');
        $sheet->getStyle('E6')->getFont()->setBold(true)->setSize(13)->getColor()->setRGB('4338CA');
        $sheet->getStyle('E6')->getNumberFormat()->setFormatCode($currencyFormat);

        $sheet->getRowDimension(7)->setRowHeight(12);

        // 3. Tabel Rincian Transaksi
        $sheet->mergeCells('A8:F8');
        $sheet->setCellValue('A8', 'RINCIAN RIWAYAT TRANSAKSI');
        $sheet->getRowDimension(8)->setRowHeight(22);
        $sheet->getStyle('A8')->applyFromArray([
            'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => '475569']],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);

        $headers = [
            'A9' => 'No',
            'B9' => 'Tanggal',
            'C9' => 'Judul / Keterangan',
            'D9' => 'Kategori',
            'E9' => 'Tipe',
            'F9' => 'Nominal (IDR)',
        ];
        foreach ($headers as $cell => $text) {
            $sheet->setCellValue($cell, $text);
        }

        $sheet->getRowDimension(9)->setRowHeight(28);
        $sheet->getStyle('A9:F9')->applyFromArray([
            'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E293B']],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '334155']]],
        ]);
        $sheet->getStyle('A9:B9')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('C9')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT)->setIndent(1);
        $sheet->getStyle('D9:E9')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('F9')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

        $startRow = 10;
        if ($transactions->isEmpty()) {
            $sheet->setCellValue('A6', 0);
            $sheet->setCellValue('C6', 0);
            $sheet->setCellValue('E6', 0);

            $sheet->mergeCells('A10:F10');
            $sheet->setCellValue('A10', 'Belum ada data transaksi pada periode ini.');
            $sheet->getRowDimension(10)->setRowHeight(30);
            $sheet->getStyle('A10:F10')->applyFromArray([
                'font' => ['italic' => true, 'color' => ['rgb' => '64748B']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E2E8F0']]],
            ]);
        } else {
            $row = $startRow;
            foreach ($transactions as $index => $trx) {
                $isIncome = $trx->type === 'income';
                $dateObj = Carbon::parse($trx->date);
                $formattedDate = $dateObj->format('d') . ' ' . (self::MONTH_NAMES[(int) $dateObj->format('n')] ?? $dateObj->format('M')) . ' ' . $dateObj->format('Y');

                $sheet->setCellValue("A{$row}", $index + 1);
                $sheet->setCellValue("B{$row}", $formattedDate);
                $sheet->setCellValue("C{$row}", $trx->title);
                $sheet->setCellValue("D{$row}", $trx->category);
                $sheet->setCellValue("E{$row}", $isIncome ? 'Pemasukan' : 'Pengeluaran');
                $sheet->setCellValue("F{$row}", (float) $trx->amount);

                $sheet->getRowDimension($row)->setRowHeight(23);

                $rowBg = ($index % 2 === 1) ? 'F8FAFC' : 'FFFFFF';
                $sheet->getStyle("A{$row}:F{$row}")->applyFromArray([
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $rowBg]],
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E2E8F0']]],
                    'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
                ]);

                $sheet->getStyle("A{$row}:B{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("C{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT)->setIndent(1);
                $sheet->getStyle("D{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                if ($isIncome) {
                    $sheet->getStyle("E{$row}")->applyFromArray([
                        'font' => ['bold' => true, 'size' => 9, 'color' => ['rgb' => '15803D']],
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DCFCE7']],
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                    ]);
                    $sheet->getStyle("F{$row}")->getFont()->setBold(true)->getColor()->setRGB('059669');
                } else {
                    $sheet->getStyle("E{$row}")->applyFromArray([
                        'font' => ['bold' => true, 'size' => 9, 'color' => ['rgb' => 'BE123C']],
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FFE4E6']],
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                    ]);
                    $sheet->getStyle("F{$row}")->getFont()->setBold(true)->getColor()->setRGB('E11D48');
                }

                $sheet->getStyle("F{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle("F{$row}")->getNumberFormat()->setFormatCode($currencyFormat);

                $row++;
            }

            $endRow = $row - 1;

            $sheet->setCellValue('A6', "=SUMIF(E{$startRow}:E{$endRow},\"Pemasukan\",F{$startRow}:F{$endRow})");
            $sheet->setCellValue('C6', "=SUMIF(E{$startRow}:E{$endRow},\"Pengeluaran\",F{$startRow}:F{$endRow})");
            $sheet->setCellValue('E6', '=A6-C6');

            $footerRow = $endRow + 1;
            $sheet->mergeCells("A{$footerRow}:D{$footerRow}");
            $sheet->setCellValue("A{$footerRow}", 'TOTAL SISA SALDO PERIODE INI');
            $sheet->setCellValue("E{$footerRow}", "=COUNTA(C{$startRow}:C{$endRow})&\" Transaksi\"");
            $sheet->setCellValue("F{$footerRow}", '=E6');

            $sheet->getRowDimension($footerRow)->setRowHeight(26);
            $sheet->getStyle("A{$footerRow}:F{$footerRow}")->applyFromArray([
                'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => '1E293B']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E2E8F0']],
                'borders' => [
                    'top' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['rgb' => '94A3B8']],
                    'bottom' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['rgb' => '94A3B8']],
                    'left' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']],
                    'right' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']],
                ],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $sheet->getStyle("A{$footerRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("E{$footerRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("F{$footerRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("F{$footerRow}")->getNumberFormat()->setFormatCode($currencyFormat);
        }

        $sheet->getColumnDimension('A')->setWidth(7);
        $sheet->getColumnDimension('B')->setWidth(18);
        $sheet->getColumnDimension('C')->setWidth(36);
        $sheet->getColumnDimension('D')->setWidth(22);
        $sheet->getColumnDimension('E')->setWidth(16);
        $sheet->getColumnDimension('F')->setWidth(22);

        $sheet->freezePane('A10');
        $sheet->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE);
        $sheet->getPageSetup()->setPaperSize(PageSetup::PAPERSIZE_A4);
        $sheet->getPageSetup()->setFitToWidth(1);
        $sheet->getPageSetup()->setFitToHeight(0);

        $fileName = "Laporan_DompetGua_{$fileSlug}_" . now()->format('Ymd') . '.xlsx';
        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    /**
     * Ekspor Laporan ke Format PDF (.pdf).
     */
    public function exportPdf(Request $request): Response
    {
        $data = $this->prepareExportData($request);
        $fileName = "Laporan_DompetGua_{$data['fileSlug']}_" . now()->format('Ymd') . '.pdf';

        $pdf = Pdf::loadView('exports\transactions-pdf', $data)
            ->setPaper('a4', 'portrait');

        return $pdf->download($fileName);
    }
}