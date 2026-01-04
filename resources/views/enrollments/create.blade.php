@extends('layout')
@section('content')

<div class="card">
  <div class="card-header">Pendaftaran Siswa</div>
  <div class="card-body">
      <form action="{{ url('enrollments') }}" method="post">
        {!! csrf_field() !!}

        <label>NIK</label><br/>
        <input type="text" name="enroll_no" class="form-control" required><br/>

        <label>Nama Siswa</label><br/>
        <input type="text" name="student_name" class="form-control" placeholder="Masukkan nama lengkap siswa" required><br/>

        <label>Tanggal Daftar</label><br/>
        <input type="date" name="join_date" class="form-control" required><br/>

        <label>Biaya</label><br/>
        <input type="text" name="fee" class="form-control" required><br/>

        <input type="submit" value="Save" class="btn btn-success">
      </form>
  </div>
</div>

@stop