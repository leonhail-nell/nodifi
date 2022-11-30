<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHemLenderScaleCriteriasTable extends Migration
{
    public function up()
    {
        Schema::create('hem_lender_scale_criterias', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('lender_id');
            $table->unsignedBigInteger('hem_scale_category_id');
            $table->json('criteria')->nullable();
            $table->timestamps();

            $table->foreign('lender_id')->references('id')->on('lenders');
            $table->foreign('hem_scale_category_id')->references('id')->on('hem_scale_categories');
        });
    }
}
