<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up()
    {
        Schema::create('wisrauto_base_rates', function (Blueprint $table) {
            $table->increments('id');
            $table->string('category');
            $table->integer('comprehensive');
            $table->string('credit_score');
            $table->string('age');
            $table->decimal('rate', 4, 2);
            $table->timestamps();
        });
    }
};
