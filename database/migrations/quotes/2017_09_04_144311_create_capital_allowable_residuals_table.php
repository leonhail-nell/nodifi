<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

return new class() extends Migration
{
    public function up()
    {
        Schema::create('capital_allowable_residuals', function (Blueprint $table) {
            $table->increments('id');
            $table->string('type');
            $table->text('asset_age')->nullable();
            $table->string('term');
            $table->string('residual');
            $table->timestamps();
        });
    }
};
