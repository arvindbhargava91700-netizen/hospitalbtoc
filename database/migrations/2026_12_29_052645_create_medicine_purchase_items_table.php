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
        Schema::create('medicine_purchase_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medicine_purchase_id')->constrained('medicine_purchases')->cascadeOnDelete();
            $table->foreignId('medicine_category_id')->constrained('medicine_categories')->cascadeOnDelete();
            $table->foreignId('medicine_id')->constrained('medicines')->cascadeOnDelete();
            $table->string('batch_no');
            $table->date('expiry_date');
            $table->decimal('mrp', 12, 2)->default(0);
            $table->decimal('batch_amount', 12, 2)->nullable();
            $table->decimal('sale_price', 12, 2)->default(0);
            $table->string('packing_qty')->nullable();
            $table->integer('quantity')->default(0);
            $table->decimal('purchase_price', 12, 2)->default(0);
            $table->decimal('tax_percent', 5, 2)->default(0);
            $table->decimal('amount', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medicine_purchase_items');
    }
};
