<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up()
    {
        Schema::create('angle_base_rates', function (Blueprint $table) {
            $table->increments('id');
            $table->string('asset_category');
            $table->string('age');
            $table->string('rate');
            $table->timestamps();
        });
    }
};
