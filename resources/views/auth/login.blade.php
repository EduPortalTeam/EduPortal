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
            <input type="password" id="password" class="form-control"
                   placeholder="Enter your password" required autocomplete="current-password">
        </div>

        <div class="text-end mb-3">
            <a href="/forgot-password" class="auth-link">Forgot password?</a>
        </div>

        <button type="submit" id="login-button" class="btn btn-primary w-100 py-2 fw-semibold">
            Sign In
        </button>
    </form>

    <div class="text-center my-3 text-secondary">OR</div>

    <button type="button" id="google-login-button"
            class="btn btn-outline-dark w-100 py-2">
        Continue with Google
    </button>

    <p class="text-center mt-4 mb-0">
        Don't have an account?
        <a href="/register" class="auth-link">Create Account</a>
    </p>
@endsection

@push('scripts')
    @vite('resources/js/firebase/login.js')
@endpush
