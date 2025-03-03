<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up()
    {
        Schema::create('afs_goldclub_base_rates', function (Blueprint $table) {
            $table->increments('id');
            $table->string('row');
            $table->string('column');
            $table->decimal('rate', 4, 4);
        });
    }
};
