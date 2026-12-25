@extends('layouts.guest')

@section('title', 'ចុះឈ្មោះ')

@section('content')
<div class="card auth-card mx-auto">
    <div class="auth-header">
        <i class="bi bi-person-plus fs-1 mb-2 d-block"></i>
        <h4 class="mb-0 fw-semibold">ចុះឈ្មោះគណនី</h4>
        <p class="mb-0 opacity-75 small">បង្កើតគណនីថ្មីដើម្បីចាប់ផ្តើម</p>
    </div>
    <div class="card-body p-4">
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">ឈ្មោះ</label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}" required autofocus>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">អ៊ីមែល</label>
                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}" required>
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
            <div class="mb-3">
                <label for="password_confirmation" class="form-label">បញ្ជាក់ពាក្យសម្ងាត់</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2">
                <i class="bi bi-person-check me-1"></i> ចុះឈ្មោះ
            </button>
        </form>
        <p class="text-center mt-3 mb-0 text-muted small">
            មានគណនីរួចហើយ? <a href="{{ route('login') }}" class="text-decoration-none">ចូល</a>
        </p>
    </div>
</div>
@endsection
