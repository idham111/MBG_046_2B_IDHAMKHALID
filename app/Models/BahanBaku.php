<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Carbon\Carbon;

class BahanBaku extends Model
{
    use HasFactory;
    
    protected $table = 'bahan_baku';
    
    public $timestamps = false;

    protected function status(): Attribute
    {
        return Attribute::make(
            get: function () { 
                $today = Carbon::now();
                $kadaluarsaDate = Carbon::parse($this->tanggal_kadaluarsa);

                if ($this->jumlah == 0) {
                    return 'Habis';
                }
                if ($today->gt($kadaluarsaDate)) { 
                    return 'Kadaluarsa';
                }
                if ($kadaluarsaDate->diffInDays($today) <= 3) {
                    return 'Segera Kadaluarsa';
                }
                return 'Tersedia';
            }
        );
    }
}