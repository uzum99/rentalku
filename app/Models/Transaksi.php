<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaksi extends Model
{
    protected $fillable = [
        'barang_id', 'nama_penyewa', 'jumlah', 'durasi',
        'total_biaya', 'tanggal_sewa', 'tanggal_kembali', 'status'
    ];

    protected $casts = [
        'tanggal_sewa' => 'date',
        'tanggal_kembali' => 'date',
    ];

    public function barang(): BelongsTo
    {
        return $this->belongsTo(BarangModel::class);
    }
}
