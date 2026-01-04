@extends('layout')
@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="mb-0">Mata Pelajaran</h2>
    </div>
    <div class="card-body">
        @if(Auth::user()->role == 'admin')
<a href="{{ url('/students/create') }}" class="btn btn-success btn-sm px-3" title="Add New Student">
    <i class="fa fa-plus" aria-hidden="true"></i> Tambah Baru
</a>
        @endif

        <br/>
        <br/>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Mapel</th>
                        <th>Materi</th>
                        <th>Durasi</th>
                        <th>Pilihan</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($courses as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->syllabus }}</td>
                        <td>{{ $item->duration }}</td>

                        <td>
                            <div class="d-flex align-items-center">
                                <a href="{{ url('/courses/' . $item->id) }}" class="mr-1">
                                    <button class="btn btn-info btn-sm">Lihat</button>
                                </a>
                                
                                @if(Auth::user()->role == 'admin')
                                    <a href="{{ url('/courses/' . $item->id . '/edit') }}" class="mr-1">
                                        <button class="btn btn-primary btn-sm">Edit</button>
                                    </a>

                                    <form method="POST" action="{{ url('/courses' . '/' . $item->id) }}" style="display:inline">
                                        {{ method_field('DELETE') }}
                                        {{ csrf_field() }}
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection