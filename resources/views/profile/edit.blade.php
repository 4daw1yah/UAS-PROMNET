@extends('layout')
@section('content')
<div class="card">
    <div class="card-header"><h2>Update Profil</h2></div>
    <div class="card-body">
        
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST">
            @csrf
            <div class="form-group mb-3">
                <label>Nama Lengkap</label>
                <input type="text" name="name" value="{{ $user->name }}" class="form-control" required>
            </div>

            <div class="form-group mb-3">
                <label>Email</label>
                <input type="email" name="email" value="{{ $user->email }}" class="form-control" required>
            </div>

            <hr>
            <p class="text-muted">Isi kolom di bawah hanya jika ingin mengganti password:</p>

            <div class="form-group mb-3">
                <label>Password Baru</label>
                <input type="password" name="password" class="form-control">
            </div>

            <div class="form-group mb-3">
                <label>Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>
</div>
@endsection