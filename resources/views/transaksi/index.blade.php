@extends('adminlte::page')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Transaksi ({{ Auth::user()->role }})</h3>
        <a href="{{ route('transaksi.create') }}" class="btn btn-primary btn-sm float-right">Tambah</a>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Customer</th><th>Layanan</th><th>Total</th><th>Status</th>
                    @if(Auth::user()->role == 'admin') <th>Aksi</th> @endif
                </tr>
            </thead>
            <tbody>
                @foreach($transaksis as $t)
                <tr>
                    <td>{{ $t->nama_cust }}</td>
                    <td>{{ $t->nama_layanan }}</td>
                    <td>Rp {{ number_format($t->harga * $t->kuantitas, 0, ',', '.') }}</td>
                    <td><span class="badge {{ $t->status == 'Selesai' ? 'badge-success' : 'badge-warning' }}">{{ $t->status }}</span></td>
                    @if(Auth::user()->role == 'admin')
                    <td>
                        <a href="{{ route('transaksi.edit', $t->id) }}" class="btn btn-xs btn-warning">Edit</a>
                        <form action="{{ route('transaksi.destroy', $t->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-xs btn-danger" onclick="return confirm('Hapus?')">Hapus</button>
                        </form>
                    </td>
                    @endif
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@stop