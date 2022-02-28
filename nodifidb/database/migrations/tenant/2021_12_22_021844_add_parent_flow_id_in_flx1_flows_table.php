<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddParentFlowIdInFlx1FlowsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('flx1_flows', function (Blueprint $table) {
            $table->unsignedBigInteger('parent_flow_id')->after('description')->nullable();

            $table->foreign('parent_flow_id')->references('id')->on('flx1_flows');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('flx1_flows', function (Blueprint $table) {
            $table->dropForeign(['parent_flow_id']);
            $table->dropColumn(['parent_flow_id']);
        });
    }
}
