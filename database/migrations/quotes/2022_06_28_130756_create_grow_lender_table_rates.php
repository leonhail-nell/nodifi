<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up()
    {
        Schema::create('grow_base_rates', function (Blueprint $table) {
            $table->increments('id');
            $table->string('category');
            $table->string('type')->nullable();
            $table->string('term');
            $table->decimal('rate', 4, 2);
        });
    }
};
