<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $userId = auth()->id();
        $currentMonth = now()->format('Y-m');
        $year = $request->input('year', now()->year);

        $totalIncome = Transaction::forUser($userId)->ofType('income')->sum('amount');
        $totalExpense = Transaction::forUser($userId)->ofType('expense')->sum('amount');
        $balance = $totalIncome - $totalExpense;
        $totalTransactions = Transaction::forUser($userId)->count();

        $monthlyIncome = Transaction::forUser($userId)
            ->ofType('income')
            ->whereYear('transaction_date', $year)
            ->whereMonth('transaction_date', now()->month)
            ->sum('amount');

        $monthlyExpense = Transaction::forUser($userId)
            ->ofType('expense')
            ->whereYear('transaction_date', $year)
            ->whereMonth('transaction_date', now()->month)
            ->sum('amount');

        $monthlyBalance = $monthlyIncome - $monthlyExpense;

        $expenseByCategory = Transaction::forUser($userId)
            ->ofType('expense')
            ->select('category_id', DB::raw('SUM(amount) as total'))
            ->with('category:id,name')
            ->groupBy('category_id')
            ->orderByDesc('total')
            ->limit(6)
            ->get();

        $monthlyChart = Transaction::forUser($userId)
            ->select(
                DB::raw("DATE_FORMAT(transaction_date, '%Y-%m') as month"),
                DB::raw("SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END) as income"),
                DB::raw("SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END) as expense")
            )
            ->whereYear('transaction_date', $year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $recentTransactions = Transaction::forUser($userId)
            ->with('category:id,name')
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        return view('dashboard.index', compact(
            'totalIncome',
            'totalExpense',
            'balance',
            'totalTransactions',
            'monthlyIncome',
            'monthlyExpense',
            'monthlyBalance',
            'expenseByCategory',
            'monthlyChart',
            'recentTransactions',
            'year'
        ));
    }
}
