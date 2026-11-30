@extends('layouts.app')

@section('title', 'Login — Blesmart')

@section('content')
    <div class="auth-container"
        style="max-width:420px;margin:50px auto;padding:30px;background:#fff;border-radius:12px;box-shadow:0 8px 25px rgba(0,0,0,.15);border:1px solid #e0e0e0;">
        <div class="text-center mb-4">
            <h2 style="color:#333;font-size:28px;font-weight:600;">Welcome Back</h2>
            <p class="text-muted" style="font-size:14px;">Sign in to your account to continue</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <div class="mb-3">
                <label for="username" class="form-label fw-500">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" id="username" name="username"
                        class="form-control @error('username') is-invalid @enderror" value="{{ old('username') }}" required
                        placeholder="Enter your username">
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-500">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" id="password" name="password" class="form-control" required
                        placeholder="Enter your password">
                    <button type="button" class="btn btn-outline-secondary toggle-password" data-target="password"
                        aria-label="Show password">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 mt-2 fw-semibold">
                <i class="fas fa-sign-in-alt me-1"></i> Sign In
            </button>
        </form>

        <div class="text-center mt-4 pt-3 border-top">
            Don't have an account? <a href="{{ route('register') }}">Sign up here</a>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.toggle-password').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var input = document.getElementById(this.dataset.target);
                var icon = this.querySelector('i');
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.replace('fa-eye', 'fa-eye-slash');
                    this.setAttribute('aria-label', 'Hide password');
                } else {
                    input.type = 'password';
                    icon.classList.replace('fa-eye-slash', 'fa-eye');
                    this.setAttribute('aria-label', 'Show password');
                }
            });
        });
    </script>
@endpush