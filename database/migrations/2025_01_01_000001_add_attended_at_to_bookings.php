<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Kolom untuk mencatat waktu kehadiran peserta
            $table->timestamp('attended_at')->nullable()->after('booking_date');

            // Tambahkan nilai 'Hadir' ke status enum (jika pakai enum)
            // Jika kolom status adalah string biasa, tidak perlu perubahan tambahan
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('attended_at');
        });
    }
};
