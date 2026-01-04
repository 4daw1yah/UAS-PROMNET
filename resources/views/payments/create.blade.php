@extends('layout')
@section('content')

<div class="card">
  <div class="card-header"><h2>Tambah Pembayaran Baru</h2></div>
  <div class="card-body">
      
      <form action="{{ url('payments') }}" method="post">
        {!! csrf_field() !!}

        <label>Nama Siswa</label><br/>
        <select name="enrollment_id" id="enrollment_id" class="form-control" onchange="cekLunas()" required>
            <option value="" data-fee="0">-- Pilih Siswa --</option>
            @foreach($enrollments as $item)
                <!-- data-fee menyimpan nominal biaya pendaftaran dari tabel enrollments  -->
                <option value="{{ $item->id }}" data-fee="{{ $item->fee }}">
                    {{ $item->student_name }}
                </option>
            @endforeach
        </select><br/>

        <label>Tanggal Pembayaran</label><br/>
        <input type="date" name="paid_date" id="paid_date" class="form-control" required><br/>

        <label>Jumlah Pembayaran</label><br/>
        <input type="number" name="amount" id="amount" class="form-control" oninput="cekLunas()" required>
        
        <!-- Notifikasi Lunas Otomatis  -->
        <div id="notifLunas" style="margin-top: 10px; font-weight: bold;"></div><br/>

        <input type="submit" id="btnSubmit" value="Simpan" class="btn btn-success">
        <a href="{{ url('payments') }}" class="btn btn-secondary">Kembali</a>
      </form>
   
  </div>
</div>

<script>
function cekLunas() {
    var select = document.getElementById('enrollment_id');
    var selectedOption = select.options[select.selectedIndex];
    var fee = selectedOption.getAttribute('data-fee'); 
    var input = document.getElementById('amount').value;
    var notif = document.getElementById('notifLunas');
    var btn = document.getElementById('btnSubmit');

    if(input == fee && input > 0) {
        notif.innerHTML = "<span style='color:green'>✅ LUNAS (Nominal Sesuai Biaya Pendaftaran)</span>";
        btn.disabled = false;
    } else if(input > 0) {
        notif.innerHTML = "<span style='color:red'>❌ Nominal Salah (Harus: " + fee + ")</span>";
        btn.disabled = true;
    } else {
        notif.innerHTML = "";
        btn.disabled = false;
    }
}
</script>
@endsection