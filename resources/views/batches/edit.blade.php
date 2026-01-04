@extends('layout')
@section('content')
<div class="card">
  <div class="card-header">Edit Tahun Masuk</div>
  <div class="card-body">
      @if(Auth::user()->role == 'admin')
          <form action="{{ url('batches/' . $batches->id) }}" method="post">
            {!! csrf_field() !!}
            @method("PATCH")
            
            <label>Nama Siswa</label><br/>
            <input type="text" name="name" id="name" value="{{ $batches->name }}" class="form-control"><br/>

            <label>Tahun Masuk</label><br/>
            <input type="number" name="start_date" id="start_date" 
                  value="{{ $batches->start_date }}" 
                  min="2000" max="2099" class="form-control"><br/>

            <input type="submit" value="Simpan" class="btn btn-success">
            <a href="{{ url('/batches') }}" class="btn btn-secondary">Batal</a>
          </form>
      @else
          <div class="alert alert-danger text-center">
              <h4>Akses Ditolak!</h4>
              <p>Anda tidak memiliki izin untuk mengedit data Tahun Masuk.</p>
              <a href="{{ url('/batches') }}" class="btn btn-primary">Kembali</a>
          </div>
      @endif
  </div>
</div>
@stop