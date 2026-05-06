@extends('layouts.app')
@section('title', 'Login')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">

                <!-- Header -->
                <div class="text-center p-4 bg-dark text-white">
                    <h3 class="fw-bold mb-1">Welcome Back</h3>
                    <small class="text-white-50">Sign in to AngeStore</small>
                </div>

                <!-- Body -->
                <div class="card-body p-4">

                    <form action="{{ route('login') }}" method="POST">
                        @csrf

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Email</label>
                            <input
                                type="email"
                                name="email"
                                class="form-control form-control-lg rounded-3 @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                placeholder="Enter your email"
                                autofocus
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Password</label>
                            <input
                                type="password"
                                name="password"
                                class="form-control form-control-lg rounded-3 @error('password') is-invalid @enderror"
                                placeholder="••••••••"
                            >
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Remember + Forgot -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                <label class="form-check-label small text-muted" for="remember">
                                    Remember me
                                </label>
                            </div>

                            <a href="#" class="small text-decoration-none text-dark">
                                Forgot?
                            </a>
                        </div>

                        <!-- Button -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-dark btn-lg rounded-3">
                                Login
                            </button>
                        </div>

                    </form>
                </div>

                <!-- Footer -->
                <div class="text-center p-3 bg-light">
                    <small>
                        Don't have an account?
                        <a href="{{ route('register') }}" class="fw-semibold text-dark text-decoration-none">
                            Register
                        </a>
                    </small>
                </div>

            </div>

        </div>
    </div>
</div>
@endsection