@extends('layouts.admin')

@section('title', 'Masuk Admin')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="admin-card login-card overflow-hidden">
                <div class="bg-dark text-center py-4">
                    <img src="{{ asset('images/logo-indo-jamur-crispy.svg') }}" alt="{{ config('app.name') }}" class="admin-logo">
                </div>
                <div class="p-4">
                <h1 class="h4 mb-4">Masuk Admin</h1>

                <form method="POST" action="{{ route('admin.login.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label" for="email">Email</label>
                        <input id="email" class="form-control @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="password">Password</label>
                        <input id="password" class="form-control @error('password') is-invalid @enderror" type="password" name="password" autocomplete="current-password" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button class="btn btn-dark w-100" type="submit">Masuk</button>
                </form>
                </div>
                </div>
            </div>
        </div>
    </div>
@endsection