<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEntityIdAndEntityTypeInFlx1FlowStatusesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('flx1_flow_statuses', function (Blueprint $table) {
            $table->integer('entity_id')->after('flow_id')->nullable();
            $table->string('entity_type')->after('entity_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('flx1_flow_statuses', function (Blueprint $table) {
            $table->dropColumn(['entity_id', 'entity_type']);
        });
    }
}
