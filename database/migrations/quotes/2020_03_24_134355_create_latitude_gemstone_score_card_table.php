<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up()
    {
        Schema::create('latitude_gemstone_score_card', function (Blueprint $table) {
            $table->increments('id');
            $table->string('lower_bound');
            $table->string('gemstone');
            $table->timestamps();
        });
    }
};
