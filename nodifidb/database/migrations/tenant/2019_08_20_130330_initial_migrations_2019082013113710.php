<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class InitialMigrations2019082013113710 extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        Schema::create('password_resets', function (Blueprint $table) {
            $table->string('email', 255)->nullable();
            $table->string('token', 255)->nullable();
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name', 255)->nullable();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password', 255)->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('liabilities', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('application_id')->nullable();
            $table->integer('type_id')->nullable();
            $table->double('amount_financed', 10)->nullable();
            $table->double('amount_owing', 10)->nullable();
            $table->double('credit_limit', 10)->nullable();
            $table->string('description_other')->nullable();
            $table->date('end_date')->nullable();
            $table->string('financial_institution', 255)->nullable()->comment('salesforce field => Financial Institution');
            $table->double('interest_rate', 2)->nullable();
            $table->string('liability_description')->nullable();
            $table->string('loan_account_number', 30)->nullable();
            $table->string('mortgage_structure', 255)->nullable()->comment('salesforce field => Mortgage Structure');
            $table->string('other_institution')->nullable();
            $table->string('to_be_paid_out', 20)->nullable()->comment('salesforce field => To Be Paid Out');
            $table->timestamps();
        });

        Schema::create('applications', function (Blueprint $table) {
            $table->increments('id');
            $table->string('guid', 64)->nullable();
            $table->bigInteger('user_id')->nullable();
            $table->timestamps();
        });

        Schema::create('loans', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('application_id')->nullable();
            $table->integer('type_id')->nullable();
            $table->string('lead_purpose', 255)->nullable()->comment('salesforce field => Lead Purpose');
            $table->double('lead_loan_amount', 10)->nullable();
            $table->double('client_ideal_repayment', 10)->nullable();
            $table->string('requested_payment_frequency', 255)->nullable()->comment('salesforce field => Requested Payment Frequency');
            $table->string('quoted_lender_selection', 100)->nullable();
            $table->string('quoted_term_months', 20)->nullable()->comment('salesforce field => Quoted Term');
            $table->double('quoted_monthly_payments', 10)->nullable();
            $table->string('quoted_payment_terms', 50)->nullable();
            $table->double('quoted_naf', 10)->nullable();
            $table->double('quoted_balloon', 10)->nullable();
            $table->integer('quoted_base_rate')->nullable();
            $table->integer('quoted_customer_rate')->nullable();
            $table->double('quoted_broker_commission_inc_gst', 10)->nullable();
            $table->double('quoted_bank_fees', 10)->nullable();
            $table->double('quoted_broker_fee', 10)->nullable();
            $table->double('quoted_account_fee', 10)->nullable();
            $table->longText('submission_comments')->nullable();
            $table->string('sale_type', 255)->nullable()->comment('salesforce field => Sale Type');
            $table->double('sum_purchase_price', 16)->nullable();
            $table->timestamps();
        });

        Schema::create('people', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('application_id')->nullable();
            $table->integer('type_id')->nullable();
            $table->string('first_name', 40)->nullable();
            $table->string('last_name', 40)->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('marital_status', 255)->nullable()->comment('salesforce field => Marital Status');
            $table->tinyInteger('number_of_dependants')->nullable();
            $table->string('age_of_dependants')->nullable();
            $table->string('mobile_phone')->nullable();
            $table->string('other_phone')->nullable();
            $table->string('email')->nullable();
            $table->string('primary_country_of_citizenship', 255)->nullable()->comment('salesforce field => Primary Country of Citizenship');
            $table->string('secondary_country_of_citizenship', 255)->nullable()->comment('salesforce field => Secondary Country of Citizenship');
            $table->integer('visa_sub_class_id')->nullable();
            $table->date('visa_expiry_date')->nullable();
            $table->string('previous_bankrupt', 20)->nullable()->comment('salesforce field => Previous Bankrupt');
            $table->string('bankruptcy_status', 255)->nullable()->comment('salesforce field => Bankruptcy Status');
            $table->date('bankruptcy_declared_date')->nullable();
            $table->date('bankruptcy_discharge_date')->nullable();
            $table->string('medicare_number', 20)->nullable();
            $table->string('drivers_licence_number', 20)->nullable();
            $table->string('drivers_licence_state', 255)->nullable()->comment('salesforce field => Drivers Licence State');
            $table->string('drivers_licence_card_number', 50)->nullable();
            $table->date('drivers_licence_expiry')->nullable();
            $table->string('passport_number', 100)->nullable();
            $table->date('passport_expiry')->nullable();
            $table->integer('gender')->nullable();
            $table->string('credit_status', 255)->nullable()->comment('salesforce field => Credit Status');
            $table->timestamps();
        });

        Schema::create('businesses', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('application_id')->nullable();
            $table->integer('type_id')->nullable();
            $table->string('business_legal_name')->nullable();
            $table->string('abn_number', 30)->nullable();
            $table->string('acn_number', 30)->nullable();
            $table->string('business_phone_number')->nullable();
            $table->string('registered_business_name')->nullable();
            $table->string('nature_of_business', 80)->nullable();
            $table->date('date_registered_abn')->nullable();
            $table->date('date_registered_gst')->nullable();
            $table->string('gst_registered', 255)->nullable()->comment('salesforce field => GST Registered');
            $table->string('deposit_available', 20)->nullable()->comment('salesforce field => Deposit Available?');
            $table->string('last_tax_return_available', 20)->nullable()->comment('salesforce field => Last Income Tax Return Available?');
            $table->string('cash_flow_forecast_available', 20)->nullable()->comment('salesforce field => Cash Flow Forecast Available?');
            $table->timestamps();
        });

        Schema::create('references', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('application_id')->nullable();
            $table->integer('type_id')->nullable();
            $table->integer('person_id')->nullable();
            $table->integer('address_id')->nullable();
            $table->string('business_name', 128)->nullable();
            $table->string('email', 255)->nullable();
            $table->string('is_business', 20)->nullable();
            $table->string('phone')->nullable();
            $table->date('date')->nullable();
            $table->string('relationship', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('purchases', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('application_id')->nullable();
            $table->integer('type_id')->nullable();
            $table->double('purchase_price', 7)->nullable();
            $table->double('cash_deposit', 7)->nullable();
            $table->double('trade_in_amount', 16)->nullable();
            $table->string('trade_in_description')->nullable();
            $table->double('payout_amount', 10)->nullable();
            $table->string('payout_to', 10)->nullable();
            $table->double('required_loan_amount', 10)->nullable();
            $table->string('description')->nullable();
            $table->string('condition', 20)->nullable()->comment('salesforce field => Condition');
            $table->integer('year_of_manufacture')->nullable();
            $table->string('make')->nullable();
            $table->string('model', 200)->nullable();
            $table->string('variant', 128)->nullable();
            $table->string('vin', 17)->nullable();
            $table->string('hin', 14)->nullable();
            $table->string('serial_number', 50)->nullable();
            $table->string('engine_number', 50)->nullable();
            $table->string('registration_number', 20)->nullable();
            $table->string('registration_state', 255)->nullable()->comment('salesforce field => Registration State');
            $table->string('nvic', 20)->nullable();
            $table->string('transmission', 15)->nullable();
            $table->string('fuel_type', 100)->nullable();
            $table->string('body_type', 30)->nullable();
            $table->string('colour', 10)->nullable();
            $table->integer('odometer')->nullable();
            $table->integer('hours')->nullable();
            $table->timestamps();
        });

        Schema::create('incomes', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('application_id')->nullable();
            $table->integer('type_id')->nullable();
            $table->integer('address_id')->nullable();
            $table->string('lead_employment_type', 255)->nullable()->comment('salesforce field => Lead Employment Type');
            $table->string('lead_income_type', 255)->nullable()->comment('salesforce field => Lead Income Type');
            $table->string('abn', 30)->nullable();
            $table->text('additional_notes')->nullable();
            $table->double('benefit_amount', 10)->nullable();
            $table->double('bonus_monthly_net', 7)->nullable();
            $table->string('business_name', 128)->nullable();
            $table->double('commission_monthly_net', 7)->nullable();
            $table->string('contact_person_direct_mobile')->nullable();
            $table->double('depreciation', 10)->nullable();
            $table->string('employer_name', 128)->nullable();
            $table->string('employment_contact_person', 128)->nullable();
            $table->string('employment_job_status', 255)->nullable()->comment('salesforce field => Employment Job Status');
            $table->string('employment_on_probation', 20)->nullable()->comment('salesforce field => Lead Income Type');
            $table->double('gross_annual_income', 10)->nullable();
            $table->string('income_additional_comments')->nullable();
            $table->string('income_period', 255)->nullable()->comment('salesforce field => Lead Income Type');
            $table->double('investment_income', 10)->nullable();
            $table->string('job_title', 120)->nullable();
            $table->string('lead_employment_situation', 255)->nullable()->comment('salesforce field => Lead Employment Situation');
            $table->string('nature_of_business', 128)->nullable();
            $table->double('net_income', 10)->nullable();
            $table->double('net_monthly_amount', 10)->nullable();
            $table->double('net_standard_pay', 10)->nullable();
            $table->string('no_income_reason', 255)->nullable()->comment('salesforce field => No Income Reason');
            $table->string('other_benefit_description')->nullable();
            $table->double('overtime_pay_monthly_net', 7)->nullable();
            $table->double('profit_before_tax_annual', 10)->nullable();
            $table->string('reporting_period', 255)->nullable()->comment('salesforce field => Reporting Period');
            $table->double('revenue', 10)->nullable();
            $table->string('same_industry', 20)->nullable()->comment('salesforce field => Same Industry?');
            $table->date('self_employed_date_registered_abn')->nullable();
            $table->date('self_employed_date_registered_gst')->nullable();
            $table->string('self_employed_gst_registered', 255)->nullable()->comment('salesforce field => Self-Employed GST Registered');
            $table->double('work_allowance_net_monthly', 7)->nullable();
            $table->timestamps();
        });

        Schema::create('expenses', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('application_id')->nullable();
            $table->integer('type_id')->nullable();
            $table->string('lead_expense_type', 255)->nullable()->comment('salesforce field => Lead Expense Type');
            $table->string('expense_group', 255)->nullable()->comment('salesforce field => Expense Group');
            $table->double('payment_amount', 10)->nullable();
            $table->string('payment_frequency', 255)->nullable()->comment('salesforce field => Payment Frequency');
            $table->string('financial_institution', 255)->nullable()->comment('salesforce field => Financial Institution');
            $table->string('other_institution')->nullable();
            $table->string('to_be_paid_out', 20)->nullable()->comment('salesforce field => To Be Paid Out');
            $table->integer('address_id')->nullable();
            $table->double('living_food_and_clothing', 7)->nullable();
            $table->double('living_transport', 7)->nullable();
            $table->double('living_utilities_and_rates', 7)->nullable();
            $table->double('living_lifestyle', 7)->nullable();
            $table->double('living_tv_and_communications', 7)->nullable();
            $table->double('living_child_care_fees', 7)->nullable();
            $table->double('living_family_maintenance', 7)->nullable();
            $table->double('living_insurance', 7)->nullable();
            $table->double('living_education', 7)->nullable();
            $table->double('living_other_living_expenses', 7)->nullable();
            $table->timestamps();
        });

        Schema::create('assets', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('application_id')->nullable();
            $table->integer('type_id')->nullable();
            $table->integer('address_id')->nullable();
            $table->string('asset_description')->nullable();
            $table->double('asset_value', 10)->nullable();
            $table->string('bank_account_name')->nullable();
            $table->string('bank_account_number', 18)->nullable();
            $table->string('bsb_number', 18)->nullable();
            $table->string('being_refinanced', 20)->nullable()->comment('salesforce field => Being Refinanced');
            $table->string('being_sold_traded', 20)->nullable()->comment('salesforce field => Being Sold/Traded');
            $table->string('covered_by_insurance', 20)->nullable()->comment('salesforce field => Covered by Insurance');
            $table->string('description_other')->nullable();
            $table->string('financial_institution', 255)->nullable()->comment('salesforce field => Financial Institution');
            $table->string('make')->nullable();
            $table->string('model', 100)->nullable();
            $table->string('other_institution')->nullable();
            $table->string('year_of_manufacture', 4)->nullable();
            $table->timestamps();
        });

        Schema::create('boxes', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('application_id')->nullable();
            $table->string('folder_id', 20)->nullable();
            $table->timestamps();
        });

        Schema::create('linkers', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('asset_id')->nullable()->unsigned();
            $table->integer('liability_id')->nullable()->unsigned();
            $table->integer('income_id')->nullable()->unsigned();
            $table->integer('expense_id')->nullable()->unsigned();
            $table->timestamps();
        });

        Schema::create('roles', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name')->nullable();
        });

        Schema::create('types', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name')->nullable();
            $table->integer('parent_type_id')->nullable();
            $table->integer('app_object_id')->nullable();
            $table->timestamps();
            $table->timestamp('deactivated_at')->nullable();
        });

        Schema::create('locations', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name')->nullable();
            $table->string('postcode', 5)->nullable();
            $table->string('locality')->nullable();
            $table->string('state_abr')->nullable();
            $table->string('country')->nullable();
            $table->timestamps();
        });

        Schema::create('visas', function (Blueprint $table) {
            $table->increments('id');
            $table->string('subclass', 80)->nullable();
            $table->string('name')->nullable();
            $table->string('home_affairs_url')->nullable();
        });

        Schema::create('addresses', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('application_id')->nullable();
            $table->string('street_number', 40)->nullable();
            $table->string('street_name')->nullable();
            $table->string('street_type', 50)->nullable();
            $table->string('suburb', 80)->nullable();
            $table->string('state', 255)->nullable()->comment('salesforce field => State');
            $table->string('postcode', 20)->nullable();
            $table->string('country', 255)->nullable()->comment('salesforce field => Country');
            $table->integer('location_id')->nullable();
            $table->timestamps();
        });

        Schema::create('occupancies', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('application_id')->nullable();
            $table->integer('address_id')->nullable();
            $table->integer('person_id')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('residential_situation', 255)->nullable()->comment('salesforce field => Residential Situation');
            $table->string('situation', 255)->nullable()->comment('salesforce field => (TBA)');
            $table->timestamps();
        });

        Schema::create('addressables', function (Blueprint $table) {
            $table->integer('address_id');
            $table->morphs('addressable');
        });

        Schema::create('incomeables', function (Blueprint $table) {
            $table->bigInteger('income_id')->nullable();
            $table->morphs('incomeable');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('situation', 255)->nullable()->comment('salesforce field => (TBA)');
        });

        Schema::create('assetables', function (Blueprint $table) {
            $table->bigInteger('asset_id')->nullable();
            $table->morphs('assetable');
        });

        Schema::create('liabilityables', function (Blueprint $table) {
            $table->bigInteger('liability_id')->nullable();
            $table->morphs('liabilityable');
        });

        Schema::create('expenseables', function (Blueprint $table) {
            $table->bigInteger('expense_id')->nullable();
            $table->morphs('expenseable');
        });

        Schema::create('businessables', function (Blueprint $table) {
            $table->bigInteger('business_id')->nullable()->unsigned();
            $table->morphs('businessable');
            $table->bigInteger('role_id')->nullable();
        });

        Schema::create('personables', function (Blueprint $table) {
            $table->bigInteger('person_id')->nullable()->unsigned();
            $table->morphs('personable');
            $table->bigInteger('role_id')->nullable();
        });

        Schema::create('referenceables', function (Blueprint $table) {
            $table->bigInteger('reference_id')->nullable()->unsigned();
            $table->morphs('referenceable');
            $table->bigInteger('role_id')->nullable();
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('addressables');
        Schema::dropIfExists('addresses');
        Schema::dropIfExists('occupancies');
        Schema::dropIfExists('visas');
        Schema::dropIfExists('locations');
        Schema::dropIfExists('types');
        Schema::dropIfExists('roles');
        Schema::dropIfExists('linkers');
        Schema::dropIfExists('boxes');
        Schema::dropIfExists('assetables');
        Schema::dropIfExists('assets');
        Schema::dropIfExists('liabilityables');
        Schema::dropIfExists('liabilities');
        Schema::dropIfExists('expenseables');
        Schema::dropIfExists('expenses');
        Schema::dropIfExists('incomeables');
        Schema::dropIfExists('incomes');
        Schema::dropIfExists('purchases');
        Schema::dropIfExists('referenceables');
        Schema::dropIfExists('references');
        Schema::dropIfExists('businessables');
        Schema::dropIfExists('businesses');
        Schema::dropIfExists('personables');
        Schema::dropIfExists('people');
        Schema::dropIfExists('loans');
        Schema::dropIfExists('applications');
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_resets');
    }
}
