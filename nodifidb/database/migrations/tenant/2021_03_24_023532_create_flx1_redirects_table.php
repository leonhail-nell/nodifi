<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFlx1RedirectsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('flx1_redirects', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('flow_id')->nullable();
            $table->string('on_complete_flow')->nullable();
            $table->string('on_request_completed_flow')->nullable();
            $table->timestamps();

            $table->foreign('flow_id')->references('id')->on('flx1_flows')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('flx1_redirects', function (Blueprint $table) {
            $table->dropForeign(['flow_id']);
        });

        Schema::dropIfExists('flx1_redirects');
    }
}
