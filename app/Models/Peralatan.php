<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peralatan extends Model
{
    use HasFactory;

    protected $table = 'peralatan';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'kode_alat',
        'nama_alat',
        'kategori',
        'stok',
        'kondisi',
    ];

    // Relasi ke TransaksiPeminjaman (1:M)
    public function transaksiPeminjaman()
    {
        return $this->hasMany(TransaksiPeminjaman::class, 'peralatan_id', 'id');
    }
}
