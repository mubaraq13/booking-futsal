<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('bookings', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->foreignId('field_id')->constrained()->cascadeOnDelete();
        $table->date('booking_date');
        $table->time('start_time');
        $table->time('end_time');
        $table->integer('total_price');
        $table->enum('payment_status', ['unpaid', 'partial', 'paid'])->default('unpaid');
        $table->enum('status', ['pending', 'confirmed', 'cancelled', 'completed'])->default('pending');
        $table->string('created_by'); // 'user' atau 'admin' (jika walk-in)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
