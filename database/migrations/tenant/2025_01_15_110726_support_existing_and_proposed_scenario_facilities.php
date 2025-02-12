<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('commercial_scenario_facilities', function (Blueprint $table) {
            $table
                ->string('use_of_funds')
                ->after('type')
                ->change();

            $table
                ->renameColumn('lender', 'existing_lender')
                ->after('proposed_loan_repayment')
                ->change();

            $table
                ->renameColumn('product', 'existing_product')
                ->after('existing_lender')
                ->change();

            $table
                ->renameColumn('amount_required', 'existing_amount_financed')
                ->change();

            $table
                ->renameColumn('term', 'existing_term')
                ->change();

            $table
                ->renameColumn('repayment_type', 'existing_repayment_type')
                ->change();

            $table
                ->renameColumn('interest_rate', 'existing_interest_rate')
                ->change();

            $table
                ->renameColumn('interest_rate_buffer', 'existing_interest_rate_buffer')
                ->change();

            $table
                ->renameColumn('loan_reference', 'existing_loan_reference')
                ->change();

            $table
                ->renameColumn('has_manual_repayments_calculation', 'existing_has_manual_repayments_calculation')
                ->change();

            $table
                ->renameColumn('manual_actual_monthly_repayment', 'existing_manual_monthly_repayment')
                ->change();

            $table
                ->renameColumn('manual_actual_annual_repayment', 'existing_manual_annual_repayment')
                ->change();

            $table
                ->renameColumn('manual_buffered_monthly_repayment', 'existing_manual_buffered_monthly_repayment')
                ->change();

            $table
                ->renameColumn('manual_buffered_annual_repayment', 'existing_manual_buffered_annual_repayment')
                ->change();
        });
    }
};
