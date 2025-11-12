<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barang';
    protected $primaryKey = 'barang_id';
    public $timestamps = true;
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        "barang_id",
        "barang_nama",
        "barang_stok",
        "barang_harga_sewa"
    ];

    // Relasi ke rental - PERBAIKAN: gunakan barang_id sebagai foreign key
    public function rentals()
    {
        return $this->hasMany(Rental::class, 'barang_id', 'barang_id');
    }
}