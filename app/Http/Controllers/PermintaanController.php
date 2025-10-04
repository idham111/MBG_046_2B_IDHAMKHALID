<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Permintaan;
use App\Models\PermintaanDetail;
use App\Models\BahanBaku;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;

class PermintaanController extends Controller
{
    
    public function index()
    {
        $userId = Auth::id();
        $permintaans = Permintaan::where('pemohon_id', $userId)
                                ->with('pemohon')
                                ->orderBy('id', 'desc') 
                                ->get();
        return view('dapur.permintaan.index', ['permintaans' => $permintaans]);
    }

    
    public function create()
    {
      
        $bahanBakus = BahanBaku::where('jumlah', '>', 0)->get();

        return view('dapur.permintaan.create', ['bahanBakus' => $bahanBakus]);
    }

   
    public function store(Request $request)
    {
        
        $request->validate([
            'tgl_masak' => 'required|date|after_or_equal:today',
            'jumlah_porsi' => 'required|integer|min:1',
            'menu_makan' => 'required|string|max:255',
            'bahans' => 'required|array|min:1', 
            'bahans.*.id' => 'required|integer|exists:bahan_baku,id', 
            'bahans.*.jumlah' => 'required|integer|min:1', 
        ]);

        try {
            DB::beginTransaction();

            
            $permintaan = new Permintaan();
            $permintaan->pemohon_id = Auth::id();
            $permintaan->tgl_masak = $request->tgl_masak;
            $permintaan->menu_makan = $request->menu_makan;
            $permintaan->jumlah_porsi = $request->jumlah_porsi;
            $permintaan->status = 'menunggu';
            $permintaan->created_at = now();
            $permintaan->save();

            
            foreach ($request->bahans as $bahanDetail) {
                
                $bahanBaku = BahanBaku::find($bahanDetail['id']);
                if ($bahanBaku->jumlah < $bahanDetail['jumlah']) {
                    
                    throw new Exception("Stok untuk '{$bahanBaku->nama}' tidak mencukupi. Stok tersedia: {$bahanBaku->jumlah}.");
                }

                PermintaanDetail::create([
                    'permintaan_id' => $permintaan->id,
                    'bahan_id' => $bahanDetail['id'],
                    'jumlah_diminta' => $bahanDetail['jumlah'],
                ]);
            }

            DB::commit(); 

        } catch (Exception $e) {
            DB::rollBack(); 
            
            return back()->with('error', $e->getMessage())->withInput();
        }

        
        return redirect()->route('dapur.permintaan.index')->with('success', 'Permintaan berhasil diajukan!');
    }
public function show(Permintaan $permintaan)
{
    
    if (Auth::id() !== $permintaan->pemohon_id) {
        abort(403, 'AKSES DITOLAK');
    }
    $permintaan->load('details.bahanBaku');
    return view('dapur.permintaan.show', ['permintaan' => $permintaan]);
}
}

