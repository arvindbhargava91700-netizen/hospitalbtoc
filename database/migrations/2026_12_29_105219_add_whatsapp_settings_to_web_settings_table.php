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
            $table->boolean('whatsapp_enabled')->default(false);
            $table->string('whatsapp_api_url')->nullable();
            $table->string('whatsapp_api_token', 500)->nullable();
            $table->string('whatsapp_instance_id')->nullable();
            $table->string('whatsapp_sender_number', 50)->nullable();
            $table->string('whatsapp_country_code', 10)->nullable()->default('+91');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('web_settings', function (Blueprint $table) {
            $table->dropColumn([
                'whatsapp_enabled',
                'whatsapp_api_url',
                'whatsapp_api_token',
                'whatsapp_instance_id',
                'whatsapp_sender_number',
                'whatsapp_country_code',
            ]);
        });
    }
};
