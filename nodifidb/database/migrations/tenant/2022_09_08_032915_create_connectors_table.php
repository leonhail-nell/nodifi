<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConnectorsTable extends Migration
{
    public function up()
    {
        Schema::create('connectors', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('owner_user_id')->nullable()->default(null);
            $table->unsignedBigInteger('connector_type_id')->nullable()->default(null);
            $table->boolean('active')->default(false);
            $table->text('settings')->nullable()->default(null);
            $table->timestamps();

            $table->foreign('owner_user_id')->references('id')->on('users');
            $table->foreign('connector_type_id')->references('id')->on('connector_types');
        });
    }
}
