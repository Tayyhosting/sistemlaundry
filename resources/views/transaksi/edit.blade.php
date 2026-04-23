@extends('adminlte::page')

@section('title', 'Edit Transaksi')

@section('content_header')
    <h1>Edit Rincian Transaksi</h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title text-white">Update Data Transaksi #{{ $transaksi->id }}</h3>
            </div>
            
            <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 border-right">
                            <h5 class="text-muted"><i class="fas fa-user mr-2"></i>Data Pelanggan (Locked)</h5>
                            <hr>
                            <div class="form-group">
                                <label>Nama Pelanggan</label>
                                <input type="text" class="form-control bg-light" value="{{ $transaksi->nama_cust }}" readonly>
                                <small class="text-muted text-italic">*Nama pelanggan tidak dapat diubah.</small>
                            </div>
                            <div class="form-group">
                                <label>Nomor WhatsApp</label>
                                <input type="text" name="no_hp" class="form-control" value="{{ $transaksi->no_hp }}" required>
                            </div>
                            <div class="form-group">
                                <label>Alamat</label>
                                <textarea name="alamat" class="form-control" rows="3" required>{{ $transaksi->alamat }}</textarea>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <h5 class="text-muted"><i class="fas fa-edit mr-2"></i>Penyesuaian Layanan & Harga</h5>
                            <hr>
                            <div class="form-group">
                                <label>Nama Layanan</label>
                                <input type="text" name="nama_layanan" class="form-control" value="{{ $transaksi->nama_layanan }}" required>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Harga Satuan</label>
                                        <input type="number" name="harga" id="h" class="form-control" value="{{ (int)$transaksi->harga }}" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Qty</label>
                                        <input type="number" name="kuantitas" id="q" class="form-control" value="{{ $transaksi->kuantitas }}" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Unit</label>
                                        <input type="text" name="unit" class="form-control" value="{{ $transaksi->unit }}" required>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Total Bayar Baru</label>
                                <input type="text" id="total_val" class="form-control font-weight-bold text-success" 
                                    value="Rp {{ number_format($transaksi->harga * $transaksi->kuantitas, 0, ',', '.') }}" readonly>
                            </div>

                            <hr>

                            <div class="form-group p-3 rounded shadow-sm" style="background-color: #fff3cd;">
                                <label for="status" class="text-dark font-weight-bold">Update Status</label>
                                <select name="status" id="status" class="form-control">
                                    <option value="Pending" {{ $transaksi->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="Proses" {{ $transaksi->status == 'Proses' ? 'selected' : '' }}>Proses</option>
                                    <option value="Selesai" {{ $transaksi->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-white text-right">
                    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary mr-2">Batal</a>
                    <button type="submit" class="btn btn-warning px-5 font-weight-bold shadow">
                        <i class="fas fa-save mr-1"></i> SIMPAN PERUBAHAN
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@stop

@section('js')
<script>
    // Script untuk update total secara real-time saat admin mengubah harga/qty
    $(document).ready(function() {
        $('#h, #q').on('input', function() {
            let h = $('#h').val() || 0;
            let q = $('#q').val() || 0;
            let total = parseInt(h) * parseInt(q);
            $('#total_val').val('Rp ' + total.toLocaleString('id-ID'));
        });
    });
</script>
@stop