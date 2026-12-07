@extends('layouts.app')
@section('title', 'Login Admin')

@section('content')
<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="contact-card shadow-sm">
                    <h2 class="fw-bold mb-1">Login Admin</h2>
                    <p class="text-muted mb-4">Masuk ke halaman administrator Anubiz Digital.</p>

                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form method="POST" action="{{ route('login.attempt') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror" required autofocus>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" id="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-check mb-3">
                            <input type="checkbox" id="remember" name="remember" value="1" class="form-check-input">
                            <label for="remember" class="form-check-label">Ingat saya</label>
                        </div>

                        <button type="submit" class="btn btn-brand w-100">Masuk</button>
                    </form>

                    <p class="text-muted small mt-3 mb-0">
                        Akun demo admin: <strong>admin@anubizdigital.id</strong> / <strong>admin123</strong>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
