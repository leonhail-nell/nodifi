<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up()
    {
        Schema::create('plenti_auto_mortgage_base_rates', function (Blueprint $table) {
            $table->increments('id');
            $table->string('tier');
            $table->string('vehicle_age');
            $table->decimal('rate', 4, 2);
            $table->string('category');
            $table->timestamps();
        });
    }
};
