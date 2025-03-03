<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

return new class() extends Migration
{
    public function up()
    {
        Schema::create('firstmac_brokerage_loading', function (Blueprint $table) {
            $table->increments('id');
            $table->string('earn_rate');
            $table->string('lender_rate');
            $table->timestamps();
        });
    }
};
