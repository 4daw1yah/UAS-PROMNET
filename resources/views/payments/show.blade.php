@extends('layout')
@section('content')

<div class="card" style="margin:20px;">
  <div class="card-header">Detail Pembayaran</div>
  <div class="card-body">
        <div class="card-body">
        <h5 class="card-title">Nama : {{ $payments->enrollment->student_name }}</h5>
        <p class="card-text">Tanggal Pembayaran : {{ $payments->paid_date }}</p>
        <p class="card-text">Jumlah Pembayaran : {{ (int)$payments->amount }}</p>
        
        <p class="card-text">Status : 
            @if($payments->amount == $payments->enrollment->fee)
                <b style="color: green;">✅ LUNAS</b>
            @else
                <b style="color: red;">❌ BELUM SESUAI (Harus: {{ $payments->enrollment->fee }})</b>
            @endif
        </p>
  </div>
    <hr>
    <a href="{{ url('payments') }}" class="btn btn-secondary">Kembali</a>
  </div>
</div>

@endsection