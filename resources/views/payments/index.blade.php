@extends('layout')
@section('content')
<div class="card">
    <div class="card-header">
        <h2>Data Pembayaran</h2>
    </div>
    <div class="card-body">
        <a href="{{ url('/payments/create') }}" class="btn btn-success btn-sm" title="Tambah Pembayaran">
            <i class="fa fa-plus" aria-hidden="true"></i> Tambah Baru
        </a>
        <br/><br/>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Tanggal Pembayaran</th>
                        <th>Jumlah Pembayaran</th>
                        <th>Status</th> 
                        <th>Pilihan</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($payments as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->enrollment->student_name ?? 'N/A' }}</td>
                        <td>{{ date('d-m-Y', strtotime($item->paid_date)) }}</td>
                        <td>{{ (int)$item->amount }}</td>
                        
                        <!-- Penentuan Lunas -->
                        <td>
                            @if($item->amount == ($item->enrollment->fee ?? 0))
                                <span class="badge" style="background-color: #d4edda; color: #155724; padding: 5px 10px; border-radius: 4px; font-weight: bold;">LUNAS</span>
                            @else
                                <span class="badge" style="background-color: #f8d7da; color: #721c24; padding: 5px 10px; border-radius: 4px;">BELUM SESUAI</span>
                            @endif
                        </td>

                        <td>
                            <a href="{{ url('/payments/' . $item->id) }}" title="View Payment">
                                <button class="btn btn-info btn-sm">Lihat</button>
                            </a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection