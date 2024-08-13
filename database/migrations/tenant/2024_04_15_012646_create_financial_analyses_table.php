<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('financial_analyses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('calculator_id');
            $table->json('profitability_charts')->nullable()->default(null);
            $table->text('profitability_comments')->nullable()->default(null);
            $table->json('cash_flow_charts')->nullable()->default(null);
            $table->text('cash_flow_comments')->nullable()->default(null);
            $table->json('funding_and_servicing_charts')->nullable()->default(null);
            $table->text('funding_and_servicing_comments')->nullable()->default(null);
            $table->text('business_value')->nullable()->default(null);
            $table->text('industry_analysis')->nullable()->default(null);
            $table->text('observations')->nullable()->default(null);
            $table->datetimes();

            $table->foreign('calculator_id')->references('id')->on('calculators')->cascadeOnUpdate()->cascadeOnDelete();
        });
    }
};
