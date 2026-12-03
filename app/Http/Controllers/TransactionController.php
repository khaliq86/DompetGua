<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // Ambil daftar bulan unik dari transaksi user + bulan saat ini
        $monthKeys = $user->transactions()
            ->selectRaw("DATE_FORMAT(date, '%Y-%m') as ym")
            ->distinct()
            ->pluck('ym')
            ->push(date('Y-m'))
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        $monthNames = [
            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember',
        ];

        $availableMonths = $monthKeys->mapWithKeys(function ($ym) use ($monthNames) {
            [$y, $m] = explode('-', $ym);
            return [$ym => ($monthNames[$m] ?? $m) . ' ' . $y];
        });

        // Query dasar berdasarkan filter bulan (untuk kartu ringkasan & grafik)
        $monthQuery = $user->transactions();
        if ($request->filled('month') && $request->month !== 'all') {
            [$year, $month] = explode('-', $request->month);
            $monthQuery->whereYear('date', $year)->whereMonth('date', $month);
        }

        $monthTransactions = (clone $monthQuery)->get();

        $totalIncome = $monthTransactions->where('type', 'income')->sum('amount');
        $totalExpense = $monthTransactions->where('type', 'expense')->sum('amount');
        $balance = $totalIncome - $totalExpense;
        $incomeCount = $monthTransactions->where('type', 'income')->count();
        $expenseCount = $monthTransactions->where('type', 'expense')->count();

        $expenseByCategory = $monthTransactions->where('type', 'expense')
            ->groupBy('category')
            ->map(fn($items) => (float) $items->sum('amount'));

        // Filter lanjutan untuk tabel riwayat transaksi
        $tableQuery = clone $monthQuery;

        if ($request->filled('type') && in_array($request->type, ['income', 'expense'])) {
            $tableQuery->where('type', $request->type);
        }

        if ($request->filled('category') && $request->category !== 'all') {
            $tableQuery->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $tableQuery->where('title', 'like', '\%' . $request->search . '%');
        }

        $transactions = $tableQuery->orderBy('date', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        // Data lengkap untuk fitur Kalender Interaktif di Dashboard
        $calendarTransactions = $user->transactions()
            ->orderBy('date', 'desc')
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn($trx) => [
                'id' => $trx->id,
                'title' => $trx->title,
                'amount' => (float) $trx->amount,
                'type' => $trx->type,
                'category' => $trx->category,
                'date' => $trx->date->format('Y-m-d'),
            ]);

        return view('dashboard', compact(
            'transactions',
            'totalIncome',
            'totalExpense',
            'balance',
            'incomeCount',
            'expenseCount',
            'expenseByCategory',
            'availableMonths',
            'calendarTransactions'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
            'type' => 'required|in:income,expense',
            'category' => 'required|string|max:100',
            'date' => 'required|date',
        ]);

        $request->user()->transactions()->create($validated);

        return redirect()->route('dashboard')
            ->with('success', 'Transaksi berhasil ditambahkan!');
    }

    public function update(Request $request, Transaction $transaction)
    {
        abort_if($transaction->user_id !== $request->user()->id, 403);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
            'type' => 'required|in:income,expense',
            'category' => 'required|string|max:100',
            'date' => 'required|date',
        ]);

        $transaction->update($validated);

        return redirect()->route('dashboard')
            ->with('success', 'Perubahan transaksi berhasil disimpan.');
    }

    public function destroy(Request $request, Transaction $transaction)
    {
        abort_if($transaction->user_id !== $request->user()->id, 403);

        $transaction->delete();

        return redirect()->route('dashboard')
            ->with('success', 'Transaksi telah dihapus.');
    }
}