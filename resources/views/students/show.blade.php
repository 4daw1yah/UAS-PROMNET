@extends('layout')
@section('content')

<div class="card">
    <div class="card-header">
        <h2 class="mb-0">Data Siswa</h2>
    </div>
    <div class="card-body">
        <div class="card-body">
            <h3 class="card-title">Nama : {{ $students->name }}</h3>
            <p class="card-text">Alamat : {{ $students->address }}</p>
            <p class="card-text">No. WhatsApp : {{ $students->mobile }}</p>
            
            <hr>
            <a href="{{ url('/students') }}" class="btn btn-primary">
                Kembali
            </a>
        </div>
    </div>
</div>

@endsection