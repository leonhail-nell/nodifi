<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('quote_settings', function (Blueprint $table) {
            $table->string('property_owner', 20)->after('residential_status')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quote_settings', function (Blueprint $table) {
            $table->dropColumn(['property_owner']);
        });
    }
};
