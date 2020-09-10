<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFlx1FlowValidationRuleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('flx1_flow_validation_rule', function (Blueprint $table) {
            $table->unsignedBigInteger('flow_id')->nullable();
            $table->unsignedInteger('validation_rule_id')->nullable();
            
            $table->foreign('flow_id')->references('id')->on('flx1_flows');
            $table->foreign('validation_rule_id')->references('id')->on('validation_rules');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('flx1_flow_validation_rule');
    }
}
