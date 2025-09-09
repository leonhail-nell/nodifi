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
        Schema::table('flx1_flow_statuses', function (Blueprint $table) {
            $table->integer('highest_step')->after('current_step')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('flx1_flow_statuses', function (Blueprint $table) {
            $table->dropColumn(['highest_step']);
        });
    }
};
