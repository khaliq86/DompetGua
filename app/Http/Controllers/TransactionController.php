<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->user()->transactions();

        // Filter berdasarkan bulan (format YYYY-MM)
        if ($request->filled('month')) {
            [$year, $month] = explode('-', $request->month);
            $query->whereYear('date', $year)->whereMonth('date', $month);
        }

        // Filter berdasarkan tipe (income / expense)
        if ($request->filled('type') && in_array($request->type, ['income', 'expense'])) {
            $query->where('type', $request->type);
        }

        // Pencarian berdasarkan judul
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $transactions = $query->orderBy('date', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        // Hitung ringkasan keuangan dari data yang tampil
        $totalIncome = $transactions->where('type', 'income')->sum('amount');
        $totalExpense = $transactions->where('type', 'expense')->sum('amount');
        $balance = $totalIncome - $totalExpense;

        // Data pengelompokan kategori pengeluaran untuk grafik Doughnut
        $expenseByCategory = $transactions->where('type', 'expense')
            ->groupBy('category')
            ->map(fn($items) => $items->sum('amount'));

        return view('dashboard', compact(
            'transactions',
            'totalIncome',
            'totalExpense',
            'balance',
            'expenseByCategory'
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
            ->with('success', 'Transaksi berhasil ditambahkan.');
    }

    public function update(Request $request, Transaction $transaction)
    {
        // Pastikan user hanya bisa mengedit transaksinya sendiri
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
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Request $request, Transaction $transaction)
    {
        // Pastikan user hanya bisa menghapus transaksinya sendiri
        abort_if($transaction->user_id !== $request->user()->id, 403);

        $transaction->delete();

        return redirect()->route('dashboard')
            ->with('success', 'Transaksi berhasil dihapus.');
    }
}
