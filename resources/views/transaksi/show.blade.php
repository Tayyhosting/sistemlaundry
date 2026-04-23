@extends('adminlte::page')

@section('title', 'Detail Transaksi')

@section('content_header')
    <h1>Detail Transaksi #{{ $transaksi->id }}</h1>
@stop

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Informasi Lengkap</h3>
                    <div class="card-tools">
                        <a href="{{ route('transaksi.index') }}" class="btn btn-default btn-sm">Kembali</a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped">
                        <tr>
                            <th style="width: 30%">Nama Customer</th>
                            <td>{{ $transaksi->nama_cust }}</td>
                        </tr>
                        <tr>
                            <th>No. HP</th>
                            <td>{{ $transaksi->no_hp }}</td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>{{ $transaksi->alamat }}</td>
                        </tr>
                        <tr>
                            <th>Layanan</th>
                            <td><span class="badge badge-info">{{ $transaksi->nama_layanan }}</span></td>
                        </tr>
                        <tr>
                            <th>Harga Satuan</th>
                            <td>Rp {{ number_format($transaksi->harga, 0, ',', '.') }} / {{ $transaksi->unit }}</td>
                        </tr>
                        <tr>
                            <th>Kuantitas</th>
                            <td>{{ $transaksi->kuantitas }} {{ $transaksi->unit }}</td>
                        </tr>
                        <tr>
                            <th>Total Bayar</th>
                            <td><strong>Rp {{ number_format($transaksi->harga * $transaksi->kuantitas, 0, ',', '.') }}</strong></td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <span class="badge {{ $transaksi->status == 'Selesai' ? 'badge-success' : 'badge-warning' }}">
                                    {{ $transaksi->status }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Tanggal Transaksi</th>
                            <td>{{ $transaksi->created_at->format('d F Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
                <div class="card-footer text-right">
                    @if(Auth::user()->role == 'admin')
                        <a href="{{ route('transaksi.edit', $transaksi->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit Transaksi
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@stop