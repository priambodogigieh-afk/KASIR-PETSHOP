@extends('layouts.app')

@section('title', 'Login Admin - Petshop Cashier')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center p-3" style="background: linear-gradient(135deg, #e7f7f3 0%, #f7f9fb 45%, #fff6d8 100%);">
    <div class="panel p-4 p-md-5" style="max-width: 430px; width: 100%;">
        <div class="text-center mb-4">
            <div class="brand-mark mx-auto mb-3">PC</div>
            <h1 class="h3 fw-bold mb-1">Petshop Cashier</h1>
            <p class="text-secondary mb-0">Login admin untuk mengelola kasir petshop.</p>
        </div>
        <form method="POST" action="{{ route('login.store') }}" class="vstack gap-3">
            @csrf
            <div>
                <label class="form-label fw-semibold" for="email">Email</label>
                <input class="form-control form-control-lg @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email', 'admin@petshop.com') }}" autofocus required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="form-label fw-semibold" for="password">Password</label>
                <input class="form-control form-control-lg @error('password') is-invalid @enderror" id="password" name="password" type="password" required>
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-check">
                <input class="form-check-input" id="remember" name="remember" type="checkbox" value="1">
                <label class="form-check-label" for="remember">Ingat saya</label>
            </div>
            <button class="btn btn-primary btn-lg fw-bold" type="submit">Login Admin</button>
            <div class="small text-secondary bg-light rounded-3 p-3">
                Akun default: <strong>admin@petshop.com</strong><br>
                Password: <strong>password</strong>
            </div>
        </form>
    </div>
</div>
@endsection
