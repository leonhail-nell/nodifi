<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCentralLenderContactsTable extends Migration
{
    public function up()
    {
        Schema::create('lender_contacts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('lender_id')->nullable();
            $table->string('type');
            $table->string('name');
            $table->string('mobile');
            $table->string('email');
            $table->string('position')->nullable()->default(null);
            $table->string('state');
            $table->timestamps();

            $table->foreign('lender_id')->references('id')->on('lenders')->onUpdate('cascade')->onDelete('cascade');
            $table->unique(['email', 'type', 'state']);
        });
    }
}
