@extends('layouts.app')

@section('title', 'ប្រតិបត្តិការ')
@section('page-title', 'គ្រប់គ្រងប្រតិបត្តិការ')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <form method="GET" class="d-flex flex-wrap gap-2">
        <input type="text" name="search" class="form-control form-control-sm" style="width:160px"
               placeholder="ស្វែងរក..." value="{{ request('search') }}">
        <select name="type" class="form-select form-select-sm" style="width:120px">
            <option value="">ប្រភេទទាំងអស់</option>
            <option value="income" @selected(request('type') === 'income')>ចំណូល</option>
            <option value="expense" @selected(request('type') === 'expense')>ចំណាយ</option>
        </select>
        <select name="category_id" class="form-select form-select-sm" style="width:150px">
            <option value="">ប្រភេទទាំងអស់</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
        <input type="date" name="from" class="form-control form-control-sm" style="width:140px" value="{{ request('from') }}">
        <input type="date" name="to" class="form-control form-control-sm" style="width:140px" value="{{ request('to') }}">
        <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
        @if(request()->hasAny(['search','type','category_id','from','to']))
            <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-outline-danger"><i class="bi bi-x"></i></a>
        @endif
    </form>
    <a href="{{ route('transactions.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> បង្កើតប្រតិបត្តិការ
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-3">ចំណងជើង</th>
                    <th>ប្រភេទ</th>
                    <th>Category</th>
                    <th>កាលបរិច្ឆេទ</th>
                    <th class="text-end">ចំនួន</th>
                    <th class="text-end pe-3">សកម្មភាព</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $tx)
                    <tr>
                        <td class="ps-3">
                            <a href="{{ route('transactions.show', $tx) }}" class="text-decoration-none text-dark fw-medium">
                                {{ $tx->title }}
                            </a>
                        </td>
                        <td>
                            <span class="badge {{ $tx->type === 'income' ? 'badge-income' : 'badge-expense' }}">
                                {{ $tx->type === 'income' ? 'ចំណូល' : 'ចំណាយ' }}
                            </span>
                        </td>
                        <td>{{ $tx->category->name ?? '-' }}</td>
                        <td>{{ $tx->transaction_date->format('d/m/Y') }}</td>
                        <td class="text-end fw-semibold {{ $tx->type === 'income' ? 'text-income' : 'text-expense' }}">
                            {{ $tx->type === 'income' ? '+' : '-' }}${{ number_format($tx->amount, 2) }}
                        </td>
                        <td class="text-end pe-3">
                            <a href="{{ route('transactions.edit', $tx) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('transactions.destroy', $tx) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('តើអ្នកពិតជាចង់លុបមែនទេ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">មិនទាន់មានប្រតិបត្តិការ</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($transactions->hasPages())
        <div class="card-footer bg-white">{{ $transactions->links() }}</div>
    @endif
</div>
@endsection
