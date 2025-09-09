<?php

declare(strict_types=1);

use App\Enums\CommercialLending\Product;
use App\Enums\CommercialLending\RepaymentType;
use App\Enums\LenderSlug;
use App\Enums\LoanTerm;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('commercial_scenario_facilities', function (Blueprint $table) {
            $table
                ->string('proposed_lender')
                ->after('existing_lender')
                ->default(LenderSlug::Other->value);

            $table
                ->string('proposed_product')
                ->after('existing_product')
                ->nullable()
                ->default(Product::Other);

            $table
                ->double('proposed_amount_financed')
                ->after('existing_amount_financed')
                ->default(0.0);

            $table
                ->integer('proposed_term')
                ->after('existing_term')
                ->default(LoanTerm::TERM_60_MONTHS);

            $table
                ->string('proposed_repayment_type')
                ->after('existing_repayment_type')
                ->default(RepaymentType::InterestOnly->value);

            $table
                ->double('proposed_interest_rate')
                ->after('existing_interest_rate')
                ->default(0.0);

            $table
                ->double('proposed_interest_rate_buffer')
                ->after('existing_interest_rate_buffer')
                ->default(0.0);

            $table
                ->boolean('proposed_has_manual_repayments_calculation')
                ->after('existing_has_manual_repayments_calculation')
                ->default(false);

            $table
                ->double('proposed_manual_monthly_repayment')
                ->after('existing_manual_monthly_repayment')
                ->default(0.0);

            $table
                ->double('proposed_manual_annual_repayment')
                ->after('existing_manual_annual_repayment')
                ->default(0.0);

            $table
                ->double('proposed_manual_buffered_monthly_repayment')
                ->after('existing_manual_buffered_monthly_repayment')
                ->default(0.0);

            $table
                ->double('proposed_manual_buffered_annual_repayment')
                ->after('existing_manual_buffered_annual_repayment')
                ->default(0.0);
        });
    }
};
