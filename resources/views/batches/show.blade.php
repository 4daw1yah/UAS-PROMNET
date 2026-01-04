@extends('layout')
@section('content')

<div class="card">
    <div class="card-header">
        <h2 class="mb-0">Detail Tahun Masuk</h2>
    </div>
    <div class="card-body">
        <div class="card-body">
            <h3 class="card-title">Nama : {{ $batches->name }}</h3>
            <p class="card-text">Tahun Masuk : {{ $batches->start_date }}</p>
            
            <hr>
            <a href="{{ url('/batches') }}" class="btn btn-primary">
                Kembali
            </a>
        </div>
    </div>
</div>

@endsection