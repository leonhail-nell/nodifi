<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RenameSubsSfFields extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('subs', function(Blueprint $table) {
            $table->renameColumn('sf_lead_id'       , 'sf_lead');
            $table->renameColumn('sf_scenario_id'   , 'sf_scenario');
            $table->renameColumn('sf_opportunity_id', 'sf_opportunity');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('subs', function(Blueprint $table) {
            $table->renameColumn('sf_lead'       , 'sf_lead_id');
            $table->renameColumn('sf_scenario'   , 'sf_scenario_id');
            $table->renameColumn('sf_opportunity', 'sf_opportunity_id');
        });
    }
}
