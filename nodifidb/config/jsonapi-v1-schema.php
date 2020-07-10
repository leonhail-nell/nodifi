<?php

return [
    'addresses' => [
        'application_id' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'street_number' => [
            'type' => 'string',
            'validation' => ''
        ],
        'street_name' => [
            'type' => 'string',
            'validation' => ''
        ],
        'street_type' => [
            'type' => 'string',
            'validation' => ''
        ],
        'suburb' => [
            'type' => 'string',
            'validation' => ''
        ],
        'state' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'postcode' => [
            'type' => 'string',
            'validation' => ''
        ],
        'country' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'location_id' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'created_at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated_at' => [
            'type' => 'datetime',
            'validation' => ''
        ]
    ],
    'applications' => [
        'guid' => [
            'type' => 'string',
            'validation' => ''
        ],
        'group_id' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'user_id' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'created_at' => [
            'type' => 'date',
            'validation' => ''
        ],
        'updated_at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'approles' => [
        'name' => [
            'type' => 'string',
            'validation' => ''
        ],
        'created_at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated_at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'assets' => [
        'application_id' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'kind_id' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'address_id' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'asset_description' => [
            'type' => 'string',
            'validation' => ''
        ],
        'asset_value' => [
            'type' => 'double',
            'validation' => ''
        ],
        'bank_account_name' => [
            'type' => 'string',
            'validation' => ''
        ],
        'bank_account_number' => [
            'type' => 'string',
            'validation' => ''
        ],
        'bsb_number' => [
            'type' => 'string',
            'validation' => ''
        ],
        'being_refinanced' => [
            'type' => 'string',
            'validation' => ''
        ],
        'being_sold_traded' => [
            'type' => 'string',
            'validation' => ''
        ],
        'covered_by_insurance' => [
            'type' => 'string',
            'validation' => ''
        ],
        'description_other' => [
            'type' => 'string',
            'validation' => ''
        ],
        'financial_institution' => [
            'type' => 'string',
            'validation' => ''
        ],
        'make' => [
            'type' => 'string',
            'validation' => ''
        ],
        'model' => [
            'type' => 'string',
            'validation' => ''
        ],
        'other_institution' => [
            'type' => 'string',
            'validation' => ''
        ],
        'year_of_manufacture' => [
            'type' => 'string',
            'validation' => ''
        ],
        'created_at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated_at' => [
            'type' => 'datetime',
            'validation' => ''
        ]
    ],
    'boxes' => [
        'application_id' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'folder_id' => [
            'type' => 'string',
            'validation' => ''
        ],
        'created_at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated_at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'businesses' => [
        'application_id' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'kind_id' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'business_legal_name' => [
            'type' => 'string',
            'validation' => ''
        ],
        'abn_number' => [
            'type' => 'string',
            'validation' => ''
        ],
        'acn_number' => [
            'type' => 'string',
            'validation' => ''
        ],
        'business_phone_number' => [
            'type' => 'string',
            'validation' => ''
        ],
        'registered_business_name' => [
            'type' => 'string',
            'validation' => ''
        ],
        'nature_of_business' => [
            'type' => 'string',
            'validation' => ''
        ],
        'date_registered_abn' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'date_registered_gst' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'gst_registered' => [
            'type' => 'string',
            'validation' => ''
        ],
        'deposit_available' => [
            'type' => 'string',
            'validation' => ''
        ],
        'last_tax_return_available' => [
            'type' => 'string',
            'validation' => ''
        ],
        'cash_flow_forecast_available' => [
            'type' => 'string',
            'validation' => ''
        ],
        'created_at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated_at' => [
            'type' => 'datetime',
            'validation' => ''
        ]
    ],
    'expenses' => [
        'application_id' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'address_id' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'kind_id' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'lead_expense_type' => [
            'type' => 'string',
            'validation' => ''
        ],
        'expense_group' => [
            'type' => 'string',
            'validation' => ''
        ],
        'payment_amount' => [
            'type' => 'double',
            'validation' => ''
        ],
        'payment_frequency' => [
            'type' => 'string',
            'validation' => ''
        ],
        'financial_institution' => [
            'type' => 'string',
            'validation' => ''
        ],
        'other_institution' => [
            'type' => 'string',
            'validation' => ''
        ],
        'to_be_paid_out' => [
            'type' => 'string',
            'validation' => ''
        ],
        'living_food_and_clothing' => [
            'type' => 'double',
            'validation' => ''
        ],
        'living_transport' => [
            'type' => 'double',
            'validation' => ''
        ],
        'living_utilities_and_rates' => [
            'type' => 'double',
            'validation' => ''
        ],
        'living_lifestyle' => [
            'type' => 'double',
            'validation' => ''
        ],
        'living_tv_and_communications' => [
            'type' => 'double',
            'validation' => ''
        ],
        'living_child_care_fees' => [
            'type' => 'double',
            'validation' => ''
        ],
        'living_family_maintenance' => [
            'type' => 'double',
            'validation' => ''
        ],
        'living_insurance' => [
            'type' => 'double',
            'validation' => ''
        ],
        'living_education' => [
            'type' => 'double',
            'validation' => ''
        ],
        'living_other_living_expenses' => [
            'type' => 'double',
            'validation' => ''
        ],
        'created_at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated_at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'groups' => [
        'name' => [
            'type' => 'string',
            'validation' => ''
        ],
        'slug' => [
            'type' => 'string',
            'validation' => ''
        ],
        'created_by_user_id' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'created_at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated_at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'incomes' => [
        'application_id' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'kind_id' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'lead_employment_type' => [
            'type' => 'string',
            'validation' => ''
        ],
        'lead_income_type' => [
            'type' => 'string',
            'validation' => ''
        ],
        'abn' => [
            'type' => 'string',
            'validation' => ''
        ],
        'additional_notes' => [
            'type' => 'string',
            'validation' => ''
        ],
        'benefit_amount' => [
            'type' => 'double',
            'validation' => ''
        ],
        'bonus_monthly_net' => [
            'type' => 'double',
            'validation' => ''
        ],
        'business_address_id' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'business_name' => [
            'type' => 'string',
            'validation' => ''
        ],
        'commission_monthly_net' => [
            'type' => 'double',
            'validation' => ''
        ],
        'contact_person_direct_mobile' => [
            'type' => 'string',
            'validation' => ''
        ],
        'depreciation' => [
            'type' => 'double',
            'validation' => ''
        ],
        'employer_address_id' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'employer_name' => [
            'type' => 'string',
            'validation' => ''
        ],
        'employment_contact_person' => [
            'type' => 'string',
            'validation' => ''
        ],
        'employment_job_status' => [
            'type' => 'string',
            'validation' => ''
        ],
        'employment_on_probation' => [
            'type' => 'string',
            'validation' => ''
        ],
        'gross_annual_income' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'income_additional_comments' => [
            'type' => 'string',
            'validation' => ''
        ],
        'income_period' => [
            'type' => 'string',
            'validation' => ''
        ],
        'investment_income' => [
            'type' => 'double',
            'validation' => ''
        ],
        'investment_property_address_id' => [
            'type' => 'string',
            'validation' => ''
        ],
        'job_title' => [
            'type' => 'string',
            'validation' => ''
        ],
        'lead_employment_situation' => [
            'type' => 'string',
            'validation' => ''
        ],
        'nature_of_business' => [
            'type' => 'string',
            'validation' => ''
        ],
        'net_income' => [
            'type' => 'double',
            'validation' => ''
        ],
        'net_monthly_amount' => [
            'type' => 'double',
            'validation' => ''
        ],
        'net_standard_pay' => [
            'type' => 'double',
            'validation' => ''
        ],
        'no_income_reason' => [
            'type' => 'string',
            'validation' => ''
        ],
        'other_benefit_description' => [
            'type' => 'string',
            'validation' => ''
        ],
        'overtime_pay_monthly_net' => [
            'type' => 'double',
            'validation' => ''
        ],
        'profit_before_tax_annual' => [
            'type' => 'double',
            'validation' => ''
        ],
        'reporting_period' => [
            'type' => 'string',
            'validation' => ''
        ],
        'revenue' => [
            'type' => 'double',
            'validation' => ''
        ],
        'same_industry' => [
            'type' => 'string',
            'validation' => ''
        ],
        'self_employed_date_registered_abn' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'self_employed_date_registered_gst' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'self_employed_gst_registered' => [
            'type' => 'string',
            'validation' => ''
        ],
        'work_allowance_net_monthly' => [
            'type' => 'double',
            'validation' => ''
        ],
        'created_at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated_at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'liabilities' => [
        'application_id' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'kind_id' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'amount_financed' => [
            'type' => 'double',
            'validation' => ''
        ],
        'amount_owing' => [
            'type' => 'double',
            'validation' => ''
        ],
        'credit_limit' => [
            'type' => 'double',
            'validation' => ''
        ],
        'description_other' => [
            'type' => 'string',
            'validation' => ''
        ],
        'end_date' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'financial_institution' => [
            'type' => 'string',
            'validation' => ''
        ],
        'interest_rate' => [
            'type' => 'double',
            'validation' => ''
        ],
        'liability_description' => [
            'type' => 'string',
            'validation' => ''
        ],
        'loan_account_number' => [
            'type' => 'string',
            'validation' => ''
        ],
        'mortgage_structure' => [
            'type' => 'string',
            'validation' => ''
        ],
        'other_institution' => [
            'type' => 'string',
            'validation' => ''
        ],
        'to_be_paid_out' => [
            'type' => 'string',
            'validation' => ''
        ],
        'created_at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated_at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'loans' => [
        'application_id' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'kind_id' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'lead_purpose' => [
            'type' => 'string',
            'validation' => ''
        ],
        'lead_loan_amount' => [
            'type' => 'double',
            'validation' => ''
        ],
        'client_ideal_repayment' => [
            'type' => 'double',
            'validation' => ''
        ],
        'requested_payment_frequency' => [
            'type' => 'string',
            'validation' => ''
        ],
        'quoted_lender_selection' => [
            'type' => 'string',
            'validation' => ''
        ],
        'quoted_term_months' => [
            'type' => 'string',
            'validation' => ''
        ],
        'quoted_monthly_payments' => [
            'type' => 'double',
            'validation' => ''
        ],
        'quoted_payment_terms' => [
            'type' => 'string',
            'validation' => ''
        ],
        'quoted_naf' => [
            'type' => 'double',
            'validation' => ''
        ],
        'quoted_balloon' => [
            'type' => 'double',
            'validation' => ''
        ],
        'quoted_base_rate' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'quoted_customer_rate' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'quoted_broker_commission_inc_gst' => [
            'type' => 'double',
            'validation' => ''
        ],
        'quoted_bank_fees' => [
            'type' => 'double',
            'validation' => ''
        ],
        'quoted_broker_fee' => [
            'type' => 'double',
            'validation' => ''
        ],
        'quoted_account_fee' => [
            'type' => 'double',
            'validation' => ''
        ],
        'submission_comments' => [
            'type' => 'string',
            'validation' => ''
        ],
        'sale_type' => [
            'type' => 'string',
            'validation' => ''
        ],
        'sum_purchase_price' => [
            'type' => 'double',
            'validation' => ''
        ],
        'created_at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated_at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'locations' => [
        'name' => [
            'type' => 'string',
            'validation' => ''
        ],
        'postcode' => [
            'type' => 'string',
            'validation' => ''
        ],
        'locality' => [
            'type' => 'string',
            'validation' => ''
        ],
        'state_abr' => [
            'type' => 'string',
            'validation' => ''
        ],
        'country' => [
            'type' => 'string',
            'validation' => ''
        ],
        'created_at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated_at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'occupancies' => [
        'application_id' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'address_id' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'person_id' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'start_date' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'end_date' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'residential_situation' => [
            'type' => 'string',
            'validation' => ''
        ],
        'situation' => [
            'type' => 'string',
            'validation' => ''
        ],
        'created_at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated_at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'people' => [
        'application_id' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'kind_id' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'first_name' => [
            'type' => 'string',
            'validation' => ''
        ],
        'last_name' => [
            'type' => 'string',
            'validation' => ''
        ],
        'date_of_birth' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'marital_status' => [
            'type' => 'string',
            'validation' => ''
        ],
        'number_of_dependants' => [
            'type' => 'interger',
            'validation' => ''
        ],
        'age_of_dependants' => [
            'type' => 'string',
            'validation' => ''
        ],
        'mobile_phone' => [
            'type' => 'string',
            'validation' => ''
        ],
        'other_phone' => [
            'type' => 'string',
            'validation' => ''
        ],
        'email' => [
            'type' => 'string',
            'validation' => ''
        ],
        'primary_country_of_citizenship' => [
            'type' => 'string',
            'validation' => ''
        ],
        'secondary_country_of_citizenship' => [
            'type' => 'string',
            'validation' => ''
        ],
        'visa_sub_class_id' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'visa_expiry_date' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'previous_bankrupt' => [
            'type' => 'string',
            'validation' => ''
        ],
        'bankruptcy_status' => [
            'type' => 'string',
            'validation' => ''
        ],
        'bankruptcy_declared_date' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'bankruptcy_discharge_date' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'medicare_number' => [
            'type' => 'string',
            'validation' => ''
        ],
        'drivers_licence_number' => [
            'type' => 'string',
            'validation' => ''
        ],
        'drivers_licence_state' => [
            'type' => 'string',
            'validation' => ''
        ],
        'drivers_licence_card_number' => [
            'type' => 'string',
            'validation' => ''
        ],
        'drivers_licence_expiry' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'passport_number' => [
            'type' => 'string',
            'validation' => ''
        ],
        'passport_expiry' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'gender' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'credit_status' => [
            'type' => 'string',
            'validation' => ''
        ],
        'created_at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated_at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'purchases' => [
        'application_id' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'kind_id' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'purchase_price' => [
            'type' => 'double',
            'validation' => ''
        ],
        'cash_deposit' => [
            'type' => 'double',
            'validation' => ''
        ],
        'trade_in_amount' => [
            'type' => 'double',
            'validation' => ''
        ],
        'trade_in_description' => [
            'type' => 'string',
            'validation' => ''
        ],
        'payout_amount' => [
            'type' => 'double',
            'validation' => ''
        ],
        'payout_to' => [
            'type' => 'string',
            'validation' => ''
        ],
        'required_loan_amount' => [
            'type' => 'double',
            'validation' => ''
        ],
        'description' => [
            'type' => 'string',
            'validation' => ''
        ],
        'condition' => [
            'type' => 'string',
            'validation' => ''
        ],
        'year_of_manufacture' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'make' => [
            'type' => 'string',
            'validation' => ''
        ],
        'model' => [
            'type' => 'string',
            'validation' => ''
        ],
        'variant' => [
            'type' => 'string',
            'validation' => ''
        ],
        'vin' => [
            'type' => 'string',
            'validation' => ''
        ],
        'hin' => [
            'type' => 'string',
            'validation' => ''
        ],
        'serial_number' => [
            'type' => 'string',
            'validation' => ''
        ],
        'engine_number' => [
            'type' => 'string',
            'validation' => ''
        ],
        'registration_number' => [
            'type' => 'string',
            'validation' => ''
        ],
        'registration_state' => [
            'type' => 'string',
            'validation' => ''
        ],
        'nvic' => [
            'type' => 'string',
            'validation' => ''
        ],
        'transmission' => [
            'type' => 'string',
            'validation' => ''
        ],
        'fuel_type' => [
            'type' => 'string',
            'validation' => ''
        ],
        'body_type' => [
            'type' => 'string',
            'validation' => ''
        ],
        'colour' => [
            'type' => 'string',
            'validation' => ''
        ],
        'odometer' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'hours' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'created_at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated_at' => [
            'type' => 'datetime',
            'validation' => ''
        ]
    ],
    'references' => [
        'application_id' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'kind_id' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'person_id' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'address_id' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'business_name' => [
            'type' => 'string',
            'validation' => ''
        ],
        'email' => [
            'type' => 'string',
            'validation' => ''
        ],
        'is_business' => [
            'type' => 'string',
            'validation' => ''
        ],
        'business_name' => [
            'type' => 'string',
            'validation' => ''
        ],
        'phone' => [
            'type' => 'string',
            'validation' => ''
        ],
        'date' => [
            'type' => 'date',
            'validation' => ''
        ],
        'relationship' => [
            'type' => 'string',
            'validation' => ''
        ],
        'created_at' => [
            'type' => 'datetime',
            'validation' => ''
        ],

        'updated_at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'roles' => [
        'name' => [
            'type' => 'string',
            'validation' => '',
        ]
    ],
    'kinds' => [
        'name' => [
            'type' => 'string',
            'validation' => ''
        ],
        'parent_kind_id' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'record_type' => [
            'type' => 'string',
            'validation' => ''
        ],
        'deactivated_at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'created_at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated_at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'users' => [
        'username' => [
            'type' => 'string',
            'validation' => '',
        ],
        'role_id' => [
            'type' => 'integer',
            'validation' => '',
        ],
        'email' => [
            'type' => 'string',
            'validation' => '',
        ],
        'email_verified_at' => [
            'type' => 'datetime',
            'validation' => '',
        ],
        'remember_token' => [
            'type' => 'string',
            'validation' => '',
        ],
        'created_at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated_at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'validations' => [
        'application_id' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'validation_rule_id' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'validatable_type' => [
            'type' => 'string',
            'validation' => '',
        ],
        'validatable_id' => [
            'type' => 'integer',
            'validation' => '',
        ],
        'rule' => [
            'type' => 'string',
            'validation' => '',
        ],
        'passed' => [
            'type' => 'boolean',
            'validation' => '',
        ],
        'message' => [
            'type' => 'string',
            'validation' => '',
        ],
        'created_at' => [
            'type' => 'datetime',
            'validation' => '',
        ],
        'updated_at' => [
            'type' => 'datetime',
            'validation' => '',
        ],
    ],
    'visas' => [
        'name' => [
            'type' => 'string',
            'validation' => ''
        ],
        'subclass' => [
            'type' => 'string',
            'validation' => ''
        ],
        'home_affairs_url' => [
            'type' => 'string',
            'validation' => ''
        ],
    ],

    // flex
    'flex' => [
        'blocks' => [
            'step_id' => [
                'type' => 'integer',
                'validation' => '',
            ],
            'component_id' => [
                'type' => 'integer',
                'validation' => '',
            ],
            'space_id' => [
                'type' => 'integer',
                'validation' => '',
            ],
            'order' => [
                'type' => 'integer',
                'validation' => '',
            ],
            'created_at' => [
                'type' => 'datetime',
                'validation' => ''
            ],
            'updated_at' => [
                'type' => 'datetime',
                'validation' => ''
            ],
        ],
        'components' => [
            'name' => [
                'type' => 'sring',
                'validation' => '',
            ],
            'created_at' => [
                'type' => 'datetime',
                'validation' => ''
            ],
            'updated_at' => [
                'type' => 'datetime',
                'validation' => ''
            ],
        ],
        'flows' => [
            'slug' => [
                'type' => 'string',
                'validation' => '',
            ],
            'description' => [
                'type' => 'string',
                'validation' => '',
            ],
            'controller' => [
                'type' => 'string',
                'validation' => '',
            ],
            'config' => [
                'type' => 'string',
                'validation' => '',
            ],
            'created_at' => [
                'type' => 'datetime',
                'validation' => ''
            ],
            'updated_at' => [
                'type' => 'datetime',
                'validation' => ''
            ],
        ],
        'flow-statuses' => [
            'application_id' => [
                'type' => 'integer',
                'validation' => ''
            ],
            'flow_id' => [
                'type' => 'integer',
                'validation' => ''
            ],
            'current_step' => [
                'type' => 'integer',
                'validation' => ''
            ],
            'created_at' => [
                'type' => 'datetime',
                'validation' => ''
            ],
            'updated_at' => [
                'type' => 'datetime',
                'validation' => ''
            ],
        ],
        'layouts' => [
            'name' => [
                'type' => 'sring',
                'validation' => '',
            ],
            'created_at' => [
                'type' => 'datetime',
                'validation' => ''
            ],
            'updated_at' => [
                'type' => 'datetime',
                'validation' => ''
            ],
        ],
        'settings' => [
            'block_id' => [
                'type' => 'integer',
                'validation' => '',
            ],
            'name' => [
                'type' => 'string',
                'validation' => '',
            ],
            'value' => [
                'type' => 'string',
                'validation' => '',
            ],
            'context' => [
                'type' => 'string',
                'validation' => '',
            ],
            'created_at' => [
                'type' => 'datetime',
                'validation' => ''
            ],
            'updated_at' => [
                'type' => 'datetime',
                'validation' => ''
            ],
        ],
        'spaces' => [
            'name' => [
                'type' => 'sring',
                'validation' => '',
            ],
            'created_at' => [
                'type' => 'datetime',
                'validation' => ''
            ],
            'updated_at' => [
                'type' => 'datetime',
                'validation' => ''
            ],
        ],
        'steps' => [
            'flow_id' => [
                'type' => 'integer',
                'validation' => ''
            ],
            'layout_id' => [
                'type' => 'integer',
                'validation' => ''
            ],
            'index' => [
                'type' => 'integer',
                'validation' => ''
            ],
            'name' => [
                'type' => 'string',
                'validation' => ''
            ],
            'created_at' => [
                'type' => 'datetime',
                'validation' => ''
            ],
            'updated_at' => [
                'type' => 'datetime',
                'validation' => ''
            ],
        ],
        'step-statuses' => [
            'flow_status_id' => [
                'type' => 'integer',
                'validation' => ''
            ],
            'step_id' => [
                'type' => 'integer',
                'validation' => ''
            ],
            'value' => [
                'type' => 'string',
                'validation' => ''
            ],
            'created_at' => [
                'type' => 'datetime',
                'validation' => ''
            ],
            'updated_at' => [
                'type' => 'datetime',
                'validation' => ''
            ],
        ],
        'subscriptions' => [
            'name' => [
                'type' => 'sring',
                'validation' => '',
            ],
            'created_at' => [
                'type' => 'datetime',
                'validation' => ''
            ],
            'updated_at' => [
                'type' => 'datetime',
                'validation' => ''
            ],
        ],
    ],
];
