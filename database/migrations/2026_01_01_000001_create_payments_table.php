<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->onDelete('cascade');
            $table->string('payment_code')->unique();           // PAY-2026-001
            $table->enum('method', ['midtrans', 'manual']);
            $table->enum('status', ['Menunggu', 'Dibayar', 'Gagal', 'Kedaluwarsa'])->default('Menunggu');
            $table->unsignedBigInteger('amount');

            // Midtrans fields
            $table->string('midtrans_order_id')->nullable();
            $table->string('midtrans_transaction_id')->nullable();
            $table->string('midtrans_snap_token')->nullable();
            $table->string('midtrans_payment_type')->nullable();  // gopay, qris, bank_transfer, dll
            $table->timestamp('midtrans_paid_at')->nullable();

            // Manual transfer fields
            $table->string('manual_bank_name')->nullable();
            $table->string('manual_account_number')->nullable();
            $table->string('manual_account_name')->nullable();
            $table->string('manual_proof')->nullable();           // path upload bukti
            $table->timestamp('manual_confirmed_at')->nullable();
            $table->foreignId('manual_confirmed_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamp('expires_at')->nullable();          // batas bayar (24 jam)
            $table->timestamps();
        });

        // Tambah kolom payment_status ke bookings
        Schema::table('bookings', function (Blueprint $table) {
            $table->enum('payment_status', ['Belum Bayar', 'Menunggu Konfirmasi', 'Lunas', 'Gagal'])
                  ->default('Belum Bayar')
                  ->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('payment_status');
        });
        Schema::dropIfExists('payments');
    }
};
