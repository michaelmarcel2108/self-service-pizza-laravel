<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BillingRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BillingController extends Controller
{
    /**
     * Mengambil daftar semua tagihan Pay-Later yang belum dibayar (is_paid = false).
     */
    public function index()
    {
        // Mengambil record billing yang belum lunas
        $unpaidBills = BillingRecord::where('is_paid', false)
            // Memuat relasi ke Transaction untuk mendapatkan detail pesanan, total, dan kontak pelanggan
            ->with(['transaction']) 
            ->orderBy('due_date', 'asc')
            ->get();

        return response()->json([
            'message' => 'Daftar tagihan belum dibayar berhasil dimuat.',
            'data' => $unpaidBills,
        ], 200);
    }

    /**
     * Menandai BillingRecord tertentu sebagai lunas.
     */
    public function markAsPaid($id)
    {
        try {
            DB::beginTransaction();

            $billingRecord = BillingRecord::findOrFail($id);

            if ($billingRecord->is_paid) {
                return response()->json(['message' => 'Tagihan sudah lunas sebelumnya.'], 409);
            }

            // Tandai sebagai lunas dan catat waktu pelunasan
            $billingRecord->is_paid = true;
            $billingRecord->paid_at = now();
            $billingRecord->save();
            
            // Opsional: Perbarui status transaksi utama juga
            $billingRecord->transaction()->update(['status' => 'Paid']);

            DB::commit();

            return response()->json(['message' => 'Tagihan berhasil ditandai sebagai LUNAS.'], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            error_log("Error marking bill as paid: " . $e->getMessage());
            return response()->json(['message' => 'Gagal menandai tagihan sebagai lunas.'], 500);
        }
    }
}