<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

return new class() extends Migration
{
    public function up()
    {
        Schema::create('anz_edge_base_rates', function (Blueprint $table) {
            $table->increments('id');
            $table->string('category');
            $table->string('type');
            $table->string('condition');
            $table->string('condition_value');
            $table->string('ltv_condition');
            $table->string('base_rate');
            $table->timestamps();
        });
    }
};
