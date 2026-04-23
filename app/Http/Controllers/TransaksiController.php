<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    public function index()
    {
        // Admin lihat semua, Customer hanya lihat miliknya
        $transaksis = (Auth::user()->role == 'admin') 
            ? Transaksi::latest()->get() 
            : Transaksi::where('user_id', Auth::id())->latest()->get();

        return view('transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        return view('transaksi.create');
    }

    public function show($id)
{
    $transaksi = Transaksi::findOrFail($id);

    // Keamanan: Jika bukan admin dan bukan pemilik transaksi, blokir akses
    if (Auth::user()->role != 'admin' && $transaksi->user_id != Auth::id()) {
        abort(403, 'Anda tidak memiliki akses ke data ini.');
    }

    return view('transaksi.show', compact('transaksi'));
}

    public function store(Request $request)
    {
        $request->validate([
            'no_hp' => 'required',
            'alamat' => 'required',
            'nama_layanan' => 'required',
            'harga' => 'required|numeric',
            'kuantitas' => 'required|integer',
            'unit' => 'required',
        ]);

        $data = $request->all();
        $data['user_id'] = Auth::id(); // Mengatasi error NOT NULL user_id

        if (Auth::user()->role == 'admin') {
            $data['nama_cust'] = $request->nama_cust;
            $data['status'] = $request->status;
        } else {
            // Jika Customer: Nama otomatis & Status otomatis 'Proses'
            $data['nama_cust'] = Auth::user()->name;
            $data['status'] = 'Proses';
        }

        Transaksi::create($data);

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil disimpan!');
    }

    public function edit($id)
    {
        if (Auth::user()->role != 'admin') abort(403);
        $transaksi = Transaksi::findOrFail($id);
        return view('transaksi.edit', compact('transaksi'));
    }

    public function update(Request $request, $id)
    {
        if (Auth::user()->role != 'admin') abort(403);
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update($request->all());
        return redirect()->route('transaksi.index')->with('success', 'Transaksi diperbarui!');
    }

    public function destroy($id)
    {
        if (Auth::user()->role != 'admin') abort(403);
        Transaksi::findOrFail($id)->delete();
        return back()->with('success', 'Transaksi dihapus!');
    }
}