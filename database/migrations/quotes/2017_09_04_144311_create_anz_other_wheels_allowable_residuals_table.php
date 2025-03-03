<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

return new class() extends Migration
{
    public function up()
    {
        Schema::create('anz_other_wheels_allowable_residuals', function (Blueprint $table) {
            $table->increments('id');
            $table->string('age');
            $table->string('term');
            $table->string('residual');
            $table->timestamps();
        });
    }
};
