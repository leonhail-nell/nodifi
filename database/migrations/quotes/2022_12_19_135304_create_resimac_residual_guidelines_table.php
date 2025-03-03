<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up()
    {
        Schema::create('resimac_residual_guidelines', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('row');
            $table->integer('term');
            $table->integer('percentage');
            $table->timestamps();
        });
    }
};
