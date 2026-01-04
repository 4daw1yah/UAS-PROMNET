@extends('layout')
@section('content')

<div class="card">
    <div class="card-header">
        <h2 class="mb-0">Edit Mata Pelajaran</h2>
    </div>
    <div class="card-body">
        
        @if(Auth::user()->role == 'admin')
            <form action="{{ url('courses/' .$courses->id) }}" method="post">
                {!! csrf_field() !!}
                @method("PATCH")
                <input type="hidden" name="id" id="id" value="{{$courses->id}}" />
                
                <div class="form-group mb-3">
                    <label>Nama Mapel</label>
                    <input type="text" name="name" id="name" value="{{$courses->name}}" class="form-control" required>
                </div>
                
                <div class="form-group mb-3">
                    <label>Materi</label>
                    <input type="text" name="syllabus" id="syllabus" value="{{$courses->syllabus}}" class="form-control" required>
                </div>
                
                <div class="form-group mb-4">
                    <label>Durasi</label>
                    <input type="text" name="duration" id="duration" value="{{$courses->duration}}" class="form-control" required>
                </div>
                
                <div class="d-flex">
                    <input type="submit" value="Simpan" class="btn btn-success px-4 mr-2">
                    <a href="{{ url('/courses') }}" class="btn btn-secondary px-4">Batal</a>
                </div>
            </form>
        @else
            <div class="alert alert-danger text-center p-5">
                <h4>Akses Terbatas</h4>
                <p>Hanya Admin yang boleh mengubah kurikulum mata pelajaran.</p>
                <hr>
                <a href="{{ url('/courses') }}" class="btn btn-primary">Kembali</a>
            </div>
        @endif

    </div>
</div>

@stop