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
        Schema::create('mpesa_transactions', function (Blueprint $table) {
            $table->id();
              $table->string('checkout_request_id')->unique();
            $table->string('phone');              // customer phone (msisdn)
            $table->decimal('amount', 10, 2);     // transaction amount
            $table->string('status')->default('PENDING'); // e.g. PENDING, SUCCESS, FAILED
            $table->string('receipt')->nullable();  
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mpesa_transactions');
    }
};
