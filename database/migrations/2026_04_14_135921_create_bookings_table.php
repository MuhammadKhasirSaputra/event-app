<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_code')->unique();
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            $table->string('participant_name');
            $table->string('participant_email');
            $table->string('participant_phone');
            $table->enum('ticket_type', ['Reguler', 'VIP'])->default('Reguler');
            $table->decimal('price', 15, 2)->default(0);
            $table->enum('status', ['Menunggu', 'Disetujui', 'Ditolak'])->default('Menunggu');
            $table->date('booking_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};