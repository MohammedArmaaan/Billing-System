<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvoiceInfosTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('invoice_infos', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key
            $table->unsignedBigInteger('client_id'); // Foreign key
            $table->unsignedBigInteger('product_id'); // Foreign key
            $table->date('invoice_date');
            $table->string('knitting');
            $table->string('marking');
            $table->string('quality');
            $table->integer('dc_number');
            $table->text('notes')->nullable();
            $table->decimal('total_roll', 10, 2);
            $table->decimal('total_weight', 10, 2);
            $table->boolean('address_type')->default('default'); // Renamed
            // $table->boolean('address_option')->default(false);
            $table->string('shipping_name')->nullable();
            $table->string('shipping_address')->nullable();
            $table->string('shipping_city_name')->nullable();
            $table->string('shipping_city_state')->nullable();
            $table->string('shipping_gstNo')->nullable();
            $table->string('shipping_phoneNumber')->nullable();
            $table->string('diameter_name1')->nullable();
            $table->string('diameter_name2')->nullable();
            $table->string('diameter1');
            $table->string('diameter2');
            $table->string('quantity1');
            $table->string('quantity2');
            $table->boolean('comp')->default(false);
            $table->boolean('cal')->default(false);
            $table->string('comp_cal_cm')->nullable();
            $table->boolean('tax_invoice')->default(false);
            $table->float('before_Tax_Amount')->default(0);
            $table->float('after_Tax_Amount')->default(0);
            $table->float('cgst')->default(0);
            $table->float('sgst')->default(0);
            $table->float('igst')->default(0);
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('client_id')->references('id')->on('clients')->onDelete('cascade');
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_infos');
    }
};
