@extends('layout')
@section('content')

<div class="card">
  <div class="card-header">Edit Pembayaran</div>
  <div class="card-body">
      
      <form action="{{ url('payments/' . $payments->id) }}" method="post">
        {!! csrf_field() !!}
        @method("PATCH")
        
        <input type="hidden" name="id" value="{{ $payments->id }}" />

<label>Nama Siswa</label><br/>
<select name="enrollment_id" id="enrollment_id" class="form-control">
    @foreach($enrollments as $item)
        <option value="{{ $item->id }}" 
            {{ $item->id == $payments->enrollment_id ? 'selected' : '' }}>
            {{ $item->student_name }}
        </option>
    @endforeach
</select>

        <label>Tanggal Pembayaran</label><br/>
        <input type="date" name="paid_date" id="paid_date" value="{{ $payments->paid_date }}" class="form-control" required><br/>

        <label>Jumlah Pembayaran</label><br/>
        <input type="text" name="amount" id="amount" value="{{ $payments->amount }}" class="form-control" required><br/>

        <input type="submit" value="Update" class="btn btn-success">
        <a href="{{ url('payments') }}" class="btn btn-secondary">Batal</a>
      </form>
   
  </div>
</div>

@stop