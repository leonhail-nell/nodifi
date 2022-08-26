<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCentralLendersTable extends Migration
{
    public function up()
    {
        Schema::create('lenders', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name')->unique();
            $table->string('logo')->nullable()->default(null);
            $table->text('categories')->nullable()->default(null);
            $table->text('applicant_types')->nullable()->default(null);
            $table->text('loan_types')->nullable()->default(null);
            $table->boolean('centrelink_only')->default(false);
            $table->datetime('active_from')->nullable()->default(null);
            $table->datetime('active_to')->nullable()->default(null);
            $table->timestamps();
        });
    }
}
