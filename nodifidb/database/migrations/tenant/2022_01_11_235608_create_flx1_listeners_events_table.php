<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFlx1ListenersEventsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('flx1_listeners', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('listenerable_id');
            $table->string('listenerable_type', 50);
            $table->bigInteger('event_id')->nullable();
            $table->bigInteger('method_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('flx1_listeners');
    }
}
