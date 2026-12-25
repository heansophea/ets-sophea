<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $query = Transaction::forUser(auth()->id())
            ->with('category:id,name,type');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('type')) {
            $query->ofType($request->type);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('from') || $request->filled('to')) {
            $query->inDateRange($request->from, $request->to);
        }

        $transactions = $query->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $categories = Category::forUser(auth()->id())->orderBy('name')->get();

        return view('transactions.index', compact('transactions', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::forUser(auth()->id())->orderBy('type')->orderBy('name')->get();

        return view('transactions.create', compact('categories'));
    }

    public function store(StoreTransactionRequest $request): RedirectResponse
    {
        Transaction::create([
            'user_id' => auth()->id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'amount' => $request->amount,
            'type' => $request->type,
            'description' => $request->description,
            'transaction_date' => $request->transaction_date,
        ]);

        return redirect()->route('transactions.index')
            ->with('success', 'ប្រតិបត្តិការត្រូវបានបង្កើតដោយជោគជ័យ។');
    }

    public function show(Transaction $transaction): View
    {
        $this->authorizeOwner($transaction);
        $transaction->load('category');

        return view('transactions.show', compact('transaction'));
    }

    public function edit(Transaction $transaction): View
    {
        $this->authorizeOwner($transaction);
        $categories = Category::forUser(auth()->id())->orderBy('type')->orderBy('name')->get();

        return view('transactions.edit', compact('transaction', 'categories'));
    }

    public function update(UpdateTransactionRequest $request, Transaction $transaction): RedirectResponse
    {
        $this->authorizeOwner($transaction);

        $transaction->update([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'amount' => $request->amount,
            'type' => $request->type,
            'description' => $request->description,
            'transaction_date' => $request->transaction_date,
        ]);

        return redirect()->route('transactions.index')
            ->with('success', 'ប្រតិបត្តិការត្រូវបានកែប្រែដោយជោគជ័យ។');
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        $this->authorizeOwner($transaction);
        $transaction->delete();

        return redirect()->route('transactions.index')
            ->with('success', 'ប្រតិបត្តិការត្រូវបានលុបដោយជោគជ័យ។');
    }

    private function authorizeOwner(Transaction $transaction): void
    {
        if ($transaction->user_id !== auth()->id()) {
            abort(403, 'អ្នកមិនមានសិទ្ធិចូលប្រើទិន្នន័យនេះទេ។');
        }
    }
}
