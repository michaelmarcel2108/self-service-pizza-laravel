<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\DetailTransaction;
use App\Models\BillingRecord;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'total_amount',
        'subtotal_items',
        'service_fee',
        'payment_method',
        'status',
        'customer_name',    // ✅ BARU: Dari Checkout.jsx
        'customer_phone',   // ✅ BARU: Dari Checkout.jsx
    ];

    /**
     * Relasi One-to-Many ke DetailTransactions (Items yang dibeli).
     */
    public function detailTransactions()
    {
        return $this->hasMany(DetailTransaction::class, 'transaction_id', 'id');
    }
    
    /**
     * Relasi One-to-One ke BillingRecord (Jika pembayaran Pay-Later).
     */
    public function billingRecord()
    {
        return $this->hasOne(BillingRecord::class, 'transaction_id', 'id');
    }
}