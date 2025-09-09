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
            $table->integer('entity_id')->after('flow_id')->nullable();
            $table->string('entity_type')->after('entity_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('flx1_flow_statuses', function (Blueprint $table) {
            $table->dropColumn(['entity_id', 'entity_type']);
        });
    }
};
