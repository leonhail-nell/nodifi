<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

return new class() extends Migration
{
    public function up()
    {
        Schema::create('quote_lenders', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('logo_class');
            $table->timestamps();
        });
    }
};
