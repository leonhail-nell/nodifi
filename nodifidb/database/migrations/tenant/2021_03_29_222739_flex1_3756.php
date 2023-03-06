<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('flx1_state_types', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('flx1_states', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('step_id');
            $table->unsignedBigInteger('state_type_id');
            $table->timestamps();

            $table->foreign('step_id')->references('id')->on('flx1_steps')->onDelete('cascade');
            $table->foreign('state_type_id')->references('id')->on('flx1_state_types');
        });

        Schema::create('flx1_method_types', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('side', 50);
            $table->string('name', 100);
            $table->timestamps();
        });

        Schema::create('flx1_methods', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->morphs('methodable');
            $table->unsignedBigInteger('method_type_id');
            $table->text('arguments')->nullable();
            $table->timestamps();

            $table->foreign('method_type_id')->references('id')->on('flx1_method_types');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('flx1_states', function (Blueprint $table) {
            $table->dropForeign(['step_id', 'state_type_id']);
        });

        Schema::table('flx1_methods', function (Blueprint $table) {
            $table->dropForeign(['method_type_id']);
        });

        Schema::dropIfExists('flx1_state_types');
        Schema::dropIfExists('flx1_states');
        Schema::dropIfExists('flx1_method_types');
        Schema::dropIfExists('flx1_methods');
    }
};
