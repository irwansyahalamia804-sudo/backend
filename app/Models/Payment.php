<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    /** @use HasFactory<\Database\Factories\PaymentFactory> */
    use HasFactory;

    protected $table = 'payment';
    protected $primaryKey = 'payment_id';
    public $timestamps = true;
    public  $keyType = 'string';
    protected $fillable = [
        "payment_id",
        "payment_rental_id",
        "payment_tanggal",
        "payment_amount",
        "payment_method",
        "payment_status",

    ];

    public function rental()
    {
        return $this->belongsTo(Rental::class, 'payment_rental_id', 'rental_id');
    }
}