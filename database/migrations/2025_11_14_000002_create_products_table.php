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
        // Corresponds to tbl_products in your ERD
        Schema::create('products', function (Blueprint $table) {
            $table->id('product_id'); // Primary Key
            $table->string('product_name');
            $table->text('product_desc')->nullable();
            $table->decimal('product_price', 8, 2);
            $table->integer('product_stock')->default(0);
            $table->string('product_measurement'); // e.g., 'pcs', 'kg', 'bundle'
            $table->timestamps(); // Adds created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};