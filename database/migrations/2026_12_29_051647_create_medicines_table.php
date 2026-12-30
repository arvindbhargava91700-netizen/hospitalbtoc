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
        Schema::create('medicines', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('medicine_category_id')->constrained('medicine_categories')->cascadeOnDelete();
            $table->string('company');
            $table->string('composition');
            $table->string('group');
            $table->string('unit');
            $table->string('min_level')->nullable();
            $table->string('reorder_level')->nullable();
            $table->decimal('tax', 8, 2)->nullable();
            $table->string('unit_packing');
            $table->string('vat_account')->nullable();
            $table->text('note')->nullable();
            $table->string('photo')->nullable();
            $table->integer('available_qty')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medicines');
    }
};
