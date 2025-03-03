<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up()
    {
        Schema::create('pepper_residual_guidelines_commercial_assets', function (Blueprint $table) {
            $table->increments('id');
            $table->string('age');
            $table->string('term');
            $table->string('residual');
            $table->string('notes');
            $table->timestamps();
        });
    }
};
