<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

return new class() extends Migration
{
    public function up()
    {
        Schema::create('pepper_base_rates', function (Blueprint $table) {
            $table->increments('id');
            $table->string('category');
            $table->string('comms');
            $table->string('age');
            $table->string('tier');
            $table->string('term');
            $table->timestamps();
            $table->string('type')->default('');
        });
    }
};
