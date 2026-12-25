@extends('layouts.app')

@section('title', 'ប្រភេទ')
@section('page-title', 'គ្រប់គ្រងប្រភេទ')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <form method="GET" class="d-flex flex-wrap gap-2">
        <input type="text" name="search" class="form-control form-control-sm" style="width:180px"
               placeholder="ស្វែងរក..." value="{{ request('search') }}">
        <select name="type" class="form-select form-select-sm" style="width:140px">
            <option value="">ប្រភេទទាំងអស់</option>
            <option value="income" @selected(request('type') === 'income')>ចំណូល</option>
            <option value="expense" @selected(request('type') === 'expense')>ចំណាយ</option>
        </select>
        <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
        @if(request()->hasAny(['search','type']))
            <a href="{{ route('categories.index') }}" class="btn btn-sm btn-outline-danger"><i class="bi bi-x"></i></a>
        @endif
    </form>
    <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> បង្កើតប្រភេទ
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-3">#</th>
                    <th>ឈ្មោះ</th>
                    <th>ប្រភេទ</th>
                    <th>ចំនួនប្រតិបត្តិការ</th>
                    <th class="text-end pe-3">សកម្មភាព</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td class="ps-3">{{ $categories->firstItem() + $loop->index }}</td>
                        <td class="fw-medium">{{ $category->name }}</td>
                        <td>
                            <span class="badge {{ $category->type === 'income' ? 'badge-income' : 'badge-expense' }}">
                                {{ $category->type === 'income' ? 'ចំណូល' : 'ចំណាយ' }}
                            </span>
                        </td>
                        <td>{{ $category->transactions_count }}</td>
                        <td class="text-end pe-3">
                            <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('តើអ្នកពិតជាចង់លុបប្រភេទនេះមែនទេ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" {{ $category->transactions_count > 0 ? 'disabled title=មានប្រតិបត្តិការ' : '' }}>
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">មិនទាន់មានប្រភេទ</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($categories->hasPages())
        <div class="card-footer bg-white">{{ $categories->links() }}</div>
    @endif
</div>
@endsection
