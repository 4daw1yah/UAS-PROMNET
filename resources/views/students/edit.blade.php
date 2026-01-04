@extends('layout')
@section('content')
 
<div class="card">
  <div class="card-header">Halaman Edit Data</div>
  <div class="card-body">
      
      @if(Auth::user()->role == 'admin')
          <form action="{{ url('students/' .$students->id) }}" method="post">
            {!! csrf_field() !!}
            @method("PATCH")
            <input type="hidden" name="id" id="id" value="{{$students->id}}" />
            
            <label>Nama</label><br/>
            <input type="text" name="name" id="name" value="{{$students->name}}" class="form-control"><br/>
            
            <label>Alamat</label><br/>
            <input type="text" name="address" id="address" value="{{$students->address}}" class="form-control"><br/>
            
            <label>No. WhatssApp</label><br/>
            <input type="text" name="mobile" id="mobile" value="{{$students->mobile}}" class="form-control"><br/>
            
            <input type="submit" value="Update" class="btn btn-success">
            <a href="{{ url('/students') }}" class="btn btn-secondary">Kembali</a>
          </form>
      @else
          <div class="alert alert-danger">
              <strong>Maaf!</strong> Anda tidak memiliki akses untuk mengedit data ini. 
              Hanya Admin yang diizinkan.
          </div>
          <a href="{{ url('/students') }}" class="btn btn-primary">Kembali ke Data Siswa</a>
      @endif
   
  </div>
</div>
 
@stop