<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\DetailTransaction; 
use App\Models\BillingRecord;     
use App\Models\Product;           
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

class ReportController extends Controller
{
    /**
     * Mengambil daftar riwayat penjualan (Transaksi yang Completed/Paid) dengan detail item.
     */
    public function index(Request $request)
    {
        // 1. Definisikan query dasar
        $query = Transaction::query();
        
        // Hanya ambil transaksi yang sudah Completed/Paid
        $query->whereIn('status', ['Completed', 'Paid']);

        // 2. Eager Loading Relasi KRUSIAL
        // Gunakan dot notation yang ringkas dan kuat untuk relasi bersarang:
        $query->with([
            'detailTransactions.product', // Memuat DetailTransaction, dan di dalamnya memuat Product
            'billingRecord' // Muat data billing (jika ada)
        ]);

        // 3. Logika Filtering dan Sorting
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [$request->input('start_date'), $request->input('end_date')]);
        }
        
        // Sorting: Transaksi terbaru muncul paling atas
        $query->orderBy('created_at', 'desc');

        // 4. Eksekusi Query dan Pagination
        $salesHistory = $query->paginate(15); 
        
        // 5. Respon
        return response()->json([
            'message' => 'Riwayat penjualan berhasil dimuat.',
            'data' => $salesHistory,
        ], 200);
    }
}