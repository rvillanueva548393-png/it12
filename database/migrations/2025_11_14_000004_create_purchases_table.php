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
        // Corresponds to tbl_purchase in your ERD
        Schema::create('purchases', function (Blueprint $table) {
            $table->id('purchase_id'); // Primary Key

            // Foreign Key constraint for product_id
            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id')
                  ->references('product_id')
                  ->on('products')
                  ->onDelete('cascade');

            $table->timestamp('purchase_date')->useCurrent();
            $table->integer('purchase_qty');
            $table->decimal('purchase_total', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchases');
    }
};