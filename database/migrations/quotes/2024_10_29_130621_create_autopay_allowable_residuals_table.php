<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up()
    {
        Schema::create('autopay_allowable_residuals', function (Blueprint $table) {
            $table->increments('id');
            $table->string('years');
            $table->string('age');
            $table->decimal('rate', 4, 2);
        });
    }
};
