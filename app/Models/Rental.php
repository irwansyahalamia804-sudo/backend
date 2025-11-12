<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    use HasFactory;

    protected $table = 'rental';
    protected $primaryKey = 'rental_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = true;

    protected $fillable = [
        "rental_id",
        "rental_user_id",
        "barang_id",
        "quantity",
        "rental_mulai",
        "rental_selesai",
        "rental_status",
        "rental_total_harga",
        "rental_catatan"
    ];

    // Relasi ke barang - PERBAIKAN: tambahkan relasi barang
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id', 'barang_id');
    }

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class, 'rental_user_id', 'user_id');
    }

    // Hapus rentalDetail() jika tidak ada tabel rental_detail
    // public function rentalDetail()
    // {
    //     return $this->hasMany(RentalDetail::class, 'rental_detail_rental_id', 'rental_id');
    // }

    // Relasi ke payment (jika ada tabel payment)
    public function payment()
    {
        return $this->hasOne(Payment::class, 'payment_rental_id', 'rental_id');
    }
}