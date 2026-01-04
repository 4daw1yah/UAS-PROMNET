@extends('layout')
@section('content')
<div class="card">
  <div class="card-header">Edit Pendaftaran</div>
  <div class="card-body">
      
      @php
          $namaLogin = strtolower(trim(Auth::user()->name));
          $namaDiData = strtolower(trim($enrollment->student_name));
          
          // Logika pengecekan: Apakah nama login ada di dalam nama data, atau sebaliknya
          $apakahPemilik = str_contains($namaDiData, $namaLogin) || str_contains($namaLogin, $namaDiData);
      @endphp

      <!-- Hanya di izinkan akses jika dia Admin atau Pemilik Data  -->
      @if(Auth::user()->role == 'admin' || $apakahPemilik)
          <form action="{{ url('enrollments/' . $enrollment->id) }}" method="post">
            {!! csrf_field() !!}
            @method("PATCH")

            <label>NIK</label><br/>
            <input type="text" name="enroll_no" id="enroll_no" class="form-control" value="{{ $enrollment->enroll_no }}"><br/>

            <label>Nama</label><br/>
            <input type="text" name="student_name" id="student_name" class="form-control" value="{{ $enrollment->student_name }}"><br/>

            <label>Tanggal Masuk</label><br/>
            <input type="date" name="join_date" id="join_date" class="form-control" value="{{ $enrollment->join_date }}"><br/>

            <label>Biaya Pendaftaran</label><br/>
            <input type="text" name="fee" id="fee" class="form-control" value="{{ $enrollment->fee }}"><br/>

            <input type="submit" value="Simpan" class="btn btn-success">
            <a href="{{ url('/enrollments') }}" class="btn btn-secondary">Batal</a>
          </form>
      @else
          <div class="alert alert-danger text-center">
              <h4>Akses Ditolak!</h4>
              <p>Anda tidak diizinkan mengedit data pendaftaran milik orang lain.</p>
              <a href="{{ url('/enrollments') }}" class="btn btn-primary">Kembali</a>
          </div>
      @endif
   
  </div>
</div>
@stop