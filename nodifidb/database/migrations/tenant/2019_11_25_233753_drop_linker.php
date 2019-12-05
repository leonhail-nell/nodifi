<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropLinker extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists('linkers');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::create('linkers', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('asset_id')->nullable()->unsigned();
            $table->integer('liability_id')->nullable()->unsigned();
            $table->integer('income_id')->nullable()->unsigned();
            $table->integer('expense_id')->nullable()->unsigned();
            $table->timestamps();
        });
    }
}
