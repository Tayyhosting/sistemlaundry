@extends('adminlte::page')

@section('content')
<div class="card card-primary">
    <div class="card-header"><h3 class="card-title">Tambah Transaksi</h3></div>
    <form action="{{ route('transaksi.store') }}" method="POST">
        @csrf
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Nama Customer</label>
                        <input type="text" name="nama_cust" class="form-control" 
                               value="{{ Auth::user()->role == 'admin' ? '' : Auth::user()->name }}" 
                               {{ Auth::user()->role == 'admin' ? '' : 'readonly' }} required>
                    </div>
                    <div class="form-group"><label>No HP</label><input type="text" name="no_hp" class="form-control" required></div>
                    <div class="form-group"><label>Alamat</label><textarea name="alamat" class="form-control" rows="3" required></textarea></div>
                </div>
                <div class="col-md-6">
                    <div class="form-group"><label>Nama Layanan</label><input type="text" name="nama_layanan" class="form-control" required></div>
                    <div class="row">
                        <div class="col-6"><label>Harga</label><input type="number" id="h" name="harga" class="form-control" required></div>
                        <div class="col-3"><label>Qty</label><input type="number" id="q" name="kuantitas" class="form-control" value="1" required></div>
                        <div class="col-3"><label>Unit</label><input type="text" name="unit" class="form-control" placeholder="Kg" required></div>
                    </div>
                    <div class="form-group mt-3">
                        <label>Total: <span id="total" class="text-success" style="font-size: 1.2rem;">Rp 0</span></label>
                    </div>
                    @if(Auth::user()->role == 'admin')
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="Pending">Pending</option>
                            <option value="Proses">Proses</option>
                            <option value="Selesai">Selesai</option>
                        </select>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="card-footer"><button type="submit" class="btn btn-primary">Simpan</button></div>
    </form>
</div>
@stop

@section('js')
<script>
    $('#h, #q').on('input', function() {
        let h = $('#h').val() || 0;
        let q = $('#q').val() || 0;
        let t = parseInt(h) * parseInt(q);
        $('#total').text('Rp ' + t.toLocaleString('id-ID'));
    });
</script>
@stop