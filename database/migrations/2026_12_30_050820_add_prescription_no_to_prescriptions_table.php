<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('prescriptions', function (Blueprint $table) {
            $table->string('prescription_no', 50)->nullable()->unique()->after('id');
        });

        // Backfill existing prescriptions
        $rows = DB::table('prescriptions')->whereNull('prescription_no')->orderBy('id')->get(['id']);
        foreach ($rows as $row) {
            DB::table('prescriptions')
                ->where('id', $row->id)
                ->update(['prescription_no' => 'RX-' . str_pad((string) $row->id, 4, '0', STR_PAD_LEFT)]);
        }
    }

    public function down(): void
    {
        Schema::table('prescriptions', function (Blueprint $table) {
            $table->dropColumn('prescription_no');
        });
    }
};
