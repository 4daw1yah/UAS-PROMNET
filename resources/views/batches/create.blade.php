@extends('layout')
@section('content')
<div class="card">
  <div class="card-header">Tambah Tahun Masuk</div>
  <div class="card-body">
      <form action="{{ url('batches') }}" method="post">
        {!! csrf_field() !!}
        
        <label>Nama Siswa</label><br/>
        <input type="text" name="name" id="name" class="form-control"><br/>

        <label>Tahun Masuk</label><br/>
        <input type="number" name="start_date" id="start_date" 
               value="{{ $batches->start_date ?? '2026' }}" 
               min="2000" max="2099" class="form-control"><br/>

        <input type="submit" value="Simpan" class="btn btn-success">
      </form>
  </div>
</div>
@stop