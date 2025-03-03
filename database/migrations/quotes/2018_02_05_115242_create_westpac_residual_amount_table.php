<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up()
    {
        Schema::create('westpac_residuals_amount', function (Blueprint $table) {
            $table->increments('id');
            $table->string('category');
            $table->string('term');
            $table->string('amount');
            $table->timestamps();
        });
    }
};
