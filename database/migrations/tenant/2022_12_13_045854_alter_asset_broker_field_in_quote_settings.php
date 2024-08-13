<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('quote_settings', function (Blueprint $table) {
            $table->string('asset_broker')->after('customer_discount_rate')->nullable()->change();
        });
    }
};
