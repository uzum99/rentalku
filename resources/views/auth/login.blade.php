@extends('layouts.app')
@section('title', 'Login - RentalKu')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">
        <div class="card p-4">
            <h3 class="mb-1">Login Petugas</h3>
            <p class="text-secondary">Masuk untuk mengelola penyewaan.</p>
            <form method="POST" action="{{ route('login.proses') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button class="btn btn-primary w-100">Login</button>
            </form>
            <small class="text-secondary mt-3">Akun latihan: admin@rentalku.test / password</small>
        </div>
    </div>
</div>
@endsection
