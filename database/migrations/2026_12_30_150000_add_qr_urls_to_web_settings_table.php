<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('web_settings', function (Blueprint $table) {
            $table->string('website_qr_url', 500)->nullable()->after('linkedin_url');
            $table->string('google_review_url', 500)->nullable()->after('website_qr_url');
        });
    }

    public function down(): void
    {
        Schema::table('web_settings', function (Blueprint $table) {
            $table->dropColumn(['website_qr_url', 'google_review_url']);
        });
    }
};
