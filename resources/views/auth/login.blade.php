@extends('layouts.auth')

@section('title', 'Login')

@section('content')
    <div class="text-center mb-4">
        <h3 class="fw-bold">Welcome Back!</h3>
        <p class="text-secondary">Sign in to continue to EduPortal.</p>
    </div>

    <div id="auth-error" class="alert alert-danger d-none" role="alert"></div>
    <div id="auth-success" class="alert alert-success d-none" role="alert"></div>

    <form id="login-form">
        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email Address</label>
            <input type="email" id="email" class="form-control"
                   placeholder="Enter your email" required autocomplete="email">
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-semibold">Password</label>
            <div class="input-group">
                <input type="password" id="password" class="form-control"
                       placeholder="Enter your password" required autocomplete="current-password">
                <button type="button" id="password-toggle" class="btn btn-outline-secondary"
                        aria-label="Show password" aria-pressed="false">Show</button>
            </div>
        </div>

        <div class="text-end mb-3">
            <button type="button" id="password-reset-button" class="btn btn-link auth-link p-0"
                    data-default-label="Send password reset email">Forgot password?</button>
        </div>

        <button type="submit" id="login-button" data-default-label="Sign In" class="btn btn-primary w-100 py-2 fw-semibold">
            Sign In
        </button>
    </form>

    <div class="text-center my-3 text-secondary">OR</div>

    <button type="button" id="google-login-button" data-default-label="Continue with Google"
            class="btn btn-outline-dark w-100 py-2">
        Continue with Google
    </button>

    <div id="verification-actions" class="d-none mt-3" aria-live="polite">
        <p class="small text-secondary mb-2">Verify your email before signing in. Use the same email and password above.</p>
        <div class="d-grid gap-2">
            <button type="button" id="verification-resend-button" data-default-label="Resend verification email"
                    class="btn btn-outline-primary">Resend verification email</button>
            <button type="button" id="verification-check-button" data-default-label="I verified my email"
                    class="btn btn-outline-secondary">I verified my email</button>
        </div>
    </div>

    <p class="text-center mt-4 mb-0">
        Don't have an account?
        <a href="/register" class="auth-link">Create Account</a>
    </p>
@endsection

@push('scripts')
    @vite('resources/js/firebase/login.js')
@endpush
