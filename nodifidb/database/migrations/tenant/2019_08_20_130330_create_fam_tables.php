<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFamTables extends Migration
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

        Schema::create('roles', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('name')->nullable();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('organisation_id')->unsigned()->nullable();
            $table->string('username', 255)->unique();
            $table->string('email');
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password', 255)->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('role_user', function( Blueprint $table) {
            $table->string('role_id');
            $table->integer('user_id')->unsigned();
            // foreign keys
            $table->foreign('role_id')->references('id')->on('roles')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::create('organisations', function (Blueprint $table) {
            $table->integer('id')->primary();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('themes', function (Blueprint $table) {
            $table->integer('id')->primary();
            $table->integer('organisation_id')->nullable();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
            // foreign keys
            //$table->foreign('organisation_id')->references('id')->on('organisations')->onDelete('cascade');
        });

        Schema::create('groups', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name', 255);
            $table->string('slug', 255)->unique();
            $table->integer('active_theme_id')->nullable();

            // note: commented this since groups can't be created via API for now (FLEX1-2161)

            // $table->integer('created_by_user_id')->unsigned();

            $table->timestamps();

            // foreign keys

            // note: commented this since groups can't be created via API for now (FLEX1-2161)

            // $table->foreign('created_by_user_id')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::create('group_theme', function (Blueprint $table) {
            $table->integer('group_id')->unsigned();
            $table->integer('theme_id');
            // foreign keys
            $table->foreign('group_id')->references('id')->on('groups')->onDelete('cascade');
            $table->foreign('theme_id')->references('id')->on('themes')->onDelete('cascade');
        });

        Schema::create('group_user', function (Blueprint $table) {
            $table->integer('group_id')->unsigned();
            $table->integer('user_id')->unsigned();
            // foreign keys
            $table->foreign('group_id')->references('id')->on('groups')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::create('applications', function (Blueprint $table) {
            $table->increments('id');
            $table->string('guid', 64)->nullable();
            $table->integer('group_id')->unsigned();
            $table->integer('created_by_user_id')->unsigned()->nullable();
            $table->timestamps();

            $table->foreign('group_id')->references('id')->on('groups');
            $table->foreign('created_by_user_id')->references('id')->on('users');
        });

        Schema::create('liabilities', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('application_id');
            $table->string('kind_id', 30)->nullable();
            $table->double('amount_financed', 10)->nullable();
            $table->double('amount_owing', 10)->nullable();
            $table->double('credit_limit', 10)->nullable();
            $table->string('description_other')->nullable();
            $table->date('end_date')->nullable();
            $table->string('financial_institution', 255)->nullable();
            $table->double('interest_rate', 2)->nullable();
            $table->string('liability_description')->nullable();
            $table->string('loan_account_number', 30)->nullable();
            $table->string('mortgage_structure', 255)->nullable();
            $table->string('other_institution')->nullable();
            $table->string('to_be_paid_out', 20)->nullable();
            $table->timestamps();

            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade');
        });

        Schema::create('application_user', function (Blueprint $table) {
            $table->unsignedInteger('application_id');
            $table->integer('user_id')->unsigned();
            // foreign keys
            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::create('loans', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('application_id');
            $table->string('kind_id', 30)->nullable();
            $table->string('lead_purpose', 255)->nullable();
            $table->double('lead_loan_amount', 10)->nullable();
            $table->double('client_ideal_repayment', 10)->nullable();
            $table->string('requested_payment_frequency', 255)->nullable();
            $table->string('quoted_lender_selected', 100)->nullable();
            $table->integer('quoted_term_months')->nullable();
            $table->double('quoted_monthly_payments', 10)->nullable();
            $table->string('quoted_payment_terms', 50)->nullable();
            $table->double('quoted_naf', 10)->nullable();
            $table->double('quoted_balloon', 10)->nullable();
            $table->double('quoted_base_rate')->nullable();
            $table->double('quoted_customer_rate')->nullable();
            $table->double('quoted_broker_commission_inc_gst', 10)->nullable();
            $table->double('quoted_bank_fees', 10)->nullable();
            $table->double('quoted_broker_fee', 10)->nullable();
            $table->double('quoted_account_fee', 10)->nullable();
            $table->longText('submission_comments')->nullable();
            $table->string('sale_type', 255)->nullable();
            $table->double('sum_purchase_price', 16)->nullable();
            $table->string('bank_bsb_number', 255)->nullable();
            $table->string('bank_account_name', 255)->nullable();
            $table->string('bank_account_number', 255)->nullable();
            $table->string('personal_loan_reason', 255)->nullable();
            $table->timestamps();

            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade');
        });

        Schema::create('people', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('application_id');
            $table->string('kind_id', 30)->nullable();
            $table->string('first_name', 40)->nullable();
            $table->string('middle_name', 40)->nullable();
            $table->string('last_name', 40)->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('marital_status', 255)->nullable();
            $table->tinyInteger('number_of_dependants')->nullable();
            $table->string('age_of_dependants')->nullable();
            $table->string('mobile_phone')->nullable();
            $table->string('other_phone')->nullable();
            $table->string('email')->nullable();
            $table->string('primary_country_of_citizenship', 255)->nullable();
            $table->string('secondary_country_of_citizenship', 255)->nullable();
            $table->date('visa_expiry_date')->nullable();
            $table->string('previous_bankrupt', 20)->nullable();
            $table->string('bankruptcy_status', 255)->nullable();
            $table->date('bankruptcy_declared_date')->nullable();
            $table->date('bankruptcy_discharge_date')->nullable();
            $table->string('medicare_number', 20)->nullable();
            $table->string('drivers_licence_number', 20)->nullable();
            $table->string('drivers_licence_state', 255)->nullable();
            $table->string('drivers_licence_card_number', 50)->nullable();
            $table->date('drivers_licence_expiry')->nullable();
            $table->string('passport_number', 100)->nullable();
            $table->date('passport_expiry')->nullable();
            $table->string('gender')->nullable();
            $table->string('credit_status', 255)->nullable();
            $table->timestamps();

            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade');
        });

        Schema::create('businesses', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('application_id');
            $table->string('kind_id', 30)->nullable();
            $table->string('business_legal_name')->nullable();
            $table->string('abn_number', 30)->nullable();
            $table->string('acn_number', 30)->nullable();
            $table->string('business_phone_number')->nullable();
            $table->string('registered_business_name')->nullable();
            $table->string('nature_of_business', 80)->nullable();
            $table->date('date_registered_abn')->nullable();
            $table->date('date_registered_gst')->nullable();
            $table->string('gst_registered', 20)->nullable();
            $table->string('deposit_available', 20)->nullable();
            $table->string('last_tax_return_available', 20)->nullable();
            $table->string('cash_flow_forecast_available', 20)->nullable();
            $table->timestamps();

            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade');
        });

        Schema::create('references', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('application_id');
            $table->string('kind_id', 30)->nullable();
            $table->integer('address_id')->nullable();
            $table->string('name', 128)->nullable();
            $table->string('business_name', 128)->nullable();
            $table->string('email', 255)->nullable();
            $table->string('is_business', 20)->nullable();
            $table->string('phone')->nullable();
            $table->date('date')->nullable();
            $table->string('relationship', 255)->nullable();
            $table->timestamps();

            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade');
        });

        Schema::create('purchases', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('application_id');
            $table->string('kind_id', 30)->nullable();
            $table->double('purchase_price', 7)->nullable();
            $table->double('cash_deposit', 7)->nullable();
            $table->double('trade_in_amount', 16)->nullable();
            $table->string('trade_in_description')->nullable();
            $table->double('payout_amount', 10)->nullable();
            $table->string('payout_to', 10)->nullable();
            $table->double('required_loan_amount', 10)->nullable();
            $table->string('description')->nullable();
            $table->string('condition', 255)->nullable();
            $table->integer('year_of_manufacture')->nullable();
            $table->string('make')->nullable();
            $table->string('model', 200)->nullable();
            $table->string('variant', 128)->nullable();
            $table->string('vin', 17)->nullable();
            $table->string('hin', 14)->nullable();
            $table->string('serial_number', 50)->nullable();
            $table->string('engine_number', 50)->nullable();
            $table->string('registration_number', 20)->nullable();
            $table->string('registration_state', 255)->nullable();
            $table->string('nvic', 20)->nullable();
            $table->string('transmission', 15)->nullable();
            $table->string('fuel_type', 100)->nullable();
            $table->string('body_type', 30)->nullable();
            $table->string('colour', 10)->nullable();
            $table->integer('odometer')->nullable();
            $table->integer('hours')->nullable();
            $table->double('trade_low', 7)->nullable();
            $table->double('trade_value', 7)->nullable();
            $table->double('retail_value', 7)->nullable();
            $table->double('vehicle_rrp', 7)->nullable();
            $table->double('dealer_retail', 7)->nullable();
            $table->string('vendor_known', 20)->nullable();
            $table->string('vendor_name', 20)->nullable();
            $table->string('vendor_phone', 20)->nullable();
            $table->timestamps();

            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade');
        });

        Schema::create('incomes', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('application_id');
            $table->string('kind_id', 30)->nullable();
            $table->integer('address_id')->nullable();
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
            $table->string('employment_job_status', 255)->nullable();
            $table->string('employment_on_probation', 20)->nullable();
            $table->date('end_date')->nullable();
            $table->double('gross_annual_income', 10)->nullable();
            $table->string('income_additional_comments')->nullable();
            $table->string('income_period', 255)->nullable();
            $table->string('income_situation', 255)->nullable();
            $table->string('income_verification_method', 255)->nullable();
            $table->double('investment_income', 10)->nullable();
            $table->string('job_title', 120)->nullable();
            $table->string('nature_of_business', 128)->nullable();
            $table->double('net_income', 10)->nullable();
            $table->double('net_monthly_amount', 10)->nullable();
            $table->double('net_standard_pay', 10)->nullable();
            $table->string('no_income_reason', 255)->nullable();
            $table->string('other_benefit_description')->nullable();
            $table->double('overtime_pay_monthly_net', 7)->nullable();
            $table->double('profit_before_tax_annual', 10)->nullable();
            $table->string('reporting_period', 255)->nullable();
            $table->double('revenue', 10)->nullable();
            $table->string('same_industry', 20)->nullable();
            $table->date('self_employed_date_registered_abn')->nullable();
            $table->date('self_employed_date_registered_gst')->nullable();
            $table->string('self_employed_gst_registered', 255)->nullable();
            $table->date('start_date')->nullable();
            $table->integer('estimated_term_in_months')->nullable();
            $table->integer('estimated_gap_before_in_weeks')->nullable();
            $table->double('work_allowance_net_monthly', 7)->nullable();
            $table->timestamps();

            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade');
        });

        Schema::create('expenses', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('application_id');
            $table->string('kind_id', 30)->nullable();
            $table->string('expense_group', 255)->nullable();
            $table->double('payment_amount', 10)->nullable();
            $table->string('payment_frequency', 255)->nullable();
            $table->string('financial_institution', 255)->nullable();
            $table->string('other_institution')->nullable();
            $table->string('to_be_paid_out', 20)->nullable();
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

            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade');
        });

        Schema::create('assets', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('application_id');
            $table->string('kind_id', 30)->nullable();
            $table->integer('address_id')->nullable();
            $table->string('asset_description')->nullable();
            $table->double('asset_value', 10)->nullable();
            $table->string('bank_account_name')->nullable();
            $table->string('bank_account_number', 18)->nullable();
            $table->string('bsb_number', 18)->nullable();
            $table->string('being_refinanced', 20)->nullable();
            $table->string('being_sold_traded', 20)->nullable();
            $table->string('covered_by_insurance', 20)->nullable();
            $table->string('description_other')->nullable();
            $table->string('financial_institution', 255)->nullable();
            $table->string('make')->nullable();
            $table->string('model', 100)->nullable();
            $table->string('other_institution')->nullable();
            $table->string('year_of_manufacture', 4)->nullable();
            $table->timestamps();

            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade');
        });

        Schema::create('boxes', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('application_id');
            $table->bigInteger('folder')->nullable();
            $table->string('token', 255)->nullable();
            $table->string('iframe_url', 255)->nullable();
            $table->timestamps();

            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade');
        });

        Schema::create('kinds', function (Blueprint $table) {
            $table->string('id', 30)->primary();
            $table->tinyInteger('active');
            $table->string('resource', 30)->nullable();
            $table->string('name')->nullable();
            $table->string('parent_kind_id', 30)->nullable();
            $table->timestamp('deactivated_at')->nullable();
            $table->timestamps();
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
            $table->timestamps();
        });

        Schema::create('addresses', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('application_id');
            $table->string('street_number', 40)->nullable();
            $table->string('street_name')->nullable();
            $table->string('street_type', 50)->nullable();
            $table->string('suburb', 80)->nullable();
            $table->string('state', 255)->nullable();
            $table->string('postcode', 20)->nullable();
            $table->string('country', 255)->nullable();
            $table->integer('location_id')->nullable();
            $table->timestamps();

            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade');
        });

        Schema::create('occupancies', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('application_id');
            $table->integer('address_id')->nullable();
            $table->integer('person_id')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('residential_situation', 255)->nullable();
            $table->string('occupancy_situation', 255)->nullable();
            $table->integer('estimated_term_in_months')->nullable();
            $table->timestamps();

            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade');
        });

        Schema::create('addressables', function (Blueprint $table) {
            $table->integer('address_id');
            $table->morphs('addressable');
        });

        Schema::create('incomeables', function (Blueprint $table) {
            $table->bigInteger('income_id')->nullable();
            $table->morphs('incomeable');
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

        // ! [FLEX1-569]
        // Schema::create('businessables', function (Blueprint $table) {
        //     $table->bigInteger('business_id')->nullable()->unsigned();
        //     $table->morphs('businessable');
        //     $table->bigInteger('role_id')->nullable();
        // });

        // Schema::create('personables', function (Blueprint $table) {
        //     $table->bigInteger('person_id')->nullable()->unsigned();
        //     $table->morphs('personable');
        //     $table->bigInteger('role_id')->nullable();
        // });

        // Schema::create('referenceables', function (Blueprint $table) {
        //     $table->bigInteger('reference_id')->nullable()->unsigned();
        //     $table->morphs('referenceable');
        //     $table->bigInteger('role_id')->nullable();
        // });

        Schema::create('application_permissions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('application_id');
            $table->unsignedInteger('user_id');
            $table->tinyInteger('create')->default(0);
            $table->tinyInteger('read')->default(0);
            $table->tinyInteger('update')->default(0);
            $table->tinyInteger('delete')->default(0);
            $table->timestamps();
            // foreign keys
            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::create('fields', function (Blueprint $table) {
            $table->string('id', 30)->primary();
            $table->tinyInteger('active');
            $table->string('resource');
            $table->string('name');
            $table->string('label');
            $table->timestamps();
        });

        // ! [FLEX1-569]
        // Schema::create('approles', function (Blueprint $table) {
        //     $table->increments('id');
        //     $table->string('name')->nullable();
        //     $table->timestamps();
        // });

        Schema::create('parts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->smallInteger('priority')->nullable();
            $table->unsignedInteger('application_id')->nullable();
            $table->string('kind_id', 30)->nullable();
            $table->integer('parent_partable_id')->nullable();
            $table->string('parent_partable_type', 255)->nullable();
            $table->integer('child_partable_id')->nullable();
            $table->string('child_partable_type', 255)->nullable();
            $table->timestamps();

            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade');
            // $table->foreign('kind_id')->references('id')->on('kinds');
        });

        Schema::create('validation_rules', function (Blueprint $table) {
            $table->string('id', 30)->primary();
            $table->string('field_id', 30)->nullable();
            $table->tinyInteger('active');
            $table->string('resource');
            $table->tinyInteger('strict');
            $table->string('level');
            $table->string('name')->nullable();
            $table->string('value')->nullable();
            $table->string('validator');
            $table->json('data');
            $table->timestamps();
        });

        Schema::create('validations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('field_id', 30)->nullable();
            $table->string('validatable_type')->nullable();
            $table->integer('validatable_id')->nullable();
            $table->unsignedInteger('application_id')->unsigned()->nullable();
            $table->string('validation_rule_id', 30)->nullable();
            $table->string('rule_resource');
            $table->string('rule_name')->nullable();
            $table->string('rule_level');
            $table->string('status');
            $table->boolean('passed');
            $table->string('message');
            $table->timestamps();

            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade');
            $table->foreign('validation_rule_id')->references('id')->on('validation_rules')->onDelete('cascade');
        });

        Schema::create('event_logs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('user_id')->nullable();
            $table->string('event');
            $table->string('ip');
            $table->timestamps();
        });

        Schema::create('permissions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('resource', 50);
            $table->string('action', 20);
            $table->string('level', 20);
            $table->timestamps();
        });

        Schema::create('permission_role', function (Blueprint $table) {
            $table->string('role_id');
            $table->string('permission_id');

            // foreign keys
            $table->foreign('role_id')->references('id')->on('roles')->onDelete('cascade');
            $table->foreign('permission_id')->references('id')->on('permissions')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $this->dropForeignKeys();

        // many to many tables
        Schema::dropIfExists('application_permissions');
        Schema::dropIfExists('application_user');
        Schema::dropIfExists('group_user');
        Schema::dropIfExists('role_user');
        Schema::dropIfExists('permission_role');

        // polymorphic tables
        Schema::dropIfExists('addressables');
        Schema::dropIfExists('assetables');
        Schema::dropIfExists('liabilityables');
        Schema::dropIfExists('expenseables');
        Schema::dropIfExists('incomeables');
        Schema::dropIfExists('referenceables');

        Schema::dropIfExists('addresses');
        Schema::dropIfExists('occupancies');
        Schema::dropIfExists('visas');
        Schema::dropIfExists('locations');
        Schema::dropIfExists('kinds');
        Schema::dropIfExists('boxes');
        Schema::dropIfExists('assets');
        Schema::dropIfExists('liabilities');
        Schema::dropIfExists('expenses');
        Schema::dropIfExists('incomes');
        Schema::dropIfExists('purchases');
        Schema::dropIfExists('references');
        // ! [FLEX1-569]
        // Schema::dropIfExists('businessables');
        // Schema::dropIfExists('businesses');
        // Schema::dropIfExists('personables');
        Schema::dropIfExists('people');
        Schema::dropIfExists('loans');
        Schema::dropIfExists('password_resets');
        // Schema::dropIfExists('approles'); // ! [FLEX1-569]

        Schema::dropIfExists('organisations');
        Schema::dropIfExists('themes');

        Schema::dropIfExists('applications');
        Schema::dropIfExists('roles');
        Schema::dropIfExists('users');

        Schema::dropIfExists('groups');

        Schema::dropIfExists('validation_rules');
        Schema::dropIfExists('validations');

        Schema::dropIfExists('event_logs');
        Schema::dropIfExists('events');
    }

    private function dropForeignKeys()
    {
        $this->dropApplicationId('liabilities');
        $this->dropApplicationId('loans');
        $this->dropApplicationId('people');
        $this->dropApplicationId('businesses');
        $this->dropApplicationId('references');
        $this->dropApplicationId('purchases');
        $this->dropApplicationId('incomes');
        $this->dropApplicationId('expenses');
        $this->dropApplicationId('assets');
        $this->dropApplicationId('boxes');
        $this->dropApplicationId('addresses');
        $this->dropApplicationId('occupancies');
        $this->dropApplicationId('parts');

        Schema::table('role_user', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropForeign(['user_id']);
        });

        // Schema::table('themes', function (Blueprint $table) {
        //     $table->dropForeign(['organisation_id']);
        // });

        Schema::table('group_user', function (Blueprint $table) {
            $table->dropForeign(['group_id']);
            $table->dropForeign(['user_id']);
        });

        Schema::table('groups', function (Blueprint $table) {
            $table->dropForeign(['created_by_user_id']);
            $table->dropForeign(['active_theme_id']);
        });

        Schema::table('applications', function (Blueprint $table) {
            $table->dropForeign(['group_id']);
            $table->dropForeign(['created_by_user_id']);
        });

        // Schema::table('parts', function (Blueprint $table) {
        //     $table->dropForeign(['application_id']);
        //     $table->dropForeign(['kind_id']);
        // });

        Schema::table('validations', function (Blueprint $table) {
            $table->dropForeign(['application_id']);
            $table->dropForeign(['validation_rule_id']);
        });

        Schema::table('permission_role', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropForeign(['permission_id']);
        });
    }

    private function dropApplicationId($resourceTable)
    {
        Schema::table($resourceTable, function (Blueprint $table) {
            $table->dropForeign(['application_id']);
        });
    }
}
