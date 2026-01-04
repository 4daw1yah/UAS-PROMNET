@extends('layout')
@section('content')
<div class="card">
    <div class="card-header">
        <h2>Tahun Masuk</h2>
    </div>
    <div class="card-body">
        {{-- HANYA ADMIN YANG BISA TAMBAH --}}
        @if(Auth::user()->role == 'admin')
            <a href="{{ url('/batches/create') }}" class="btn btn-success btn-sm">
                <i class="fa fa-plus"></i> Tambah Baru
            </a>
        @endif

        <br><br>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Tahun Masuk</th> 
                        <th>Pilihan</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($batches as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->start_date }}</td>
                        <td>
                            <a href="{{ url('/batches/' . $item->id) }}" class="btn btn-info btn-sm">Lihat</a>

                            {{-- HANYA ADMIN YANG BISA EDIT & HAPUS --}}
                            @if(Auth::user()->role == 'admin')
                                <a href="{{ url('/batches/' . $item->id . '/edit') }}" class="btn btn-primary btn-sm">Edit</a>

                                <form method="POST" action="{{ url('/batches/' . $item->id) }}" style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection