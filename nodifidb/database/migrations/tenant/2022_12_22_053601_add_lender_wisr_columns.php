<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLenderWisrColumns extends Migration
{
    public function up()
    {
        Schema::table('people', function (Blueprint $table) {
            $table->string('lender_wisr_bank_statement_preference')->nullable()->after('lender_pepper_is_planning_to_retire');
            $table->string('lender_wisr_illion_document')->nullable()->after('lender_wisr_bank_statement_preference');
            $table->boolean('lender_wisr_has_significant_plan')->default(false)->after('lender_wisr_illion_document');
            $table->boolean('lender_wisr_expense_increase_short_term')->default(false)->after('lender_wisr_has_significant_plan');
            $table->boolean('lender_wisr_expense_increase_long_term')->default(false)->after('lender_wisr_expense_increase_short_term');
            $table->boolean('lender_wisr_income_decrease_short_term')->default(false)->after('lender_wisr_expense_increase_long_term');
            $table->boolean('lender_wisr_income_decrease_long_term')->default(false)->after('lender_wisr_income_decrease_short_term');
        });

        Schema::table('incomes', function (Blueprint $table) {
            $table->string('lender_wisr_occupation')->nullable()->after('lender_pepper_industry');
            $table->string('lender_wisr_industry')->nullable()->after('lender_wisr_occupation');
        });

        Schema::table('liabilities', function (Blueprint $table) {
            $table->boolean('lender_wisr_close_account')->default(false)->after('to_be_paid_out');
        });

        Schema::table('expenses', function (Blueprint $table) {
            $table->decimal('lender_wisr_living_car_home_insurance', 10, 2)->nullable()->after('lender_pepper_living_description');
            $table->decimal('lender_wisr_living_car_motorbike_registration', 10, 2)->nullable()->after('lender_wisr_living_car_home_insurance');
            $table->decimal('lender_wisr_living_clothing', 10, 2)->nullable()->after('lender_wisr_living_car_motorbike_registration');
            $table->decimal('lender_wisr_living_council_rates', 10, 2)->nullable()->after('lender_wisr_living_clothing');
            $table->decimal('lender_wisr_living_entertainment', 10, 2)->nullable()->after('lender_wisr_living_council_rates');
            $table->decimal('lender_wisr_living_basic', 10, 2)->nullable()->after('lender_wisr_living_entertainment');
            $table->decimal('lender_wisr_living_household', 10, 2)->nullable()->after('lender_wisr_living_basic');
            $table->decimal('lender_wisr_living_health_insurance', 10, 2)->nullable()->after('lender_wisr_living_household');
            $table->decimal('lender_wisr_living_petrol_maintenance', 10, 2)->nullable()->after('lender_wisr_living_health_insurance');
            $table->decimal('lender_wisr_living_phone_internet', 10, 2)->nullable()->after('lender_wisr_living_petrol_maintenance');
            $table->decimal('lender_wisr_living_second_car_motorbike', 10, 2)->nullable()->after('lender_wisr_living_phone_internet');
            $table->decimal('lender_wisr_living_transportation_other', 10, 2)->nullable()->after('lender_wisr_living_second_car_motorbike');
            $table->decimal('lender_wisr_living_utilities', 10, 2)->nullable()->after('lender_wisr_living_transportation_other');
        });
    }
}
