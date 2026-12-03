
@extends('adminlte::page')

@section('title', 'Detail Jenjang')

@section('content_header')
    <h1>Detail Jenjang</h1>
@stop

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Informasi Jenjang</h3>
    </div>

    <div class="card-body">

        <table class="table table-bordered">
            <tr>
                <th style="width: 200px">ID</th>
                <td>{{ $jenjang->id }}</td>
            </tr>
            <tr>
                <th>Nama Jenjang</th>
                <td>{{ $jenjang->nama_jenjang }}</td>
            </tr>

            <tr>
                <th>Keterangan</th>
                <td>{{ $jenjang->keterangan }}</td>
            </tr>

            <tr>
                <th>Status</th>
                <td>{{ $jenjang->status }}</td>
            </tr>
        </table>

        <a href="{{ route('jenjang.index') }}" class="btn btn-secondary">
            Kembali
        </a>

        <a href="{{ route('jenjang.edit', $jenjang->id) }}" class="btn btn-warning">
            Edit
        </a>

    </div>
</div>

@stop
