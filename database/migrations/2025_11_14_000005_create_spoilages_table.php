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
        // Corresponds to tbl_spoilage in your ERD
        Schema::create('spoilages', function (Blueprint $table) {
            $table->id('spoilage_id'); // Primary Key

            // Foreign Key constraint for product_id
            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id')
                  ->references('product_id')
                  ->on('products')
                  ->onDelete('cascade');

            $table->timestamp('spoilage_date')->useCurrent();
            $table->integer('spoilage_qty');
            $table->string('spoilage_reason');
            $table->decimal('spoilage_total_loss', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spoilages');
    }
};