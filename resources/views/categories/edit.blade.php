@extends('layouts.app')

@section('title', 'កែប្រែប្រភេទ')
@section('page-title', 'កែប្រែប្រភេទ')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('categories.update', $category) }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="name" class="form-label">ឈ្មោះប្រភេទ <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $category->name) }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-4">
                        <label for="type" class="form-label">ប្រភេទ <span class="text-danger">*</span></label>
                        <select name="type" id="type" class="form-select @error('type') is-invalid @enderror" required>
                            <option value="income" @selected(old('type', $category->type) === 'income')>ចំណូល (Income)</option>
                            <option value="expense" @selected(old('type', $category->type) === 'expense')>ចំណាយ (Expense)</option>
                        </select>
                        @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> រក្សាទុក</button>
                        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">បោះបង់</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
