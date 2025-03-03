<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up()
    {
        Schema::create('afs_allowable_residuals', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('age');
            $table->string('program');
            $table->decimal('residual', 4, 2);
        });
    }
};
