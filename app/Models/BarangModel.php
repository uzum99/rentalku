<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BarangModel extends Model
{
   
    protected $table = 'barangs';    
    protected $fillable = ['nama_barang', 'deskripsi', 'tarif', 'stok', 'foto'];

    public function transaksis(): HasMany
    {
        return $this->hasMany(Transaksi::class);
    }
}
