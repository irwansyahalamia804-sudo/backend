<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RentalDetail extends Model
{
    /** @use HasFactory<\Database\Factories\RentalDetailFactory> */
    use HasFactory;

    protected $table = 'rental_detail';
    protected $primaryKey = 'false';
    public $timestamps = true;

    protected $fillable = [
        'rental_detail_rental_id',
        'rental_detail_barang_id',
    ];

    // Relasi ke tabel rental
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'rental_detail_barang_id', 'barang_id');
    }
}