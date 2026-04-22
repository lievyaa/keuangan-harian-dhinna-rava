<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;

class TransaksiController extends Controller
{
    // =====================
    // INDEX (Tampilkan data + saldo)
    // =====================
    public function index()
    {
        $data = Transaksi::orderBy('tanggal', 'desc')->get();

        // Hitung saldo
        $saldo = Transaksi::selectRaw("
            SUM(CASE WHEN jenis='masuk' THEN jumlah ELSE 0 END) -
            SUM(CASE WHEN jenis='keluar' THEN jumlah ELSE 0 END)
            as total
        ")->value('total') ?? 0;

        return view('transaksi.index', compact('data', 'saldo'));
    }

    // =====================
    // CREATE (Form tambah)
    // =====================
    public function create()
    {
        return view('transaksi.create');
    }

    // =====================
    // STORE (Simpan data)
    // =====================
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'keterangan' => 'required|string|max:255',
            'jumlah' => 'required|numeric|min:0',
            'jenis' => 'required|in:masuk,keluar',
        ]);

        Transaksi::create($request->only([
            'tanggal',
            'keterangan',
            'jumlah',
            'jenis'
        ]));

        return redirect('/transaksi')
            ->with('success', '✅ Data berhasil ditambahkan!');
    }

    // =====================
    // EDIT
    // =====================
    public function edit($id)
    {
        $transaksi = Transaksi::findOrFail($id);

        return view('transaksi.edit', compact('transaksi'))
            ->with('info', '✏️ Silakan edit data transaksi');
    }

    // =====================
    // UPDATE
    // =====================
    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'keterangan' => 'required|string|max:255',
            'jumlah' => 'required|numeric|min:0',
            'jenis' => 'required|in:masuk,keluar',
        ]);

        $transaksi = Transaksi::findOrFail($id);

        $transaksi->update($request->only([
            'tanggal',
            'keterangan',
            'jumlah',
            'jenis'
        ]));

        return redirect('/transaksi')
            ->with('success', '✏️ Data berhasil diupdate!');
    }
}