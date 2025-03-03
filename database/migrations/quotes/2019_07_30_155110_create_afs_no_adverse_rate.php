<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up()
    {
        Schema::create('afs_no_adverse_rates', function (Blueprint $table) {
            $table->increments('id');
            $table->string('category');
            $table->string('credit_score_range');
            $table->string('age');
            $table->string('row');
            $table->string('employment_type');
            $table->string('short_code');
        });
    }
};
