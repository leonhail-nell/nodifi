<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateValidationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('validations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('field_id')->unsigned()->nullable();
            $table->string('validatable_type')->nullable();
            $table->integer('validatable_id')->nullable();
            $table->integer('application_id')->unsigned()->nullable();
            $table->integer('validation_rule_id')->unsigned()->nullable();
            $table->string('rule_resource');
            $table->string('rule_name');
            $table->string('rule_level');
            $table->string('status');
            $table->boolean('passed');
            $table->string('message');
            $table->timestamps();

            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade');
            $table->foreign('validation_rule_id')->references('id')->on('validation_rules')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('validations', function (Blueprint $table) {
            $table->dropForeign('validations_application_id_foreign');
            $table->dropForeign('validations_validation_rule_id_foreign');
        });

        Schema::dropIfExists('validations');
    }
}
