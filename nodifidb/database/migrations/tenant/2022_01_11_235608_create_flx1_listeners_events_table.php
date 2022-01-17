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
            $table->integer('event_id');
            $table->integer('method_id');
            $table->timestamps();

        });

        Schema::create('flx1_events', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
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
        Schema::dropIfExists('flx1_events');

    }
}
