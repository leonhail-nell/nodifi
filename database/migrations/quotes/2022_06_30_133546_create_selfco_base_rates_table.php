<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up()
    {
        Schema::create('selfco_base_rates', function (Blueprint $table) {
            $table->increments('id');
            $table->string('category');
            $table->string('sub_category');
            $table->string('max_term');
            $table->string('max_lend');
            $table->decimal('rate', 4, 2);
        });

        Schema::create('selfco_age_chart', function (Blueprint $table) {
            $table->increments('id');
            $table->string('age');
            $table->string('term');
            $table->decimal('rate', 4, 2);
        });
    }
};
