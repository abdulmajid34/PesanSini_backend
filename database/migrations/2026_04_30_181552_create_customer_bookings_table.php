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
        Schema::create('customer_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('session_id');
            $table->foreignId('user_id')->nullable()->constrained('users');
            $table->foreignId('table_id')->constrained('tables');
            $table->timestamp('booked_at');
            $table->timestamp('expires_at');
            $table->string('booking_code')->unique();
            $table->enum('status', ['active', 'used', 'expired'])->default('active');
            $table->timestamps();

            $table->index('session_id');
            $table->index('booking_code');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_bookings');
    }
};
