<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

return new class() extends Migration
{
    public function up()
    {
        Schema::create('anz_other_wheels_brokerage_loading', function (Blueprint $table) {
            $table->increments('id');
            $table->float('rate');
            $table->string('lender_add');
            $table->timestamps();
        });
    }
};
