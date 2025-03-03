<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up()
    {
        Schema::create('plenti_auto_mortgage_allowable_residuals', function (Blueprint $table) {
            $table->increments('id');
            $table->string('type');
            $table->string('age');
            $table->decimal('residual', 4, 2);
            $table->timestamps();
        });
    }
};
