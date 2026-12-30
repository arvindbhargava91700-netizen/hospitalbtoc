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
        Schema::table('web_settings', function (Blueprint $table) {
            $table->string('vision_title')->nullable()->after('secondary_color');
            $table->text('vision_description')->nullable()->after('vision_title');
            $table->string('vision_image')->nullable()->after('vision_description');
            $table->string('scope_title')->nullable()->after('vision_image');
            $table->text('scope_description')->nullable()->after('scope_title');
            $table->string('scope_image')->nullable()->after('scope_description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('web_settings', function (Blueprint $table) {
            $table->string('vision_title')->nullable()->after('secondary_color');
            $table->text('vision_description')->nullable()->after('vision_title');
            $table->string('vision_image')->nullable()->after('vision_description');
            $table->string('scope_title')->nullable()->after('vision_image');
            $table->text('scope_description')->nullable()->after('scope_title');
            $table->string('scope_image')->nullable()->after('scope_description');
        });
    }
};
