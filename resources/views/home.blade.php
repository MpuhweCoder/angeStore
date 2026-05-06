@extends('layouts.app')
@section('title', 'Home')

@section('styles')
<style>
    body {
        background: #f5f6fa;
    }

    /* HERO */
    .hero {
        background: linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)),
        url('https://images.unsplash.com/photo-1523381210434-271e8be1f52b?q=80&w=1400');
        background-size: cover;
        background-position: center;
        color: white;
        border-radius: 16px;
        padding: 80px 30px;
    }

    /* FEATURE CARDS */
    .feature-card {
        border: none;
        border-radius: 14px;
        transition: 0.3s;
    }
    .feature-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }

    .icon-box {
        font-size: 2rem;
        margin-bottom: 10px;
    }
</style>
@endsection

@section('content')
<div class="container py-5">

    <!-- HERO SECTION -->
    <div class="hero text-center mb-5">
        <h1 class="fw-bold display-5 mb-3">Welcome to <span style="color:#ff4d6d;">AngeStore</span></h1>
        <p class="lead mb-4">
            Modern authentication system with role-based dashboards.
            Secure. Fast. Professional.
        </p>

        @guest
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('register') }}" class="btn btn-danger btn-lg px-4">
                    Get Started
                </a>
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-4">
                    Login
                </a>
            </div>
        @endguest

        @auth
            <a href="{{ Auth::user()->isAdmin() ? route('admin.dashboard') : route('user.dashboard') }}"
               class="btn btn-success btn-lg px-4">
                Go to Dashboard
            </a>
        @endauth
    </div>

    <!-- FEATURES -->
    <div class="row g-4 text-center mb-5">

        <div class="col-md-4">
            <div class="card feature-card p-4">
                <div class="icon-box text-danger">🔐</div>
                <h5 class="fw-bold">Secure Auth</h5>
                <p class="text-muted small">Login & register with full validation and protection</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card feature-card p-4">
                <div class="icon-box text-primary">👑</div>
                <h5 class="fw-bold">Admin Role</h5>
                <p class="text-muted small">Admins get full access dashboard and control</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card feature-card p-4">
                <div class="icon-box text-success">👤</div>
                <h5 class="fw-bold">User Dashboard</h5>
                <p class="text-muted small">Users get personalized experience</p>
            </div>
        </div>

    </div>

    <!-- IMAGE SECTION -->
    <div class="row align-items-center">
        <div class="col-md-6">
            <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?q=80&w=1000"
                 class="img-fluid rounded-4 shadow">
        </div>
        <div class="col-md-6">
            <h3 class="fw-bold mb-3">Why AngeStore?</h3>
            <p class="text-muted">
                This system demonstrates a real-world authentication flow with role-based access.
                Perfect for learning Laravel and building scalable applications.
            </p>

            <ul class="text-muted">
                <li>✔ Role-based redirection</li>
                <li>✔ Clean UI with Bootstrap</li>
                <li>✔ Secure password handling</li>
                <li>✔ Easy to extend</li>
            </ul>
        </div>
    </div>

</div>
@endsection