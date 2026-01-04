@extends('layout')
@section('content')
 
<div class="card">
  <div class="card-header">Data Siswa</div>
  <div class="card-body">
      
      <form action="{{ url('students') }}" method="post">
        {!! csrf_field() !!}
        <label>Nama</label></br>
        <input type="text" name="name" id="name" class="form-control"></br>
        <label>Alamat</label></br>
        <input type="text" name="address" id="address" class="form-control"></br>
        <label>No. WhattsApp</label></br>
        <input type="text" name="mobile" id="mobile" class="form-control"></br>
        <input type="submit" value="Simpan" class="btn btn-success"></br>
    </form>
   
  </div>
</div>
 
@stop