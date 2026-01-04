@extends('layout')
@section('content')
<div class="card">
    <div class="card-header">
        <h2>Data Guru</h2>
    </div>
    <div class="card-body">
        {{-- TOMBOL TAMBAH HANYA UNTUK ADMIN --}}
        @if(Auth::user()->role == 'admin')
            <a href="{{ url('/teachers/create') }}" class="btn btn-success btn-sm" title="Add New Teacher">
                <i class="fa fa-plus" aria-hidden="true"></i> Tambah Baru
            </a>
        @endif
        
        <br/>
        <br/>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>No. WhattsApp</th>
                        <th>Pilihan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($teachers as $item) 
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->name }}</td> 
                            <td>{{ $item->address }}</td>
                            <td>{{ $item->mobile }}</td>
                            <td>
                                <a href="{{ url('/teachers/' . $item->id) }}" class="btn btn-info btn-sm">Lihat</a>
                                @if(Auth::user()->role == 'admin')
                                    <a href="{{ url('/teachers/' . $item->id . '/edit') }}" class="btn btn-primary btn-sm">Edit</a>
                                    
                                    <form method="POST" action="{{ url('/teachers' . '/' . $item->id) }}" style="display:inline">
                                        {{ method_field('DELETE') }}
                                        {{ csrf_field() }}
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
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