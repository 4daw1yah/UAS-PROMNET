@extends('layout')
@section('content')

<div class="card">
    <div class="card-header">
        <h2 class="mb-0">Mata Pelajaran</h2>
    </div>
    <div class="card-body">
        <div class="card-body">
            <h3 class="card-title">Nama Mapel : {{ $courses->name }}</h3>
            <p class="card-text">Materi : {{ $courses->syllabus }}</p>
            <p class="card-text">Durasi : {{ $courses->duration }}</p>
            
            <hr>
            <a href="{{ url('/courses') }}" class="btn btn-primary">
                Kembali
            </a>
        </div>
    </div>
</div>

@endsection