<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('application_quotes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('loan_calculator_id')->nullable()->default(null);
            $table->unsignedBigInteger('lender_comparison_id')->nullable()->default(null);
            $table->unsignedBigInteger('lender_id')->nullable()->default(null);
            $table->string('lender_other')->nullable()->default(null);
            $table->string('name');
            $table->text('notes')->nullable()->default(null);
            $table->timestamps();

            $table
                ->foreign('loan_calculator_id')
                ->references('id')
                ->on('calculators')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table
                ->foreign('lender_comparison_id')
                ->references('id')
                ->on('quote_settings')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table
                ->foreign('lender_id')
                ->references('id')
                ->on('lenders')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }
};
