<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

return new class() extends Migration
{
    public function up()
    {
        Schema::create('metro_base_rates', function (Blueprint $table) {
            $table->increments('id');
            $table->string('category');
            $table->string('amount_financed_from');
            $table->string('amount_financed_to');
            $table->string('term')->default('');
            $table->float('rate');
            $table->timestamps();
        });
    }
};
