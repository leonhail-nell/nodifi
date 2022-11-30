<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHemServiceabilitiesTable extends Migration
{
    public function up()
    {
        Schema::create('hem_serviceabilities', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('lender_id');
            $table->unsignedBigInteger('hem_lender_family_situation_id');
            $table->unsignedBigInteger('hem_lender_scale_criteria_id');
            $table->decimal('applicable_hems')->default(0);
            $table->timestamps();

            $table->foreign('lender_id')->references('id')->on('lenders');
            $table->foreign('hem_lender_family_situation_id')->references('id')->on('hem_lender_family_situations');
            $table->foreign('hem_lender_scale_criteria_id')->references('id')->on('hem_lender_scale_criterias');
            $table->unique(['lender_id', 'hem_lender_family_situation_id', 'hem_lender_scale_criteria_id'], 'lender_family_scale_unique');
        });
    }
}
