<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHemLenderFamilySituationsTable extends Migration
{
    public function up()
    {
        Schema::create('hem_lender_family_situations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('lender_id');
            $table->unsignedBigInteger('hem_family_situation_id');
            $table->timestamps();

            $table->foreign('lender_id')->references('id')->on('lenders');
            $table->foreign('hem_family_situation_id')->references('id')->on('hem_family_situations');
            $table->unique(['lender_id', 'hem_family_situation_id'], 'lender_family_unique');
        });
    }
}
