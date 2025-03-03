<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

return new class() extends Migration
{
    public function up()
    {
        Schema::create('quote_lender_variables', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('quote_lender_id');
            $table->string('variable_name');
            $table->string('value');
            $table->timestamps();
        });
    }
};
