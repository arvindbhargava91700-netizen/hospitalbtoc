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
        Schema::table('doctors', function (Blueprint $table) {
            $table->string('email')->nullable()->unique()->after('phone');
            $table->string('blood_group', 10)->nullable()->after('email');
            $table->string('address')->nullable()->after('blood_group');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('doctors', function (Blueprint $table) {
            $table->string('email')->nullable()->unique()->after('phone');
            $table->string('blood_group', 10)->nullable()->after('email');
            $table->string('address')->nullable()->after('blood_group');
        });
    }
};
