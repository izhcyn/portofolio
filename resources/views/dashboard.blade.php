
@extends('layouts.app')

@section('content')


    <div class="container dashboard-admin">
        <div class="dashboard-card">
            <div class="dashboard-header">
                <div class="dashboard-controls">
                    <span class="dot yellow"></span>
                    <span class="dot green"></span>
                    <span class="dot red"></span>
                </div>
                <h1>Dashboard Admin</h1>
            </div>
            <div class="dashboard-content">
                <h2>Halo, <span class="username">{{ Auth::user()->name }}</span>!</h2>
                <p class="desc">Selamat datang di halaman admin portfolio. Silakan kelola data di bawah ini.</p>
                <div class="dashboard-actions">
                    <a href="{{ route('admin.projects.index') }}" class="btn btn-main">Kelola Projects</a>
                    <a href="{{ route('admin.certificates.index') }}" class="btn btn-main">Kelola Certificates</a>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="logout-form">
                    @csrf
                    <button type="submit" class="btn btn-logout">Logout</button>
                </form>
            </div>
        </div>
    </div>

    <style>
    .dashboard-admin {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 80vh;
    }
    .dashboard-card {
        background: #fffbe6;
        border-radius: 16px;
        box-shadow: 4px 4px 0px 0px #ff6b6b;
        max-width: 420px;
        width: 100%;
        padding: 32px 28px 24px 28px;
        border: 2px solid #ffd36b;
    }
    .dashboard-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 18px;
    }
    .dashboard-controls {
        display: flex;
        gap: 6px;
    }
    .dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        display: inline-block;
        border: 1.5px solid #222;
    }
    .dot.yellow { background: #ffd36b; }
    .dot.green { background: #6bffb2; }
    .dot.red { background: #ff6b6b; }
    .dashboard-header h1 {
        font-size: 1.2rem;
        font-weight: bold;
        color: #ff6b6b;
        margin-left: 12px;
    }
    .dashboard-content h2 {
        font-size: 1.1rem;
        color: #222;
        margin-bottom: 6px;
    }
    .username {
        color: #ff6b6b;
        font-weight: bold;
    }
    .desc {
        color: #555;
        font-size: 0.95rem;
        margin-bottom: 18px;
    }
    .dashboard-actions {
        display: flex;
        gap: 12px;
        margin-bottom: 18px;
    }
    .btn {
        padding: 8px 18px;
        border-radius: 8px;
        border: none;
        font-size: 1rem;
        font-family: inherit;
        cursor: pointer;
        box-shadow: 2px 2px 0px 0px #ffd36b;
        transition: background 0.2s, color 0.2s;
        text-decoration: none;
        color: #fff;
        font-weight: 500;
    }
    .btn-main {
        background: #ff6b6b;
    }
    .btn-main:hover {
        background: #ffd36b;
        color: #ff6b6b;
    }
    .btn-logout {
        background: #ffd36b;
        color: #ff6b6b;
        font-weight: bold;
    }
    .btn-logout:hover {
        background: #ff6b6b;
        color: #fffbe6;
    }
    .logout-form {
        text-align: right;
    }
    </style>
@endsection
