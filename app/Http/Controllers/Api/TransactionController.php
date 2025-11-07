<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\DetailTransaction;
use App\Models\BillingRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Exception;

class TransactionController extends Controller
{
    public function store(Request $request)
    {
        $TOPPING_PRICE = 5000;

        // 1. Validasi Data Masukan (Memuat data kontak)
        try {
            $validated = $request->validate([
                'total_amount' => 'required|numeric|min:1',
                'subtotal_items' => 'required|numeric|min:1',
                'service_fee' => 'required|numeric',
                'payment_method' => 'required|in:QRIS,Pay-Later',
                'due_date' => 'nullable|date', 
                
                'customer_name' => 'required|string|max:100', // ✅ VALIDASI KONTAK
                'customer_phone' => 'required|string|max:15',  // ✅ VALIDASI KONTAK

                'items' => 'required|array|min:1',
                'items.*.product_name' => 'required|string',
                'items.*.item_id' => 'required',
                'items.*.quantity' => 'required|integer|min:1',
                'items.*.base_price' => 'required|numeric',
                'items.*.toppings' => 'nullable|array',
                'items.*.topping_cost' => 'required|numeric',
            ]);
        } catch (ValidationException $e) {
            return response()->json(['message' => 'Validasi data gagal.', 'errors' => $e->errors()], 422);
        }

        // 2. Memulai Transaksi Database (Atomic Operation)
        try {
            DB::beginTransaction();

            // A. Simpan ke Tabel Transactions (Ringkasan + Kontak)
            $transaction = Transaction::create([
                'total_amount' => $validated['total_amount'],
                'subtotal_items' => $validated['subtotal_items'],
                'service_fee' => $validated['service_fee'],
                'payment_method' => $validated['payment_method'],
                'customer_name' => $validated['customer_name'],    // ✅ DISISIPKAN DATA KONTAK
                'customer_phone' => $validated['customer_phone'],   // ✅ DISISIPKAN DATA KONTAK
                'status' => 'Completed', // Mode Prototipe: Semua transaksi langsung berhasil
            ]);

            // B. Simpan ke Tabel DetailTransactions (Items)
            foreach ($validated['items'] as $itemData) {
                $productId = $itemData['item_id']; 

                $totalToppingCost = count($itemData['toppings'] ?? []) * $TOPPING_PRICE;
                $unitPriceWithTopping = $itemData['base_price'] + $totalToppingCost;
                $itemTotal = $unitPriceWithTopping * $itemData['quantity'];
                
                DetailTransaction::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $productId, 
                    'quantity' => $itemData['quantity'],
                    'price_at_sale' => $itemData['base_price'],
                    'topping_details' => $itemData['toppings'] ?? null, 
                    'item_total' => $itemTotal,
                ]);
            }
            
            // C. Simpan ke Tabel BillingRecords (Jika Pay-Later)
            if ($validated['payment_method'] === 'Pay-Later') {
                BillingRecord::create([
                    'transaction_id' => $transaction->id,
                    'due_date' => $validated['due_date'], 
                    'is_paid' => false,
                ]);
            }

            DB::commit();

            // 3. Respon Sukses ke Frontend
            return response()->json([
                'message' => 'Transaksi berhasil diproses.',
                'transactionId' => $transaction->id,
                'status' => 'Completed',
            ], 201); 

        } catch (Exception $e) {
            DB::rollBack();
            
            // Menggunakan error_log untuk logging yang aman
            error_log('TRANSACTION FAILED: ' . $e->getMessage() . ' | File: ' . $e->getFile() . ' | Line: ' . $e->getLine());
            
            return response()->json([
                'message' => 'Gagal memproses transaksi. Terjadi kesalahan server.', 
                'error' => $e->getMessage() 
            ], 500);
        }
    }
}