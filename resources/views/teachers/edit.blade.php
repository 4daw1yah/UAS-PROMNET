@extends('layout')
@section('content')
 
<div class="card">
  <div class="card-header">Edit Data Guru</div>
  <div class="card-body">

      @if(Auth::user()->role == 'admin')
          <form action="{{ url('teachers/' .$teacher->id) }}" method="post">
            {!! csrf_field() !!}
            @method("PATCH")
            <input type="hidden" name="id" id="id" value="{{$teacher->id}}" />
            
            <label>Nama</label><br/>
            <input type="text" name="name" id="name" value="{{$teacher->name}}" class="form-control"><br/>
            
            <label>Alamat</label><br/>
            <input type="text" name="address" id="address" value="{{$teacher->address}}" class="form-control"><br/>
            
            <label>No. WhattsApp</label><br/>
            <input type="text" name="mobile" id="mobile" value="{{$teacher->mobile}}" class="form-control"><br/>
            
            <input type="submit" value="Simpan" class="btn btn-success">
            <a href="{{ url('/teachers') }}" class="btn btn-secondary">Batal</a>
          </form>
      @else
          <div class="alert alert-danger text-center">
              <h4>Akses Ditolak!</h4>
              <p>Hanya Admin yang dapat mengubah data guru.</p>
              <a href="{{ url('/teachers') }}" class="btn btn-primary">Kembali</a>
          </div>
      @endif
   
  </div>
</div>
 
@stop