@extends('layouts.app')

@section('title', 'កែប្រែប្រតិបត្តិការ')
@section('page-title', 'កែប្រែប្រតិបត្តិការ')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('transactions.update', $transaction) }}">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label for="title" class="form-label">ចំណងជើង <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror"
                                   value="{{ old('title', $transaction->title) }}" required>
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="amount" class="form-label">ចំនួនទឹកប្រាក់ ($) <span class="text-danger">*</span></label>
                            <input type="number" name="amount" id="amount" step="0.01" min="0.01"
                                   class="form-control @error('amount') is-invalid @enderror"
                                   value="{{ old('amount', $transaction->amount) }}" required>
                            @error('amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="type" class="form-label">ប្រភេទ <span class="text-danger">*</span></label>
                            <select name="type" id="type" class="form-select @error('type') is-invalid @enderror" required>
                                <option value="income" @selected(old('type', $transaction->type) === 'income')>ចំណូល</option>
                                <option value="expense" @selected(old('type', $transaction->type) === 'expense')>ចំណាយ</option>
                            </select>
                            @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="category_id" class="form-label">Category <span class="text-danger">*</span></label>
                            <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" data-type="{{ $cat->type }}"
                                        @selected(old('category_id', $transaction->category_id) == $cat->id)>
                                        {{ $cat->name }} ({{ $cat->type === 'income' ? 'ចំណូល' : 'ចំណាយ' }})
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="transaction_date" class="form-label">កាលបរិច្ឆេទ <span class="text-danger">*</span></label>
                            <input type="date" name="transaction_date" id="transaction_date"
                                   class="form-control @error('transaction_date') is-invalid @enderror"
                                   value="{{ old('transaction_date', $transaction->transaction_date->format('Y-m-d')) }}" required>
                            @error('transaction_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label for="description" class="form-label">ពិពណ៌នា</label>
                            <textarea name="description" id="description" rows="2"
                                      class="form-control @error('description') is-invalid @enderror">{{ old('description', $transaction->description) }}</textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> រក្សាទុក</button>
                        <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary">បោះបង់</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('type').addEventListener('change', function () {
    const type = this.value;
    const options = document.querySelectorAll('#category_id option');
    options.forEach(opt => {
        if (!opt.value) return;
        opt.style.display = (!type || opt.dataset.type === type) ? '' : 'none';
    });
    document.getElementById('category_id').value = '';
});
document.getElementById('type').dispatchEvent(new Event('change'));
</script>
@endpush
