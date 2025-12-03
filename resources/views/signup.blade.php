<section style="background-color: #F0F5FD">
    @extends('templates.app')

    @section('title', 'Sign Up')

    @section('content')
            <div class="d-flex justify-content-center align-items-center" style="min-height: 15vh;">
                <div class="w-100" style="max-width: 450px;">

                    <div class="text-center mb-4">
                        <img src="{{ asset('image/logo.png') }}" style="height: 130px; width: auto;">
                        <p class="text-center" style="color:#444;">Welcome Back!</p>
                    </div>

                    <form action="{{ route('signup.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="name" class="form-control rounded-pill px-3 py-2"
                                value="{{ old('name') }}">
                            @error('name')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control rounded-pill px-3 py-2"
                                value="{{ old('email') }}">
                            @error('email')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control rounded-pill px-3 py-2">
                            @error('password')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Repeat Password</label>
                            <input type="password" name="password_confirmation" class="form-control rounded-pill px-3 py-2">
                        </div>

                        <button type="submit" class="btn btn-primary w-100 rounded-pill px-3 py-2" style="margin-bottom: 15vh">
                            Sign up
                        </button>

                    </form>
                </div>
            </div>
        </section>
    @endsection
