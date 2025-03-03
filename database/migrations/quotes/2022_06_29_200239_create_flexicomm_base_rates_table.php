<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up()
    {
        Schema::create('flexicomm_base_rates', function (Blueprint $table) {
            $table->increments('id');
            $table->string('category');
            $table->string('amount_financed_range');
            $table->decimal('rate', 4, 2);
        });
    }
};
