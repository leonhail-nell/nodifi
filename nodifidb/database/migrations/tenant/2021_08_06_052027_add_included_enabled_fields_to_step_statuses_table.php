<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIncludedEnabledFieldsToStepStatusesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('flx1_step_statuses', function (Blueprint $table) {
            $table->tinyInteger('included')->after('value');
            $table->tinyInteger('enabled')->after('included');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('flx1_step_statuses', function (Blueprint $table) {
            $table->dropColumn(['included', 'enabled']);
        });
    }
}
