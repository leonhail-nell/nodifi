<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up()
    {
        Schema::create('latitude_base_rate', function (Blueprint $table) {
            $table->increments('id');
            $table->string('type');
            $table->string('term');
            $table->decimal('rate', 4, 2);
            $table->timestamps();
        });
    }
};
