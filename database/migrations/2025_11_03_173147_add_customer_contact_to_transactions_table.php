<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // ✅ Perubahan: Menggunakan Schema::table untuk memodifikasi tabel yang sudah ada
        Schema::table('transactions', function (Blueprint $table) {
            
            // Kolom untuk menyimpan nama pelanggan (Ditempatkan setelah payment_method)
            $table->string('customer_name', 100)->after('payment_method')->nullable(); 
            
            // Kolom untuk menyimpan nomor telepon pelanggan
            $table->string('customer_phone', 15)->after('customer_name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            // ✅ Rollback: Menghapus kolom baru
            $table->dropColumn(['customer_name', 'customer_phone']);
        });
    }
};