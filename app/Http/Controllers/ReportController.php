<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $userId = auth()->id();
        $month = $request->input('month', now()->format('Y-m'));
        [$year, $monthNum] = explode('-', $month);

        $incomeTotal = Transaction::forUser($userId)
            ->ofType('income')
            ->whereYear('transaction_date', $year)
            ->whereMonth('transaction_date', $monthNum)
            ->sum('amount');

        $expenseTotal = Transaction::forUser($userId)
            ->ofType('expense')
            ->whereYear('transaction_date', $year)
            ->whereMonth('transaction_date', $monthNum)
            ->sum('amount');

        $balance = $incomeTotal - $expenseTotal;

        $expenseByCategory = Transaction::forUser($userId)
            ->ofType('expense')
            ->whereYear('transaction_date', $year)
            ->whereMonth('transaction_date', $monthNum)
            ->select('category_id', DB::raw('SUM(amount) as total'), DB::raw('COUNT(*) as count'))
            ->with('category:id,name')
            ->groupBy('category_id')
            ->orderByDesc('total')
            ->get();

        $transactions = Transaction::forUser($userId)
            ->with('category:id,name')
            ->whereYear('transaction_date', $year)
            ->whereMonth('transaction_date', $monthNum)
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->get();

        $incomeCount = $transactions->where('type', 'income')->count();
        $expenseCount = $transactions->where('type', 'expense')->count();

        return view('reports.index', compact(
            'month',
            'incomeTotal',
            'expenseTotal',
            'balance',
            'expenseByCategory',
            'transactions',
            'incomeCount',
            'expenseCount'
        ));
    }
}
