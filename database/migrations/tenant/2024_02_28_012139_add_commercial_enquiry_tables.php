<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('businesses', function (Blueprint $table) {
            $table->after('lender', function (Blueprint $table) {
                $table->string('anzsic_code')->nullable();
                $table->string('website')->nullable();
                $table->text('notes')->nullable();
            });
        });

        Schema::table('people', function (Blueprint $table) {
            $table->string('commercial_role')->nullable()->after('proof_of_age_card_state');
        });

        Schema::create('commercial_enquiries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('application_id')->nullable()->default(null);
            $table->unsignedBigInteger('primary_bank_id')->nullable()->default(null);

            $table->text('initial_requirements')->nullable();
            $table->text('customer_background')->nullable();
            $table->text('business_strategy')->nullable();
            $table->integer('number_of_employees')->nullable();
            $table->integer('tenure_with_primary_bank')->nullable();
            $table->string('other_bank')->nullable();
            $table->text('other_lenders')->nullable();
            $table->string('ato_conduct')->nullable();
            $table->string('financial_conduct')->nullable();
            $table->datetimes();

            $table->foreign('application_id')->references('id')->on('applications')->cascadeOnUpdate();
            $table->foreign('primary_bank_id')->references('id')->on('lenders')->cascadeOnUpdate()->nullOnDelete();
        });

        Schema::create('commercial_enquiry_lender', function (Blueprint $table) {
            $table->unsignedBigInteger('lender_id');
            $table->unsignedBigInteger('commercial_enquiry_id');

            $table->foreign('commercial_enquiry_id')->references('id')->on('commercial_enquiries')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('lender_id')->references('id')->on('lenders')->cascadeOnUpdate()->cascadeOnDelete();
        });
    }
};
