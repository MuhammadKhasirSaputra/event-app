<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->enum('category', ['Konferensi', 'Workshop', 'Seminar', 'Karir', 'Sosial']);
            $table->enum('status', ['Akan Datang', 'Aktif', 'Selesai'])->default('Akan Datang');
            $table->date('event_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('location');
            $table->integer('max_participants');
            $table->string('image')->nullable();
            $table->decimal('ticket_price_regular', 15, 2)->default(0);
            $table->decimal('ticket_price_vip', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};