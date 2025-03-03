<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up()
    {
        Schema::create('afs_special_rates', function (Blueprint $table) {
            $table->increments('id');
            $table->string('category');
            $table->string('age');
            $table->string('program');
            $table->decimal('apr', 4, 2);
            $table->decimal('naf', 4, 2);
        });
    }
};
