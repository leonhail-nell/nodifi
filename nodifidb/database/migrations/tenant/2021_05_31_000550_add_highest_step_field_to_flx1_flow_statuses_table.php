<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddHighestStepFieldToFlx1FlowStatusesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('flx1_flow_statuses', function (Blueprint $table) {
            $table->integer('highest_step')->after('current_step')->nullable();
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
            $table->dropColumn(['highest_step']);
        });
    }
}
