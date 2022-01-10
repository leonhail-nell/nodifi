<?php

return

[
    'Quote PDF' => [

         'Preferred Loan Requirements' => [

                'loan_product' => [
                    'type' => 'string',
                    'label' => 'Loan Type',
                ],
                'term_requested' => [
                    'type' => 'string',
                    'label' => 'Loan Term',
                ],
                'payment_terms' => [
                    'type' => 'string',
                    'label' => 'Payment Terms',
                ],
                'balloon_requested' => [
                    'type' => 'money',
                    'label' => 'Balloon',
                ],
                'vehicle_purchase_price' => [
                    'type' => 'money',
                    'label' => 'Purchase Price',
                ],
                'payout_amount' => [
                    'type' => 'money',
                    'label' => 'Deposit / Trade',
                ],
                'amount_required' => [
                    'type' => 'money',
                    'label' => 'Loan Amount',
                ],
            ],

            'Purchase Details' => [

                'asset_type' => [
                    'type' => 'string',
                    'label' => 'Asset Type',
                ],
                'vendor_type' => [
                    'type' => 'string',
                    'label' => 'Vendor Type',
                ],
                'vehicle_condition' => [
                    'type' => 'string',
                    'label' => 'Condition',
                ],
                'vehicle_year' => [
                    'type' => 'string',
                    'label' => 'Year',
                ],
                'vehicle_make' => [
                    'type' => 'string',
                    'label' => 'Make',
                ],
                'vehicle_variant' => [
                    'type' => 'string',
                    'label' => 'Variant',
                ],
                'nvic' => [
                    'type' => 'string',
                    'label' => 'NVIC Number',
                ],
            ],

            'Key Information' => [
                'business_income_verification_method' => [
                    'type' => 'string',
                    'label' => 'Income Verification',
                ],
                'abn_registered_term' => [
                    'type' => 'date',
                    'label' => 'ABN Reg. Date',
                ],
                'gst_registered_term' => [
                    'type' => 'date',
                    'label' => 'GST Reg. Date',
                ],
                'residential_status' => [
                    'type' => 'string',
                    'label' => 'Residential Status',
                ],
                'employment_type' => [
                    'type' => 'string',
                    'label' => 'Employment Type',
                ],
                'credit_history' => [
                    'type' => 'string',
                    'label' => 'Credit History',
                ],
                'previous_bankrupt' => [
                    'type' => 'string',
                    'label' => 'Previous Bankrupt',
                ],
                'credit_score_range' => [
                    'type' => 'string',
                    'label' => 'Est. Comp Credit Score',
                ],
            ],

    ],

    'Application PDF' => [
        'Detailed Information' => [
            'Personal' => [
                'first_name' => 'string',
                'middle_name' => 'string',
                'last_name' => 'string',
                'date_of_birth' => 'date',
                'mobile_phone' => 'string',
                'other_phone' => 'string',
                'email' => 'string',
                'gender' => 'string',
                'marital_status' => 'string',
                'number_of_dependants' => 'string',
                'age_of_dependants' => 'string',
            ],
            'Identification' => [
                'drivers_licence_state' => 'string',
                'drivers_licence_number' => 'string',
                'drivers_licence_card_number' => 'string',
                'drivers_licence_expiry' => 'date',
                'medicare_number' => 'string',
                'primary_country_of_citizenship' => 'string',
                'secondary_country_of_citizenship' => 'string',
                'visa' => 'string',
                'visa_expiry_date' => 'date',
            ],
            'Credit History' => [
                'credit_status' => 'string',
                'previous_bankrupt' => 'string',
                'bankruptcy_status' => 'string',
                'bankruptcy_declared_date' => 'date',
                'bankruptcy_discharge_date' => 'date',
            ],
        ],
        'Business Details' => [
            'role_type' => [
                'type' => 'string',
                'label' => 'Role Type',
            ],
            'business_legal_name' => [
                'type' => 'string',
                'label' => 'Business Entity Name',
            ],
            'abn_number' => [
                'type' => 'string',
                'label' => 'ABN',
            ],
            'acn_number' => [
                'type' => 'string',
                'label' => 'ACN',
            ],
            'date_registered_abn' => [
                'type' => 'date',
                'label' => 'Date Registered ABN',
            ],
            'date_registered_gst' => [
                'type' => 'date',
                'label' => 'Date Registered GST',
            ],
            'registered_business_name' => [
                'type' => 'string',
                'label' => 'Registered Business Name',
            ],
            'nature_of_business' => [
                'type' => 'string',
                'label' => 'Nature of Business',
            ],
            'business_address' => [
                'type' => 'string',
                'label' => 'Business Address',
            ],
        ],
        'Incomes' => [
            'income_situation' => [
                'type' => 'string',
                'label' => 'Income Situation',
            ],
            'income_type' => [
                'type' => 'string',
                'label' => 'Income Type',
            ],
            'employer_name' => [
                'type' => 'string',
                'label' => 'Employer Name',
            ],
            'abn' => [
                'type' => 'string',
                'label' => 'Employer ABN',
            ],
            'start_date' => [
                'type' => 'date',
                'label' => 'Start Date',
            ],
            'end_date' => [
                'type' => 'date',
                'label' => 'End Date',
            ],
            'employer_address' => [
                'type' => 'string',
                'label' => 'Employer Address',
            ],
            'employment_contact_person' => [
                'type' => 'string',
                'label' => 'Contact Person',
            ],
            'contact_person_direct_mobile' => [
                'type' => 'string',
                'label' => 'Contact Number',
            ],
            'employment_job_status' => [
                'type' => 'string',
                'label' => 'Job Status',
            ],
            'job_title' => [
                'type' => 'string',
                'label' => 'Job Title',
            ],
            'employment_on_probation' => [
                'type' => 'string',
                'label' => 'On Probation',
            ],
            'gross_annual_income' => [
                'type' => 'money',
                'label' => 'Gross Annual Income',
            ],
            'net_standard_pay' => [
                'type' => 'money',
                'label' => 'Net Standard Pay',
            ],
            'income_period' => [
                'type' => 'string',
                'label' => 'Income Frequency',
            ],
            'net_monthly_amount' => [
                'type' => 'money',
                'label' => 'Net Monthly Income',
            ],
            'overtime_pay_monthly_net' => [
                'type' => 'money',
                'label' => 'Overtime Income',
            ],
            'bonus_monthly_net' => [
                'type' => 'money',
                'label' => 'Bonus Income',
            ],
            'commission_monthly_net' => [
                'type' => 'money',
                'label' => 'Commission Income',
            ],
            'work_allowance_net_monthly' => [
                'type' => 'money',
                'label' => 'Allowance Income',
            ],
            'business_name' => [
                'type' => 'string',
                'label' => 'Business Name',
            ],
            'business_address' => [
                'type' => 'string',
                'label' => 'Business Address',
            ],
            'self_employed_gst_registered' => [
                'type' => 'string',
                'label' => 'GST Registered',
            ],
            'self_employed_date_registered_gst' => [
                'type' => 'date',
                'label' => 'GST Registered Date',
            ],
            'nature_of_business' => [
                'type' => 'string',
                'label' => 'Nature of Business',
            ],
            'no_income_reason' => [
                'type' => 'string',
                'label' => 'Reason for No Income',
            ],
            'additional_notes' => [
                'type' => 'string',
                'label' => 'Additional Notes',
            ],
            'income_amount' => [
                'type' => 'money',
                'label' => 'Income Amount',
            ],
            'rental_property_address' => [
                'type' => 'string',
                'label' => 'Rental Property Address',
            ],
            'sub_kind_name' => [
                'type' => 'string',
                'label' => 'Sub Kind Name',
            ],
            'other_benefit_description' => [
                'type' => 'string',
                'label' => 'Other Benefits Descriptions',
            ],
            'income_additional_comments' => [
                'type' => 'string',
                'label' => 'Additional Notes',
            ],
            'income_verification_method' => [
                'type' => 'string',
                'label' => 'Income Verification Method',
            ],
            'reporting_period' => [
                'type' => 'string',
                'label' => 'Financial Reporting Period',
            ],
            'revenue' => [
                'type' => 'money',
                'label' => 'Annual Revenue',
            ],
            'depreciation' => [
                'type' => 'money',
                'label' => 'Depreciation and Other Add Backs',
            ],
            'profit_before_tax_annual' => [
                'type' => 'money',
                'label' => 'Annual Profit Before Tax',
            ],
        ],
        'References' => [
            'reference_type' => [
                'type' => 'string',
                'label' => 'Reference Type',
            ],
            'business_name' => [
                'type' => 'string',
                'label' => 'Reference Business Name',
            ],
            'name' => [
                'type' => 'string',
                'label' => 'Reference Name',
            ],
            'reference_address' => [
                'type' => 'string',
                'label' => 'Address',
            ],
            'phone' => [
                'type' => 'string',
                'label' => 'Phone Number',
            ],
        ],

    ],

];
