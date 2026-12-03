@extends('adminlte::page')

@section('title', 'Edit Mata Pelajaran')

@section('content_header')
    <h1>Edit Mata Pelajaran</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('matapelajaran.update', $matapelajaran->id) }}" method="POST">
                @csrf
                @method('PUT')

                 <div class="form-group">
                    <label for="kode_matapelajaran">Kode Mata Pelajaran</label>
                    <input type="text" name="kode_matapelajaran" class="form-control" id="kode_matapelajaran" value="{{ $matapelajaran->kode_matapelajaran }}" required>
                </div>

                <div class="form-group">
                    <label for="nama_matapelajaran">Nama Mata Pelajaran</label>
                    <input type="text" name="nama_matapelajaran" class="form-control" id="nama_matapelajaran" value="{{ $matapelajaran->nama_matapelajaran }}" required>
                </div>
                
                <div class="form-group">
                    <label for="keterangan">Keterangan</label>
                    <input type="text" name="keterangan" class="form-control" id="keterangan" value="{{ $matapelajaran->keterangan }}">
                </div>

                <div class="form-group">
                    <label for="status">Status</label>
                    <input type="text" name="status" class="form-control" id="status" value="{{ $matapelajaran->status }}">
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('matapelajaran.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@stop