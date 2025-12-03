<section style="background-color: #F0F5FD">
@extends('templates.app')

@section('content')
<div class="container-fluid d-flex justify-content-center align-items-center" style="min-height: 15vh;">

    @csrf
    @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif
    @if (Session::get('error'))
        <div class="alert alert-danger">{{ Session::get('error') }}</div>
    @endif

    <div class="w-100" style="max-width: 450px;">
        <div class="text-center mb-4">
            <img src="{{ asset('image/logo.png') }}" style="height: 130px; width: auto;">
            <p class="text-center" style="color:#444;">Welcome Back!</p>
        </div>

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input type="email" name="email" id="email"
                       class="form-control rounded-pill px-3 py-2"
                       placeholder="Input Email">
            </div>

            @error('password')
                <small class="text-danger">{{ $message }}</small>
            @enderror
            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <input type="password" name="password" id="password"
                       class="form-control rounded-pill px-3 py-2"
                       placeholder="Input Password">
            </div>

            <div class="mb-4 text-end">
                <a href="#!">Forgot password?</a>
            </div>

            <button type="submit"
                    class="btn btn-primary w-100 rounded-pill px-3 py-2">
                Login
            </button>

            <p class="text-center mt-3" style="font-size: 0.9rem; margin-bottom: 15vh;">
                Belum punya akun?
                <a href="{{ route('signup') }}" class="fw-semibold" style="color: #2A56C6;">
                    Sign Up
                </a>
            </p>
        </form>
    </div>
</div>
</section>
@endsection
