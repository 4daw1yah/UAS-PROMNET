@extends('layout')
@section('content')
<div class="card">
    <div class="card-header">
        <h2>Pendaftaran Siswa</h2>
    </div>
    <div class="card-body">
        <a href="{{ url('/enrollments/create') }}" class="btn btn-success btn-sm" title="Add New enrollment">
            <i class="fa fa-plus" aria-hidden="true"></i> Tambah Baru
        </a>
        <br/>
        <br/>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>Tanggal Pendaftaran</th>
                        <th>Biaya Pendaftaran</th>
                        <th>Pilihan</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($enrollments as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->enroll_no }}</td>
                        <td>{{ $item->student_name }}</td>
                        <td>{{ $item->join_date }}</td>
                        <td>{{ $item->fee }}</td>
                        <td>
                            <a href="{{ url('/enrollments/' . $item->id) }}" title="View Enrollment">
                                <button class="btn btn-info btn-sm">Lihat</button>
                            </a>

                            @php
                                $originalAccountName = strtolower(trim(Auth::user()->name));
                                $currentDisplayName = strtolower(trim($item->student_name));
                                $isOwner = str_contains($currentDisplayName, $originalAccountName) || 
                                           str_contains($originalAccountName, $currentDisplayName);
                            @endphp

                            @if(Auth::user()->role == 'admin' || $isOwner)
                                <a href="{{ url('/enrollments/' . $item->id . '/edit') }}" title="Edit Enrollment">
                                    <button class="btn btn-primary btn-sm">Edit</button>
                                </a>

                                <form method="POST" action="{{ url('/enrollments/' . $item->id) }}" style="display:inline">
                                    {{ method_field('DELETE') }} 
                                    {{ csrf_field() }}
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">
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