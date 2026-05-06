@extends('layouts.app')
@section('title', 'Register')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">

                <!-- Header -->
                <div class="text-center p-4 bg-dark text-white">
                    <h3 class="fw-bold mb-1">Create Account</h3>
                    <small class="text-white-50">Join AngeStore today</small>
                </div>

                <!-- Body -->
                <div class="card-body p-4">

                    <form action="{{ route('register') }}" method="POST">
                        @csrf

                        <!-- Username -->
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Username</label>
                            <input type="text" name="username"
                                class="form-control form-control-lg rounded-3 @error('username') is-invalid @enderror"
                                value="{{ old('username') }}"
                                placeholder="Enter username">
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Email</label>
                            <input type="email" name="email"
                                class="form-control form-control-lg rounded-3 @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                placeholder="Enter email">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Password</label>
                            <input type="password" name="password"
                                class="form-control form-control-lg rounded-3 @error('password') is-invalid @enderror"
                                placeholder="••••••••">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Confirm Password</label>
                            <input type="password" name="password_confirmation"
                                class="form-control form-control-lg rounded-3"
                                placeholder="Re-enter password">
                        </div>

                        <!-- Role -->
                        <div class="mb-4">
                            <label class="form-label small fw-semibold">Select Role</label>

                            <div class="d-flex gap-2">
                                <input type="radio" class="btn-check" name="role" id="role_admin" value="admin"
                                    {{ old('role') === 'admin' ? 'checked' : '' }}>
                                <label class="btn btn-outline-dark w-50 rounded-3" for="role_admin">
                                    Admin
                                </label>

                                <input type="radio" class="btn-check" name="role" id="role_user" value="user"
                                    {{ old('role', 'user') === 'user' ? 'checked' : '' }}>
                                <label class="btn btn-dark w-50 rounded-3" for="role_user">
                                    User
                                </label>
                            </div>

                            @error('role')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Button -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-dark btn-lg rounded-3">
                                Create Account
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Footer -->
                <div class="text-center p-3 bg-light">
                    <small>
                        Already have an account?
                        <a href="{{ route('login') }}" class="fw-semibold text-dark text-decoration-none">
                            Login
                        </a>
                    </small>
                </div>

            </div>

        </div>
    </div>
</div>
@endsection