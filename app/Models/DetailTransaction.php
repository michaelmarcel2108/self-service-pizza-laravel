<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Transaction;
use App\Models\Product; // Pastikan ini diimpor

class DetailTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'product_id',
        'quantity',
        'price_at_sale',
        'topping_details',
        'item_total',
    ];

    /**
     * Wajib: Casting kolom topping_details ke array karena data dikirim sebagai JSON.
     */
    protected $casts = [
        'topping_details' => 'array', 
    ];

    /**
     * Relasi Many-to-One ke Transaction.
     */
    public function transaction()
    {
        return $this->belongsTo(Transaction::class, 'transaction_id');
    }
    
    /**
     * Relasi Many-to-One ke Product.
     */
    public function product()
    {
        // ✅ PERBAIKAN: Secara eksplisit tentukan kunci referensi 'product_id'
        return $this->belongsTo(Product::class, 'product_id', 'product_id'); 
    }
}