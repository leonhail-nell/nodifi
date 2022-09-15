<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConnectorTypesTable extends Migration
{
    public function up()
    {
        Schema::create('connector_types', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('slug')->nullable()->unique();
            $table->string('lender_quote_algorithm_slug')->index();
            $table->boolean('active')->default(false);
            $table->string('name');
            $table->text('description');
            $table->timestamps();
        });
    }
}
