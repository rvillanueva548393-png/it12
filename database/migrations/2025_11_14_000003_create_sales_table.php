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
        // Corresponds to tbl_sales in your ERD
        Schema::create('sales', function (Blueprint $table) {
            $table->id('sales_id'); // Primary Key
            
            // Foreign Key constraint for product_id
            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id')
                  ->references('product_id')
                  ->on('products')
                  ->onDelete('cascade'); // Or restrict, depending on your business logic

            $table->timestamp('sales_date')->useCurrent();
            $table->integer('sales_qty');
            $table->decimal('sales_total', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};