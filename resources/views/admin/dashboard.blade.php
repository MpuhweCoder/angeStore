@extends('layouts.app')
@section('title', 'Admin Dashboard')

@section('styles')
<style>
    body {
        background: #f5f6fa;
    }

    /* HEADER */
    .dash-header {
        background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
        url('https://images.unsplash.com/photo-1553877522-43269d4ea984?q=80&w=1400');
        background-size: cover;
        background-position: center;
        border-radius: 16px 16px 0 0;
    }

    /* CARD */
    .glass-card {
        border-radius: 16px;
        backdrop-filter: blur(10px);
        background: rgba(255,255,255,0.95);
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    }

    /* STATS */
    .stat-card {
        border: none;
        border-radius: 14px;
        transition: 0.3s;
        cursor: pointer;
    }
    .stat-card:hover {
        transform: translateY(-6px) scale(1.02);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }

    .stat-icon {
        font-size: 2rem;
        margin-bottom: 8px;
    }

    /* PROFILE */
    .avatar {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid rgba(255,255,255,0.4);
    }

    /* ACTIVITY */
    .activity-img {
        width: 100%;
        height: 120px;
        object-fit: cover;
        border-radius: 10px;
    }
</style>
@endsection

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <!-- HERO CARD -->
            <div class="card glass-card mb-4 overflow-hidden">

                <div class="dash-header text-white p-4">
                    <div class="d-flex align-items-center">

                        <!-- Profile Image -->
                        <img src="https://i.pravatar.cc/150?img=12" class="avatar me-4">

                        <div>
                            <h2 class="fw-bold mb-1">Welcome Admin, {{ $user->username }} 👑</h2>
                            <p class="mb-0 opacity-75">
                                Full system control & analytics access
                            </p>
                        </div>

                        <span class="badge bg-danger ms-auto fs-6 px-3 py-2">ADMIN</span>
                    </div>
                </div>

                <!-- STATS -->
                <div class="card-body p-4">
                    <div class="row g-3">

                        <div class="col-md-4">
                            <div class="card stat-card bg-danger text-white text-center p-4">
                                <div class="stat-icon"><i class="bi bi-people"></i></div>
                                <h5>Users</h5>
                                <small>Manage accounts</small>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card stat-card bg-dark text-white text-center p-4">
                                <div class="stat-icon"><i class="bi bi-gear"></i></div>
                                <h5>Settings</h5>
                                <small>System control</small>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card stat-card bg-primary text-white text-center p-4">
                                <div class="stat-icon"><i class="bi bi-bar-chart"></i></div>
                                <h5>Reports</h5>
                                <small>Analytics</small>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- ACTIVITY SECTION -->
            <div class="row g-3 mb-4">

                <div class="col-md-4">
                    <div class="card p-2">
                        <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?q=80&w=800" class="activity-img">
                        <div class="p-2">
                            <small class="text-muted">Latest Orders</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card p-2">
                        <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?q=80&w=800" class="activity-img">
                        <div class="p-2">
                            <small class="text-muted">User Growth</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card p-2">
                        <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?q=80&w=800" class="activity-img">
                        <div class="p-2">
                            <small class="text-muted">Revenue Insights</small>
                        </div>
                    </div>
                </div>

            </div>

            <!-- ACCOUNT INFO -->
            <div class="card glass-card border-0">
                <div class="card-header bg-white fw-semibold">
                    Account Information
                </div>

                <div class="card-body">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <td class="text-muted fw-semibold">Username</td>
                            <td>{{ $user->username }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-semibold">Email</td>
                            <td>{{ $user->email }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-semibold">Role</td>
                            <td><span class="badge bg-danger">ADMIN</span></td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-semibold">Member Since</td>
                            <td>{{ $user->created_at->format('F j, Y') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- LOGOUT -->
            <div class="text-center mt-4">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-danger px-4 py-2 rounded-3">
                        Logout
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection