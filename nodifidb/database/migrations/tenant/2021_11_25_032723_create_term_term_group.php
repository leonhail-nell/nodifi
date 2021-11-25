<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTermTermGroup extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('term_term_group', function (Blueprint $table) {
            $table->integer('term_id')->unsigned();;
            $table->integer('term_group_id')->unsigned();;
            $table->foreign('term_id')->references('id')->on('terms');
            $table->foreign('term_group_id')->references('id')->on('term_groups');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('term_term_group');
    }
}
