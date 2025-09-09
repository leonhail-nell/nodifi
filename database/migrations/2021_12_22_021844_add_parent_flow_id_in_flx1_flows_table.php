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
        Schema::table('flx1_flows', function (Blueprint $table) {
            $table->unsignedBigInteger('parent_flow_id')->after('description')->nullable();

            $table->foreign('parent_flow_id')->references('id')->on('flx1_flows');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('flx1_flows', function (Blueprint $table) {
            $table->dropForeign(['parent_flow_id']);
            $table->dropColumn(['parent_flow_id']);
        });
    }
};
