<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dtc_users', function (Blueprint $table) {
            $table->string('invoice_path')->nullable()->after('mileage');
        });

        // Invoices used to be stored only for promo registrations, as a dtc_promo row.
        $legacy = DB::table('dtc_promo')->where('promo_key', 'invoice')->get(['user_id', 'promo_value']);
        foreach ($legacy as $row) {
            DB::table('dtc_users')->where('id', $row->user_id)->whereNull('invoice_path')->update(['invoice_path' => $row->promo_value]);
        }
        DB::table('dtc_promo')->where('promo_key', 'invoice')->delete();
    }

    public function down(): void
    {
        Schema::table('dtc_users', function (Blueprint $table) {
            $table->dropColumn('invoice_path');
        });
    }
};
