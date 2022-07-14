<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLenderSubmissionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lender_submissions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('application_id');
            $table->bigInteger('lender_id')->unsigned();
            $table->string('other_lender_name', 255)->nullable();
            $table->tinyInteger('active')->default(0)->nullable();
            $table->string('external_reference', 255)->nullable();
            $table->json('external_data')->nullable();
            $table->timestamps();
            
            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade');
            $table->foreign('lender_id')->references('id')->on('lenders');
        });
    }
}
