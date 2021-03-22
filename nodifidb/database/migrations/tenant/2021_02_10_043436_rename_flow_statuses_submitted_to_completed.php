<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RenameFlowStatusesSubmittedToCompleted extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('flx1_flow_statuses', function (Blueprint $table) {
            $table->renameColumn('submitted', 'completed');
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
            $table->renameColumn('completed', 'submitted');
        });
    }
}
