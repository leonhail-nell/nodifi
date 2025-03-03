<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up()
    {
        Schema::create('liberty_balloon_guidelines', function (Blueprint $table) {
            $table->increments('id');
            $table->string('row');
            $table->string('term');
            $table->string('balloon_rate');
            $table->timestamps();
        });
    }
};
