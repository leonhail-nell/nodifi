<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFieldFlx1FlowTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('field_flx1_flow', function (Blueprint $table) {
            $table->unsignedBigInteger('flow_id')->nullable();
            $table->unsignedBigInteger('field_id')->nullable();
            
            $table->foreign('flow_id')->references('id')->on('flx1_flows');
            $table->foreign('field_id')->references('id')->on('fields');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('field_flx1_flow');
    }
}
