<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BahanBaku;

class BahanBakuController extends Controller
{
    
    public function index()
    {

        $bahanBakus = BahanBaku::all();
        return view('gudang.bahan_baku.index', ['bahanBakus' => $bahanBakus]);
    }

    
    public function create()
    {
        return view('gudang.bahan_baku.create');
    }

   
    public function store(Request $request)
    {
       
        $request->validate([
            'nama' => 'required|string|max:120',
            'kategori' => 'required|string|max:60',
            'jumlah' => 'required|integer|min:0',
            'satuan' => 'required|string|max:20',
            'tanggal_masuk' => 'required|date',
            'tanggal_kadaluarsa' => 'required|date|after_or_equal:tanggal_masuk',
        ]);

        $bahanBaku = new BahanBaku();
        $bahanBaku->nama = $request->nama;
        $bahanBaku->kategori = $request->kategori;
        $bahanBaku->jumlah = $request->jumlah;
        $bahanBaku->satuan = $request->satuan;
        $bahanBaku->tanggal_masuk = $request->tanggal_masuk;
        $bahanBaku->tanggal_kadaluarsa = $request->tanggal_kadaluarsa;
        $bahanBaku->created_at = now(); 
        $bahanBaku->save();

        
        return redirect()->route('gudang.bahan_baku.index')->with('success', 'Bahan baku berhasil ditambahkan!');
    }

    
    public function edit(BahanBaku $bahanBaku)
    {
    
        return view('gudang.bahan_baku.edit', ['bahan' => $bahanBaku]);
    }

    
    public function update(Request $request, BahanBaku $bahanBaku)
    {
       
        $request->validate([
            'jumlah' => 'required|integer|min:0',
        ]);

        
        $bahanBaku->jumlah = $request->jumlah;
        $bahanBaku->save();

        
        return redirect()->route('gudang.bahan_baku.index')->with('success', 'Stok bahan baku berhasil diperbarui!');
    }

    
    public function destroy(BahanBaku $bahanBaku)
    {
       
        if ($bahanBaku->status != 'Kadaluarsa') {
           
            return redirect()->route('gudang.bahan_baku.index')->with('error', 'Hanya bahan baku yang sudah kadaluarsa yang boleh dihapus!');
        }

        $bahanBaku->delete();

        
        return redirect()->route('gudang.bahan_baku.index')->with('success', 'Bahan baku berhasil dihapus!');
    }
}

