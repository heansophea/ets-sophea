@extends('layouts.guest')

@section('title', 'ចូលគណនី')

@section('content')
<div class="card auth-card mx-auto">
    <div class="auth-header">
        <i class="bi bi-wallet2 fs-1 mb-2 d-block"></i>
        <h4 class="mb-0 fw-semibold">ចូលគណនី</h4>
        <p class="mb-0 opacity-75 small">ប្រព័ន្ធតាមដានចំណូល និងចំណាយ</p>
    </div>
    <div class="card-body p-4">
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">អ៊ីមែល</label>
                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}" required autofocus>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">ពាក្យសម្ងាត់</label>
                <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" name="remember" id="remember" class="form-check-input">
                <label for="remember" class="form-check-label">ចងចាំខ្ញុំ</label>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2">
                <i class="bi bi-box-arrow-in-right me-1"></i> ចូល
            </button>
        </form>
        <p class="text-center mt-3 mb-0 text-muted small">
            មិនទាន់មានគណនី? <a href="{{ route('register') }}" class="text-decoration-none">ចុះឈ្មោះ</a>
        </p>
    </div>
</div>
@endsection
