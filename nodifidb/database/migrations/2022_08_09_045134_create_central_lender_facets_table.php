<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCentralLenderFacetsTable extends Migration
{
    public function up()
    {
        Schema::create('lender_facets', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('lender_id')->nullable();
            $table->string('applicant_type')->nullable()->default(null);
            $table->string('loan_type')->nullable()->default(null);
            $table->string('type')->nullable()->default(null)->index();
            $table->string('label')->nullable()->default(null);
            $table->text('summary')->nullable()->default(null);
            $table->timestamps();

            $table->foreign('lender_id')->references('id')->on('lenders')->onUpdate('cascade')->onDelete('cascade');
            $table->unique(['lender_id', 'applicant_type', 'loan_type', 'type']);
        });
    }
}
