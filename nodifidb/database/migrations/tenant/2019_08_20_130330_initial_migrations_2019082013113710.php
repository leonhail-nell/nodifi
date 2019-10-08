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
      $table->string('email',255)->nullable();
      $table->string('token',255)->nullable();
      $table->timestamp('created_at')->nullable();
    });
    
    Schema::create('users', function (Blueprint $table) {
      $table->increments('id');
      $table->string('name',255)->nullable();
      $table->string('email')->unique();
      $table->timestamp('email_verified_at')->nullable();
      $table->string('password',255)->nullable();
      $table->rememberToken();
      $table->timestamps();
    });
    
    Schema::create('liabilities', function (Blueprint $table) {
      $table->increments('id');
      $table->integer('application_id')->nullable();
      $table->integer('type_id')->nullable();
      $table->decimal('amount_financed',10)->nullable();
      $table->decimal('amount_owing',10)->nullable();
      $table->decimal('credit_limit',10)->nullable();
      $table->string('description_other')->nullable();
      $table->date('end_date')->nullable();
      $table->integer('financial_institution_pvid')->nullable();
      $table->decimal('interest_rate',2)->nullable();
      $table->string('liability_description')->nullable();
      $table->string('loan_account_number',30)->nullable();
      $table->integer('mortgage_structure_pvid')->nullable();
      $table->string('other_institution')->nullable();
      $table->integer('to_be_paid_out_pvid')->nullable();
      $table->timestamps();
    });
    
    Schema::create('applications', function (Blueprint $table) {
      $table->increments('id');
      $table->string('guid',64)->nullable();
      $table->bigInteger('user_id')->nullable();
      $table->timestamps();
    });
    
    Schema::create('loans', function (Blueprint $table) {
      $table->increments('id');
      $table->integer('application_id')->nullable();
      $table->integer('type_id')->nullable();
      $table->integer('lead_purpose_pvid')->nullable();
      $table->decimal('lead_loan_amount',10)->nullable();
      $table->decimal('client_ideal_repayment',10)->nullable();
      $table->integer('requested_payment_frequency_pvid')->nullable();
      $table->string('quoted_lender_selection',100)->nullable();
      $table->integer('quoted_term_months_pvid')->nullable();
      $table->decimal('quoted_monthly_payments',10)->nullable();
      $table->string('quoted_payment_terms',50)->nullable();
      $table->decimal('quoted_naf',10)->nullable();
      $table->decimal('quoted_balloon',10)->nullable();
      $table->integer('quoted_base_rate')->nullable();
      $table->integer('quoted_customer_rate')->nullable();
      $table->decimal('quoted_broker_commission_inc_gst',10)->nullable();
      $table->decimal('quoted_bank_fees',10)->nullable();
      $table->decimal('quoted_broker_fee',10)->nullable();
      $table->decimal('quoted_account_fee',10)->nullable();
      $table->longText('submission_comments')->nullable();
      $table->integer('sale_type_pvid')->nullable();
      $table->decimal('sum_purchase_price',16)->nullable();
      $table->timestamps();
    });
    
    Schema::create('people', function (Blueprint $table) {
      $table->increments('id');
      $table->integer('application_id')->nullable();
      $table->integer('type_id')->nullable();
      $table->string('first_name',40)->nullable();
      $table->string('last_name',40)->nullable();
      $table->date('date_of_birth')->nullable();
      $table->integer('marital_status_pvid')->nullable();
      $table->tinyInteger('number_of_dependants')->nullable();
      $table->string('age_of_dependants')->nullable();
      $table->string('mobile_phone')->nullable();
      $table->string('other_phone')->nullable();
      $table->string('email')->nullable();
      $table->integer('primary_country_of_citizenship_pvid')->nullable();
      $table->integer('secondary_country_of_citizenship_pvid')->nullable();
      $table->integer('visa_sub_class_id')->nullable();
      $table->date('visa_expiry_date')->nullable();
      $table->integer('previous_bankrupt_pvid')->nullable();
      $table->integer('bankruptcy_status_pvid')->nullable();
      $table->date('bankruptcy_declared_date')->nullable();
      $table->date('bankruptcy_discharge_date')->nullable();
      $table->string('medicare_number',20)->nullable();
      $table->string('drivers_licence_number',20)->nullable();
      $table->integer('drivers_licence_state_pvid')->nullable();
      $table->string('drivers_licence_card_number',50)->nullable();
      $table->date('drivers_licence_expiry')->nullable();
      $table->string('passport_number',100)->nullable();
      $table->date('passport_expiry')->nullable();
      $table->integer('gender')->nullable();
      $table->integer('credit_status_pvid')->nullable();
      $table->timestamps();
    });
    
    Schema::create('businesses', function (Blueprint $table) {
      $table->increments('id');
      $table->integer('application_id')->nullable();
      $table->integer('type_id')->nullable();
      $table->string('business_legal_name')->nullable();
      $table->string('abn_number',30)->nullable();
      $table->string('acn_number',30)->nullable();
      $table->string('business_phone_number')->nullable();
      $table->string('registered_business_name')->nullable();
      $table->string('nature_of_business',80)->nullable();
      $table->date('date_registered_abn')->nullable();
      $table->date('date_registered_gst')->nullable();
      $table->integer('gst_registered_pvid')->nullable();
      $table->integer('deposit_available_pvid')->nullable();
      $table->integer('last_tax_return_available_pvid')->nullable();
      $table->integer('cash_flow_forecast_available_pvid')->nullable();
      $table->timestamps();
    });
    
    Schema::create('references', function (Blueprint $table) {
      $table->increments('id');
      $table->integer('application_id')->nullable();
      $table->integer('type_id')->nullable();
      $table->string('first_name',40)->nullable();
      $table->string('last_name',40)->nullable();
      /*
      * More fields to be added. TBA.
      */
      $table->timestamps();
    });
    
    Schema::create('purchases', function (Blueprint $table) {
      $table->increments('id');
      $table->integer('application_id')->nullable();
      $table->integer('type_id')->nullable();
      $table->decimal('purchase_price',7)->nullable();
      $table->decimal('cash_deposit',7)->nullable();
      $table->decimal('trade_in_amount',16)->nullable();
      $table->string('trade_in_description')->nullable();
      $table->decimal('payout_amount',10)->nullable();
      $table->string('payout_to',10)->nullable();
      $table->decimal('required_loan_amount',10)->nullable();
      $table->string('description')->nullable();
      $table->integer('condition_pvid')->nullable();
      $table->integer('year_of_manufacture')->nullable();
      $table->string('make')->nullable();
      $table->string('model',200)->nullable();
      $table->string('variant',128)->nullable();
      $table->string('vin',17)->nullable();
      $table->string('hin',14)->nullable();
      $table->string('serial_number',50)->nullable();
      $table->string('engine_number',50)->nullable();
      $table->string('registration_number',20)->nullable();
      $table->integer('registration_state_pvid')->nullable();
      $table->string('nvic',20)->nullable();
      $table->string('transmission',15)->nullable();
      $table->string('fuel_type',100)->nullable();
      $table->string('body_type',30)->nullable();
      $table->string('colour',10)->nullable();
      $table->integer('odometer')->nullable();
      $table->integer('hours')->nullable();
      $table->timestamps();
    });
    
    Schema::create('incomes', function (Blueprint $table) {
      $table->increments('id');
      $table->integer('application_id')->nullable();
      $table->integer('type_id')->nullable();
      $table->integer('address_id')->nullable();
      $table->integer('lead_employment_type_pvid')->nullable();
      $table->integer('lead_income_type_pvid')->nullable();
      $table->string('abn',30)->nullable();
      $table->text('additional_notes')->nullable();
      $table->decimal('benefit_amount',10)->nullable();
      $table->decimal('bonus_monthly_net',7)->nullable();
      $table->string('business_name',128)->nullable();
      $table->decimal('commission_monthly_net',7)->nullable();
      $table->string('contact_person_direct_mobile')->nullable();
      $table->decimal('depreciation',10)->nullable();
      $table->string('employer_name',128)->nullable();
      $table->string('employment_contact_person',128)->nullable();
      $table->integer('employment_job_status_pvid')->nullable();
      $table->integer('employment_on_probation_pvid')->nullable();
      $table->decimal('gross_annual_income',10)->nullable();
      $table->string('income_additional_comments')->nullable();
      $table->integer('income_period_pvid')->nullable();
      $table->decimal('investment_income',10)->nullable();
      $table->string('job_title',120)->nullable();
      $table->integer('lead_employment_situation_pvid')->nullable();
      $table->string('nature_of_business',128)->nullable();
      $table->decimal('net_income',10)->nullable();
      $table->decimal('net_monthly_amount',10)->nullable();
      $table->decimal('net_standard_pay',10)->nullable();
      $table->integer('no_income_reason_pvid')->nullable();
      $table->string('other_benefit_description')->nullable();
      $table->decimal('overtime_pay_monthly_net',7)->nullable();
      $table->decimal('profit_before_tax_annual',10)->nullable();
      $table->integer('reporting_period_pvid')->nullable();
      $table->decimal('revenue',10)->nullable();
      $table->integer('same_industry_pvid')->nullable();
      $table->date('self_employed_date_registered_abn')->nullable();
      $table->date('self_employed_date_registered_gst')->nullable();
      $table->integer('self_employed_gst_registered_pvid')->nullable();
      $table->decimal('work_allowance_net_monthly',7)->nullable();
      $table->timestamps();
    });
    
    Schema::create('expenses', function (Blueprint $table) {
      $table->increments('id');
      $table->integer('application_id')->nullable();
      $table->integer('type_id')->nullable();
      $table->integer('lead_expense_type_pvid')->nullable();
      $table->integer('expense_group_pvid')->nullable();
      $table->decimal('payment_amount',10)->nullable();
      $table->integer('payment_frequency_pvid')->nullable();
      $table->integer('financial_institution_pvid')->nullable();
      $table->string('other_institution')->nullable();
      $table->integer('to_be_paid_out_pvid')->nullable();
      $table->integer('address_id')->nullable();
      $table->decimal('living_food_and_clothing',7)->nullable();
      $table->decimal('living_transport',7)->nullable();
      $table->decimal('living_utilities_and_rates',7)->nullable();
      $table->decimal('living_lifestyle',7)->nullable();
      $table->decimal('living_tv_and_communications',7)->nullable();
      $table->decimal('living_child_care_fees',7)->nullable();
      $table->decimal('living_family_maintenance',7)->nullable();
      $table->decimal('living_insurance',7)->nullable();
      $table->decimal('living_education',7)->nullable();
      $table->decimal('living_other_living_expenses',7)->nullable();
      $table->timestamps();
    });
    
    Schema::create('assets', function (Blueprint $table) {
      $table->increments('id');
      $table->integer('application_id')->nullable();
      $table->integer('type_id')->nullable();
      $table->integer('address_id')->nullable();
      $table->string('asset_description')->nullable();
      $table->decimal('asset_value',10)->nullable();
      $table->string('bank_account_name')->nullable();
      $table->string('bank_account_number',18)->nullable();
      $table->string('bsb_number',18)->nullable();
      $table->integer('being_refinanced_pvid')->nullable();
      $table->integer('being_sold_traded_pvid')->nullable();
      $table->integer('covered_by_insurance_pvid')->nullable();
      $table->string('description_other')->nullable();
      $table->integer('financial_institution_pvid')->nullable();
      $table->string('make')->nullable();
      $table->string('model',100)->nullable();
      $table->string('other_institution')->nullable();
      $table->string('year_of_manufacture',4)->nullable();
      $table->timestamps();
    });
    
    Schema::create('boxes', function (Blueprint $table) {
      $table->increments('id');
      $table->integer('application_id')->nullable();
      $table->string('folder_id',20)->nullable();
      $table->integer('loan_id')->nullable();
      $table->timestamps();
    });
    
    Schema::create('links', function (Blueprint $table) {
      $table->integer('asset_id')->nullable()->unsigned();
      $table->integer('liability_id')->nullable()->unsigned();
      $table->integer('income_id')->nullable()->unsigned();
      $table->integer('expense_id')->nullable()->unsigned();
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
    
    Schema::create('app_objects', function (Blueprint $table) {
      $table->increments('id');
      $table->string('name')->nullable();
    });
    
    Schema::create('locations', function (Blueprint $table) {
      $table->increments('id');
      $table->string('name')->nullable();
      $table->string('postcode',5)->nullable();
      $table->string('locality')->nullable();
      $table->string('state_abr')->nullable();
      $table->string('country')->nullable();
      $table->timestamps();
    });
    
    Schema::create('visas', function (Blueprint $table) {
      $table->increments('id');
      $table->string('subclass',80)->nullable();
      $table->string('name')->nullable();
      $table->string('home_affairs_url')->nullable();
    });
    
    Schema::create('addresses', function (Blueprint $table) {
      $table->increments('id');
      $table->integer('application_id')->nullable();
      $table->string('street_number',40)->nullable();
      $table->string('street_name')->nullable();
      $table->string('street_type',50)->nullable();
      $table->string('suburb',80)->nullable();
      $table->integer('state_pvid')->nullable();
      $table->string('postcode',20)->nullable();
      $table->integer('country_pvid')->nullable();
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
      $table->integer('residential_situation_pvid')->nullable();
      $table->integer('situation_pvid')->nullable();
      $table->timestamps();
    });
    
    Schema::create('addressables', function (Blueprint $table) {
      $table->integer('address_id');
      $table->morphs('addressable');
      // dave note : pivot fields not needed for addresses anymore. Now stored on occupancies table
    //   $table->date('start_date')->nullable();
    //   $table->date('end_date')->nullable();
    //   $table->integer('residential_situation_pvid')->nullable();
    });
    
    Schema::create('incomeables', function (Blueprint $table) {
      $table->bigInteger('income_id')->nullable();
      $table->morphs('incomeable');
      $table->date('start_date')->nullable();
      $table->date('end_date')->nullable();
      $table->integer('situation_pvid')->nullable();
    });
    
    Schema::create('assetables', function (Blueprint $table) {
      $table->bigInteger('loan_id')->nullable()->unsigned();
      $table->morphs('assetable');
      $table->bigInteger('asset_id')->nullable();
    });
    
    Schema::create('liabilityables', function (Blueprint $table) {
      $table->bigInteger('loan_id')->nullable()->unsigned();
      $table->morphs('liabilityable');
      $table->bigInteger('liability_id')->nullable();
    });
    
    Schema::create('expenseables', function (Blueprint $table) {
      $table->bigInteger('loan_id')->nullable()->unsigned();
      $table->morphs('expenseable');
      $table->bigInteger('expense_id')->nullable();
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
    Schema::dropIfExists('address_pivots');
    Schema::dropIfExists('addresses');
    Schema::dropIfExists('occupancies');
    Schema::dropIfExists('visas');
    Schema::dropIfExists('locations');
    Schema::dropIfExists('app_objects');
    Schema::dropIfExists('types');
    Schema::dropIfExists('roles');
    Schema::dropIfExists('links');
    Schema::dropIfExists('boxes');
    Schema::dropIfExists('assets');
    Schema::dropIfExists('expenses');
    Schema::dropIfExists('incomes');
    Schema::dropIfExists('purchases');
    Schema::dropIfExists('businesses');
    Schema::dropIfExists('people');
    Schema::dropIfExists('loan');
    Schema::dropIfExists('applications');
    Schema::dropIfExists('liabilities');
    Schema::dropIfExists('users');
    Schema::dropIfExists('password_resets');
  }
}
