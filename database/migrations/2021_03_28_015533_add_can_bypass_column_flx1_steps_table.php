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
        Schema::table('flx1_steps', function (Blueprint $table) {
            $table->tinyInteger('can_bypass')->after('icon')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('flx1_flows', function (Blueprint $table) {
            $table->dropColumn(['can_bypass']);
        });
    }
};
