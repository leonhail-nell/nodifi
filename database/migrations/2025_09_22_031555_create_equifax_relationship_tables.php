<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('equifax_reports_people', function (Blueprint $table) {
            $table->unsignedBigInteger('equifax_report_id');
            $table->unsignedBigInteger('person_id');
            $table->timestampsTz();

            $table
                ->foreign('equifax_report_id')
                ->references('id')
                ->on('equifax_reports')
                ->onDelete('cascade');

            $table
                ->foreign('person_id')
                ->references('id')
                ->on('people')
                ->onDelete('cascade');

            $table->primary(['equifax_report_id', 'person_id']);
        });

        Schema::create('equifax_reports_businesses', function (Blueprint $table) {
            $table->unsignedBigInteger('equifax_report_id');
            $table->unsignedBigInteger('business_id');
            $table->timestampsTz();

            $table
                ->foreign('equifax_report_id')
                ->references('id')
                ->on('equifax_reports')
                ->onDelete('cascade');

            $table
                ->foreign('business_id')
                ->references('id')
                ->on('businesses')
                ->onDelete('cascade');

            $table->primary(['equifax_report_id', 'business_id']);
        });

        Schema::create('equifax_reports_purchases', function (Blueprint $table) {
            $table->unsignedBigInteger('equifax_report_id');
            $table->unsignedBigInteger('purchase_id');
            $table->timestampsTz();

            $table
                ->foreign('equifax_report_id')
                ->references('id')
                ->on('equifax_reports')
                ->onDelete('cascade');

            $table
                ->foreign('purchase_id')
                ->references('id')
                ->on('purchases')
                ->onDelete('cascade');

            $table->primary(['equifax_report_id', 'purchase_id']);
        });
    }
};
