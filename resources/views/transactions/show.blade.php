@extends('layouts.app')

@section('title', 'ព័ត៌មានលម្អិត')
@section('page-title', 'ព័ត៌មានលម្អិតប្រតិបត្តិការ')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div>
                        <h4 class="mb-1">{{ $transaction->title }}</h4>
                        <span class="badge {{ $transaction->type === 'income' ? 'badge-income' : 'badge-expense' }} fs-6">
                            {{ $transaction->type === 'income' ? 'ចំណូល' : 'ចំណាយ' }}
                        </span>
                    </div>
                    <div class="fs-3 fw-bold {{ $transaction->type === 'income' ? 'text-income' : 'text-expense' }}">
                        {{ $transaction->type === 'income' ? '+' : '-' }}${{ number_format($transaction->amount, 2) }}
                    </div>
                </div>
                <table class="table table-borderless">
                    <tr>
                        <th class="text-muted" style="width:40%">Category</th>
                        <td>{{ $transaction->category->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">កាលបរិច្ឆេទ</th>
                        <td>{{ $transaction->transaction_date->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">ពិពណ៌នា</th>
                        <td>{{ $transaction->description ?: '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">បង្កើតនៅ</th>
                        <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
                <div class="d-flex gap-2 mt-3">
                    <a href="{{ route('transactions.edit', $transaction) }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-pencil me-1"></i> កែប្រែ
                    </a>
                    <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary btn-sm">ត្រឡប់ក្រោយ</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
