<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::dropIfExists('payment_histories');

        Schema::create('payment_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->onDelete('cascade');
            $table->dateTime('payment_date_time');
            $table->string('billing_date')->nullable();
            $table->string('payment_mode');
            $table->string('payment_mode_description')->nullable();
            $table->string('invoice_amount')->nullable();
            $table->decimal('remaining_total_amount', 10, 2);
            $table->decimal('pay_amount', 10, 2);
            $table->decimal('total_payment_amount', 10, 2);
            $table->decimal('revies_amount', 10, 2)->nullable();
            $table->string('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_histories');
    }
}
