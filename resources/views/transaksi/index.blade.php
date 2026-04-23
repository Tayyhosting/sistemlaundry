@extends('adminlte::page')

@section('title', 'Daftar Transaksi')

@section('content_header')
    <h1>Daftar Transaksi</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">List Transaksi (Role: <strong>{{ ucfirst(Auth::user()->role) }}</strong>)</h3>
        <a href="{{ route('transaksi.create') }}" class="btn btn-primary btn-sm float-right">
            <i class="fas fa-plus"></i> Tambah Transaksi
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th style="width: 10px">#</th>
                        <th>Customer</th>
                        <th>Layanan</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th style="width: 150px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksis as $t)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $t->nama_cust }}</td>
                        <td>{{ $t->nama_layanan }}</td>
                        <td>Rp {{ number_format($t->harga * $t->kuantitas, 0, ',', '.') }}</td>
                        <td>
                            @if($t->status == 'Selesai')
                                <span class="badge badge-success px-2">{{ $t->status }}</span>
                            @elseif($t->status == 'Proses')
                                <span class="badge badge-warning px-2">{{ $t->status }}</span>
                            @else
                                <span class="badge badge-secondary px-2">{{ $t->status }}</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('transaksi.show', $t->id) }}" class="btn btn-sm btn-info" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>

                                @if(Auth::user()->role == 'admin')
                                    <a href="{{ route('transaksi.edit', $t->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('transaksi.destroy', $t->id) }}" method="POST" onsubmit="return confirm('Hapus transaksi ini?')">
                                        @csrf 
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ Auth::user()->role == 'admin' ? 6 : 6 }}" class="text-center">
                            Belum ada data transaksi.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
    /* Agar tombol dalam group tidak terlalu rapat */
    .btn-group form {
        display: inline;
    }
    .btn-group .btn {
        margin-right: 2px;
    }
</style>
@stop