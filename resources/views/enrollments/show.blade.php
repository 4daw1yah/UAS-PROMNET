@extends('layout')
@section('content')

<div class="card">
    <div class="card-header">
        <h2 class="mb-0">Detail Pendaftaran</h2>
    </div>
    <div class="card-body">
        <div class="card-body">
            <h3 class="card-title">Nama : {{ $enrollment->student_name }}</h3>
            <p class="card-text">Nomor Registrasi : {{ $enrollment->enroll_no }}</p>
            <p class="card-text">Tanggal Pendaftaran : {{ $enrollment->join_date }}</p>
            <p class="card-text">Biaya Pendaftaran : {{ $enrollment->fee }}</p>
            
            <hr>
            <a href="{{ url('/enrollments') }}" class="btn btn-primary">
                Kembali
            </a>
        </div>
    </div>
</div>

@endsection