<?php

declare(strict_types=1);

use App\Enums\CommercialLending\FacilityType;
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
        Schema::create('commercial_scenario_securities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('commercial_scenario_id');
            $table->unsignedBigInteger('commercial_scenario_entity_id');
            $table->unsignedBigInteger('business_id');
            $table->string('key');
            $table
                ->string('description')
                ->default('');
            $table->text('comments');
            $table->timestamps();
            $table->softDeletes();

            $table
                ->foreign('commercial_scenario_id')
                ->references('id')
                ->on('commercial_scenarios')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table
                ->foreign('commercial_scenario_entity_id', 'securities_entity')
                ->references('id')
                ->on('commercial_scenario_entities')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table
                ->foreign('business_id')
                ->references('id')
                ->on('businesses')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });

        Schema::create('commercial_scenario_facilities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('commercial_scenario_entity_id');
            $table->string('key');
            $table
                ->string('type')
                ->default(FacilityType::New->value);
            $table
                ->string('lender')
                ->default(LenderSlug::Other->value);
            $table
                ->string('product')
                ->nullable()
                ->default(Product::Other);
            $table
                ->double('existing_loan_amount')
                ->nullable()
                ->default(0.0);
            $table
                ->double('existing_loan_repayment')
                ->nullable()
                ->default(0.0);
            $table
                ->double('proposed_loan_amount')
                ->nullable()
                ->default(0.0);
            $table
                ->double('proposed_loan_repayment')
                ->nullable()
                ->default(0.0);
            $table
                ->double('amount_required')
                ->default(0.0);
            $table
                ->integer('term')
                ->default(LoanTerm::TERM_60_MONTHS);
            $table
                ->string('repayment_type')
                ->default(RepaymentType::InterestOnly->value);
            $table
                ->double('interest_rate')
                ->default(0.0);
            $table
                ->double('interest_rate_buffer')
                ->default(0.0);
            $table
                ->string('loan_reference')
                ->default('');
            $table
                ->string('use_of_funds')
                ->default('');
            $table
                ->boolean('has_manual_repayments_calculation')
                ->default(false);
            $table
                ->double('manual_actual_monthly_repayment')
                ->default(0.0);
            $table
                ->double('manual_actual_annual_repayment')
                ->default(0.0);
            $table
                ->double('manual_buffered_monthly_repayment')
                ->default(0.0);
            $table
                ->double('manual_buffered_annual_repayment')
                ->default(0.0);
            $table->timestamps();
            $table->softDeletes();

            $table
                ->foreign('commercial_scenario_entity_id', 'facilities_entity')
                ->references('id')
                ->on('commercial_scenario_entities')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });

        Schema::create('commercial_scenario_facilities_securities', function (Blueprint $table) {
            $table->unsignedBigInteger('commercial_scenario_facility_id');
            $table->unsignedBigInteger('commercial_scenario_security_id');

            $table
                ->foreign('commercial_scenario_facility_id', 'facilities_securities_facility')
                ->references('id')
                ->on('commercial_scenario_facilities')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table
                ->foreign('commercial_scenario_security_id', 'facilities_securities_security')
                ->references('id')
                ->on('commercial_scenario_securities')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });
    }
};
