@extends('layout')
@section('content')
 
 
<div class="card">
  <div class="card-header">Data Guru</div>
  <div class="card-body">
   
 
        <div class="card-body">
        <h5 class="card-title">Nama : {{ $teacher->name }}</h5>
        <p class="card-text">Alamat : {{ $teacher->address }}</p>
        <p class="card-text">No. WhattsApp : {{ $teacher->mobile }}</p>
  </div>
       
    </hr>
  
  </div>
</div>
@endsection