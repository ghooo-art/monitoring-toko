<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi secara mass-assignment
    protected $fillable = ['total_price', 'transaction_date', 'type', 'notes'];

    protected $casts = [
        'transaction_date' => 'datetime',
    ];

    /**
     * Relasi Many-to-Many ke model Product.
     * Menggunakan tabel pivot 'product_transaction' dengan kolom tambahan 'quantity'.
     */
    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_transaction')
                    ->withPivot('quantity', 'price_at_transaction')
                    ->withTimestamps();
    }
}