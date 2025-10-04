<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permintaan extends Model
{
    use HasFactory;
    protected $table = 'permintaan';
    public $timestamps = false;

   
    public function pemohon()
    {
        return $this->belongsTo(User::class, 'pemohon_id');
    }

    
    public function details()
    {
        return $this->hasMany(PermintaanDetail::class);
    }
}