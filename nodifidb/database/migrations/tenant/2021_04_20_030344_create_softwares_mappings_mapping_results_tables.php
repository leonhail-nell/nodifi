<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSoftwaresMappingsMappingResultsTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('softwares', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name')->nullable();
            $table->string('description')->nullable();
        });
        
        Schema::create('mappings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('software_id')->unsigned();
            $table->text('method')->nullable();
            $table->string('description')->nullable();
            $table->timestamps();
            
            // foreign keys
            $table->foreign('software_id')->references('id')->on('softwares')->onDelete('cascade');
        });
        
        Schema::create('mapping_results', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('application_id')->unsigned();
            $table->integer('mapping_id')->unsigned();
            $table->text('output')->nullable();
            $table->timestamps();
            
            // foreign keys
            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade');
            $table->foreign('mapping_id')->references('id')->on('mappings')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('mappings', function(Blueprint $table) {
            $table->dropForeign(['software_id']);
        });
        
        Schema::table('mapping_results', function(Blueprint $table) {
            $table->dropForeign(['application_id','mapping_id']);
        });
        
        Schema::dropIfExists('softwares');
        Schema::dropIfExists('mappings');
        Schema::dropIfExists('mapping_results');
    }
}
