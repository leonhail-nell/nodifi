<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('calculations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('application_id');
            $table->string('application_type')->nullable();
            $table->string('loan_type')->nullable();
            $table->double('loan_amount')->nullable();
            $table->unsignedInteger('primary_applicant_id')->nullable();
            $table->string('primary_applicant_type')->nullable();
            $table->timestamps();

            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('calculations', function (Blueprint $table) {
            $table->dropForeign(['application_id']);
        });

        Schema::dropIfExists('calculations');
    }
};
