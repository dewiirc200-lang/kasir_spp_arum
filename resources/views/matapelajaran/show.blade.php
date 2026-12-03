
@extends('adminlte::page')

@section('title', 'Detail Jurusan')

@section('content_header')
    <h1>Detail Mata Pelajaran</h1>
@stop

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Informasi Mata Pelajaran</h3>
    </div>

    <div class="card-body">

        <table class="table table-bordered">
            <tr>
                <th width="200">Kode Mata Pelajaran</th>
                <td>{{ $matapelajaran->kode_matapelajaran }}</td>
            </tr>

            <tr>
                <th>Nama Mata Pelajaran</th>
                <td>{{ $matapelajaran->nama_matapelajaran }}</td>
            </tr>

            <tr>
                <th>Keterangan</th>
                <td>{{ $matapelajaran->keterangan }}</td>
            </tr>

            <tr>
                <th>Status</th>
                <td>{{ $matapelajaran->status }}</td>
            </tr>
        </table>

        <a href="{{ route('matapelajaran.index') }}" class="btn btn-secondary">
            Kembali
        </a>

        <a href="{{ route('matapelajaran.edit', $matapelajaran->id) }}" class="btn btn-warning">
            Edit
        </a>

    </div>
</div>

@stop
