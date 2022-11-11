<?php

// note: does not get set in .env yet so defaults to 1
$version = 'v'.env('API_VERSION', 1);

return [

    'version' => $version,

    'messages' => [
        'restrict-quote-read' => 'The quotes resource can not be accessed directly. It can be retrieved as included data via its related source resource (applications or quote-settings). Read more here: ',
    ],

    'docs' => [

        'path' => "api/docs/$version", // URL::to(config('api.docs.path')) to get full url

        'resources' => [

            [
                'page'           => 'resource-addresses',
                'plural'         => 'addresses',
                'singular'       => 'address',
                'build-examples' => ['post', 'get-all', 'get-one', 'patch', 'delete'],
            ],
            [
                'page'           => 'resource-abn-lookups',
                'plural'         => 'ABN Lookups',
                'singular'       => 'ABN Lookup',
                'build-examples' => null,
            ],
            [
                'page'           => 'resource-applications',
                'plural'         => 'applications',
                'singular'       => 'application',
                'build-examples' => ['post', 'get-all', 'get-one', 'patch', 'delete'],
            ],
            [
                'page'           => 'resource-assets',
                'plural'         => 'assets',
                'singular'       => 'asset',
                'build-examples' => ['post', 'get-all', 'get-one', 'patch', 'delete'],
            ],
            [
                'page'           => 'resource-bids',
                'plural'         => 'bids',
                'singular'       => 'bid',
                'build-examples' => ['post', 'get-all', 'get-one', 'patch', 'delete'],
            ],
            [
                'page'           => 'resource-bid-lenders',
                'plural'         => 'bid-lenders',
                'singular'       => 'bid-lender',
                'build-examples' => ['post', 'get-all', 'get-one', 'patch', 'delete'],
            ],
            [
                'page'           => 'resource-businesses',
                'plural'         => 'businesses',
                'singular'       => 'business',
                'build-examples' => ['post', 'get-all', 'get-one', 'patch', 'delete'],
            ],
            [
                'page'           => 'resource-calculations',
                'plural'         => 'calculations',
                'singular'       => 'calculation',
                'build-examples' => ['get-all', 'get-one'],
            ],
            [
                'page'           => 'resource-commitments',
                'plural'         => 'commitments',
                'singular'       => 'commitment',
                'build-examples' => ['post', 'get-all', 'get-one'],
            ],
            [
                'page'           => 'resource-events',
                'plural'         => 'events',
                'singular'       => 'event',
                'build-examples' => ['get-all', 'get-one'],
            ],
            [
                'page'           => 'resource-event-logs',
                'plural'         => 'event-logs',
                'singular'       => 'event-log',
                'build-examples' => ['get-all', 'get-one'],
            ],
            [
                'page'           => 'resource-expenses',
                'plural'         => 'expenses',
                'singular'       => 'expense',
                'build-examples' => ['post', 'get-all', 'get-one', 'patch', 'delete'],
            ],
            [
                'page'           => 'resource-groups',
                'plural'         => 'groups',
                'singular'       => 'group',
                'build-examples' => ['post', 'get-all', 'get-one', 'patch', 'delete'],
            ],
            [
                'page'           => 'resource-glasses-guides',
                'plural'         => 'Glasses Guides',
                'singular'       => 'Glasses Guide',
                'build-examples' => null,
            ],
            [
                'page'           => 'resource-incomes',
                'plural'         => 'incomes',
                'singular'       => 'income',
                'build-examples' => ['post', 'get-all', 'get-one', 'patch', 'delete'],
            ],
            [
                'page'           => 'resource-kinds',
                'plural'         => 'kinds',
                'singular'       => 'kind',
                'build-examples' => ['get-all', 'get-one'],
            ],
            [
                'page'           => 'resource-leads',
                'plural'         => 'leads',
                'singular'       => 'lead',
                'build-examples' => ['post', 'get-all', 'get-one', 'patch', 'delete'],
            ],
            [
                'page'           => 'resource-lenders',
                'plural'         => 'lenders',
                'singular'       => 'lender',
                'build-examples' => ['get-all', 'get-one'],
            ],
            [
                'page'           => 'resource-lender-quote-algorithms',
                'plural'         => 'lender-quote-algorithms',
                'singular'       => 'lender-quote-algorithm',
                'build-examples' => ['get-all', 'get-one'],
            ],
            [
                'page'           => 'resource-lender-submissions',
                'plural'         => 'lender-submissions',
                'singular'       => 'lender-submission',
                'build-examples' => ['post', 'get-all', 'get-one', 'patch', 'delete'],
            ],
            [
                'page'           => 'resource-liabilities',
                'plural'         => 'liabilities',
                'singular'       => 'liability',
                'build-examples' => ['post', 'get-all', 'get-one', 'patch', 'delete'],
            ],
            [
                'page'           => 'resource-loans',
                'plural'         => 'loans',
                'singular'       => 'loan',
                'build-examples' => ['post', 'get-all', 'get-one', 'patch', 'delete'],
            ],
            [
                'page'           => 'resource-occupancies',
                'plural'         => 'occupancies',
                'singular'       => 'occupancy',
                'build-examples' => ['post', 'get-all', 'get-one', 'patch', 'delete'],
            ],
            [
                'page'           => 'resource-organisations',
                'plural'         => 'organisations',
                'singular'       => 'organisation',
                'build-examples' => ['post', 'get-all', 'get-one', 'patch', 'delete'],
            ],
            [
                'page'           => 'resource-parts',
                'plural'         => 'parts',
                'singular'       => 'part',
                'build-examples' => ['post', 'get-all', 'get-one', 'patch', 'delete'],
            ],
            [
                'page'           => 'resource-people',
                'plural'         => 'people',
                'singular'       => 'person',
                'build-examples' => ['post', 'get-all', 'get-one', 'patch', 'delete'],
            ],
            [
                'page'           => 'resource-purchases',
                'plural'         => 'purchases',
                'singular'       => 'purchase',
                'build-examples' => ['post', 'get-all', 'get-one', 'patch', 'delete'],
            ],
            [
                'page'           => 'resource-quotes',
                'plural'         => 'quotes',
                'singular'       => 'quote',
                'build-examples' => null,
            ],
            [
                'page'           => 'resource-references',
                'plural'         => 'references',
                'singular'       => 'reference',
                'build-examples' => ['post', 'get-all', 'get-one', 'patch', 'delete'],
            ],
            [
                'page'           => 'resource-subs',
                'plural'         => 'subs',
                'singular'       => 'sub',
                'build-examples' => ['post', 'get-all', 'get-one', 'patch', 'delete'],
            ],
            [
                'page'           => 'resource-terms',
                'plural'         => 'terms',
                'singular'       => 'term',
                'build-examples' => ['post', 'get-all', 'get-one'],
            ],
            [
                'page'           => 'resource-term-groups',
                'plural'         => 'term-groups',
                'singular'       => 'term-group',
                'build-examples' => ['post', 'get-all', 'get-one', 'patch', 'delete'],
            ],
            [
                'page'           => 'resource-themes',
                'plural'         => 'themes',
                'singular'       => 'theme',
                'build-examples' => ['get-all', 'get-one'],
            ],
            [
                'page'           => 'resource-users',
                'plural'         => 'users',
                'singular'       => 'user',
                'build-examples' => ['get-all', 'get-one'],
            ],
            [
                'page'           => 'resource-user-settings',
                'plural'         => 'user-settings',
                'singular'       => 'user-setting',
                'build-examples' => ['post', 'get-all', 'get-one', 'patch', 'delete'],
            ],
            [
                'page'           => 'resource-quote-settings',
                'plural'         => 'quote-settings',
                'singular'       => 'quote-setting',
                'build-examples' => ['post', 'get-all', 'get-one', 'patch', 'delete'],
            ],
            [
                'page'           => 'resource-file-notes',
                'plural'         => 'file-notes',
                'singular'       => 'file-note',
                'build-examples' => ['post', 'get-all', 'get-one'],
            ],
            [
                'page'           => 'resource-assisters',
                'plural'         => 'assisters',
                'singular'       => 'assister',
                'build-examples' => ['get-all', 'get-one'],
            ],
            [
                'page'           => 'resource-assister-submissions',
                'plural'         => 'assister-submissions',
                'singular'       => 'assister-submission',
                'build-examples' => ['post', 'get-all', 'get-one', 'patch', 'delete'],
            ],
        ],

        'menu' => [

            // Getting Started

            [
                'heading' => 'Getting Started',
                'items'   => [

                    [
                        'label' => 'Introduction',
                        'url'   => 'introduction',
                    ],
                    [
                        'label' => 'Authentication',
                        'url'   => 'authentication',
                    ],
                    [
                        'label' => 'Resources',
                        'url'   => 'resources',
                    ],
                    [
                        'label' => 'Modifiers',
                        'url'   => 'modifiers',
                    ],
                    [
                        'label' => 'Services',
                        'url'   => 'services',
                    ],
                    [
                        'label' => 'Meta',
                        'url'   => 'meta',
                    ],
                    [
                        'label' => 'Keywords',
                        'url'   => 'keywords',
                    ],
                ],
            ],

            // Validation

            [
                'heading' => 'Validation',
                'items'   => [
                    [
                        'label' => 'Enums',
                        'url'   => 'values',
                    ],
                ],
            ],

            // Resources

            [
                'heading' => 'Resources',
                'items'   => [
                    [
                        'label' => 'Addresses',
                        'url'   => 'resource-addresses',
                    ],
                    [
                        'label' => 'Applications',
                        'url'   => 'resource-applications',
                    ],
                    [
                        'label' => 'Assets',
                        'url'   => 'resource-assets',
                    ],
                    [
                        'label' => 'Assisters',
                        'url'   => 'resource-assisters',
                    ],
                    [
                        'label' => 'Assister Submissions',
                        'url'   => 'resource-assister-submissions',
                    ],
                    [
                        'label' => 'Bids',
                        'url'   => 'resource-bids',
                    ],
                    [
                        'label' => 'Bid Lenders',
                        'url'   => 'resource-bid-lenders',
                    ],
                    [
                        'label' => 'Businesses',
                        'url'   => 'resource-businesses',
                    ],
                    [
                        'label' => 'Calculations',
                        'url'   => 'resource-calculations',
                    ],
                    [
                        'label' => 'Commitments',
                        'url'   => 'resource-commitments',
                    ],
                    [
                        'label' => 'Events',
                        'url'   => 'resource-events',
                    ],
                    [
                        'label' => 'Event Logs',
                        'url'   => 'resource-event-logs',
                    ],
                    [
                        'label' => 'Expenses',
                        'url'   => 'resource-expenses',
                    ],
                    [
                        'label' => 'File Notes',
                        'url'   => 'resource-file-notes',
                    ],
                    [
                        'label' => 'Groups',
                        'url'   => 'resource-groups',
                    ],
                    [
                        'label' => 'Incomes',
                        'url'   => 'resource-incomes',
                    ],
                    [
                        'label' => 'Kinds',
                        'url'   => 'resource-kinds',
                    ],
                    [
                        'label' => 'Leads',
                        'url'   => 'resource-leads',
                    ],
                    [
                        'label' => 'Lenders',
                        'url'   => 'resource-lenders',
                    ],
                    [
                        'label' => 'Lender Quote Algorithms',
                        'url'   => 'resource-lender-quote-algorithms',
                    ],
                    [
                        'label' => 'Lender Submissions',
                        'url'   => 'resource-lender-submissions',
                    ],
                    [
                        'label' => 'Liabilities',
                        'url'   => 'resource-liabilities',
                    ],
                    [
                        'label' => 'Loans',
                        'url'   => 'resource-loans',
                    ],
                    [
                        'label' => 'Occupancies',
                        'url'   => 'resource-occupancies',
                    ],
                    [
                        'label' => 'Organisations',
                        'url'   => 'resource-organisations',
                    ],
                    [
                        'label' => 'Parts',
                        'url'   => 'resource-parts',
                    ],
                    [
                        'label' => 'People',
                        'url'   => 'resource-people',
                    ],
                    [
                        'label' => 'Purchases',
                        'url'   => 'resource-purchases',
                    ],
                    [
                        'label' => 'References',
                        'url'   => 'resource-references',
                    ],
                    [
                        'label' => 'Subs',
                        'url'   => 'resource-subs',
                    ],
                    [
                        'label' => 'Terms',
                        'url'   => 'resource-terms',
                    ],
                    [
                        'label' => 'Term Groups',
                        'url'   => 'resource-term-groups',
                    ],
                    [
                        'label' => 'Themes',
                        'url'   => 'resource-themes',
                    ],
                    [
                        'label' => 'Users',
                        'url'   => 'resource-users',
                    ],
                    [
                        'label' => 'User Settings',
                        'url'   => 'resource-user-settings',
                    ],
                    [
                        'label' => 'Quote Settings',
                        'url'   => 'resource-quote-settings',
                    ],
                ],
            ],

            // Modifiers

            [
                'heading' => 'Modifiers',
                'items'   => [
                    [
                        'label' => 'Filtering',
                        'url'   => 'filtering',
                    ],
                    [
                        'label' => 'Sorting',
                        'url'   => 'sorting',
                    ],
                    [
                        'label' => 'Pagination',
                        'url'   => 'pagination',
                    ],
                    [
                        'label' => 'Links',
                        'url'   => 'links',
                    ],
                    [
                        'label' => 'Keys',
                        'url'   => 'modifier-keys',
                    ],
                ],
            ],

            // Services

            [
                'heading' => 'Services',
                'items'   => [
                    [
                        'label' => 'ABN Lookup',
                        'url'   => 'service-abn-lookup',
                    ],
                    [
                        'label' => 'Calculate Application',
                        'url'   => 'service-calculate',
                    ],
                    [
                        'label' => 'Expand',
                        'url'   => 'service-expand',
                    ],
                    [
                        'label' => 'Glasses Guide',
                        'url'   => 'service-glasses-guide',
                    ],
                    [
                        'label' => 'Quote',
                        'url'   => 'service-quote',
                    ],
                    [
                        'label' => 'Template',
                        'url'   => 'service-template',
                    ],
                    [
                        'label' => 'Convert Application',
                        'url'   => 'service-convert',
                    ],
                    [
                        'label' => 'Email',
                        'url'   => 'service-email',
                    ],
                    [
                        'label' => 'Invite to Application',
                        'url'   => 'service-invite',
                    ],
                    [
                        'label' => 'Bid PDF Generation',
                        'url'   => 'service-bid',
                    ],
                    [
                        'label' => 'Clone Application',
                        'url'   => 'service-clone',
                    ],
                    [
                        'label' => 'Init Statuses',
                        'url'   => 'service-init-statuses',
                    ],
                    [
                        'label' => 'Init Data',
                        'url'   => 'service-init-data',
                    ],
                    [
                        'label' => 'Lender Submit',
                        'url'   => 'service-lender-submit',
                    ],
                    [
                        'label' => 'Register User',
                        'url'   => 'service-register-user',
                    ],
                    [
                        'label' => 'Adopt Application',
                        'url'   => 'service-adopt-application',
                    ],
                    [
                        'label' => 'Lixi Transaction',
                        'url'   => 'service-lixi-transaction',
                    ],
                    [
                        'label' => 'Application Summary',
                        'url'   => 'service-application-summary',
                    ],
                    [
                        'label' => 'Application Snapshot',
                        'url'   => 'service-application-snapshot',
                    ],
                    [

                        'label' => 'Other Submit',
                        'url'   => 'service-other-submit',
                    ],
                    [
                        'label' => 'Assister Submit',
                        'url'   => 'service-assister-submit',
                    ],
                    [
                        'label' => 'Lender API Connectors',
                        'url'   => 'service-connectors',
                    ],
                    [
                        'label' => 'Init Page',
                        'url'   => 'service-init-page',
                    ],
                ],
            ],

            // Help

            [
                'heading' => 'Help',
                'items'   => [
                    [
                        'label' => 'Glossary',
                        'url'   => 'help-glossary',
                    ],
                ],
            ],
        ],

        'picklist-mapping' => [

            'Application' => [
                'target' => 'application_targets',
                'status' => 'application_statuses',
                'stage'  => 'application_stages',
            ],

            'Addresses' => [
                'state'   => 'states',
                'country' => 'countries',
            ],

            'Assets' => [
                'financial_institution' => 'financial_institutions',
            ],

            'Bids' => [
                'tmd_client_fit' => 'boolean',
                'tmd_client_recommendation_reason' => 'tmd_client_recommendation_reasons',
            ],

            'Calculations' => [
                'application_type' => 'application_types',
                'app_loan_types' => 'app_loan_types',
            ],

            'Businesses' => [
                'deposit_available'            => 'boolean',
                'last_tax_return_available'    => 'boolean',
                'cash_flow_forecast_available' => 'boolean',
            ],

            'Expenses' => [
                'expense_group'         => 'expense_groups',
                'payment_frequency'     => 'frequencies',
                'financial_institution' => 'financial_institutions',
            ],

            'Incomes' => [
                'employment_job_status'      => 'employment_job_statuses',
                'employment_on_probation'    => 'boolean',
                'income_period'              => 'limited_frequencies',
                'income_situation'           => 'income_situations',
                'income_verification_method' => 'income_verification_methods',
                'no_income_reason'           => 'no_income_reasons',
                'reporting_period'           => 'reporting_periods',
                'same_industry'              => 'boolean',
                'situation_casual_under_20_hours' => 'boolean',
                'lender_plenti_industry' => 'lenders.plenti.industry',
                'lender_plenti_occupation' => 'lenders.plenti.occupation',
                'lender_society_one_occupation' => 'lenders.society_one.occupation',
            ],

            'Leads' => [
                'application_type'          => 'application_types',
                'form' 			            => 'forms',
                'loan_type'			 	    => 'loan_types',
                'business_1_gst_registered' => 'boolean',
            ],

            'Lender Submissions' => [
                'status'                    => 'lender_submission_statuses',
            ],

            'Liabilities' => [
                'mortgage_structure'    => 'mortgage_structures',
                'financial_institution' => 'financial_institutions',
            ],

            'Loans' => [
                'loan_type'		   				=> 'loan_types',
                'lead_purpose'                  => 'lead_purposes',
                'requested_payment_frequency'   => 'limited_frequencies',
                'sale_type'                     => 'sale_types',
                'personal_loan_reason'          => 'personal_loan_reasons',
                'finance_for_business_purposes' => 'boolean',
                'lender_plenti_customer_reason'               => 'lenders.plenti.customer_reason',
                'lender_plenti_customer_paid_method_when_loan_due' => 'lenders.plenti.customer_paid_method_when_loan_due',
                'actual_payment_frequency'   => 'limited_frequencies',
                'requested_payment_terms'   => 'payment_terms',
                'actual_payment_terms'   => 'payment_terms',
                'quoted_payment_terms'   => 'payment_terms',
                'selected_lender_quote_algorithm_slug'   => 'lender_quote_algorithm_slugs',
                'actual_lender_quote_algorithm_slug'   => 'lender_quote_algorithm_slugs',
            ],

            'Occupancies' => [
                'residential_situation'        => 'residential_situations',
                'residential_category'		   => 'residential_categories',
                'occupancy_situation'		   => 'occupancy_situations',
            ],

            'People' => [
                'gender'                           => 'genders',
                'secondary_country_of_citizenship' => 'countries',
                'drivers_licence_state'            => 'states',
                'credit_status'                    => 'credit_statuses',
                'marital_status'                   => 'marital_statuses',
                'primary_country_of_citizenship'   => 'countries',
                'visa'							   => 'visas',
                'lender_plenti_residency'          => 'lenders.plenti.residency',
                'lender_society_one_visa_status'   => 'lenders.society_one.visa_status',
            ],

            'Purchases' => [
                'purchase_known'     => 'boolean',
                'condition'          => 'conditions',
                'registration_state' => 'states',
            ],

            'Quote Settings' => [
                'loan_product' 						  => 'loan_products',
                'term_requested'  					  => 'preferred_loan_terms',
                'payment_terms' 				   	  => 'payment_terms',
                'residential_status' 				  => 'residential_situations',
                'employment_type' 					  => 'employment_job_statuses',
                'credit_history'					  => 'credit_statuses',
                'business_income_verification_method' => 'income_verification_methods',
                'asset_type' 						  => 'asset_types',
                'sub_asset_type' 					  => 'sub_asset_types',
                'vendor_type' 						  => 'sale_types',
                'vehicle_condition' 				  => 'conditions',
            ],

            'References' => [
                'relationship' => 'relationships',
            ],

            'Term Groups' => [
                'source' => 'sources',
            ],
        ],

        'services-fields' => [
            'Quote' => [
                'loan_product' 						  => 'loan_products',
                'term_requested'  					  => 'preferred_loan_terms',
                'payment_terms' 				   	  => 'payment_terms',
                'residential_status' 				  => 'residential_situations',
                'employment_type' 					  => 'employment_job_statuses',
                'credit_history'					  => 'credit_statuses',
                'business_income_verification_method' => 'income_verification_methods',
                'asset_type' 						  => 'asset_types',
                'sub_asset_type' 					  => 'sub_asset_types',
                'vendor_type' 						  => 'sale_types',
                'vehicle_condition' 				  => 'conditions',
            ],
        ],
    ],

    'guarded-attributes' => [

        /*
        'resource' => [
            'action' => [
                ['attributes'], // or table fields/columns
                ['except_levels'], // guarded except for users with these permission levels (e.g. all, group, etc.)
            ],
        ],
        */

        'user-settings' => [
            'update' => [['b2b'], []],
        ],

        'term-groups' => [
            //'create' => [['source'], []],
            'update' => [['source'], []],
            'delete' => [['source'], []],
        ],
    ],
];
