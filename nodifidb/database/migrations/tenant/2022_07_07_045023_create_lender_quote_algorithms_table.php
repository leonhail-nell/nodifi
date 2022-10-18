<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLenderQuoteAlgorithmsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lender_quote_algorithms', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('lender_id');
            $table->string('slug', 255)->unique();
            $table->timestamps();
            
            $table->foreign('lender_id')->references('id')->on('lenders');
        });
    }

}
