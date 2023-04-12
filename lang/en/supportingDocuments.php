<?php

return [
    'description' => [
        'bank_statement' => [
            'centrelink' => '3 Months of Bank Statements - Transaction',
            'unsecuredLoan' => 'TBC',
        ],

        'proof_of_identity' => [
            'citizenship' => 'TBC',
            'driversLicence' => "Please upload:\nFront of driver's licence\nBack of driver's licence.",
            'medicare' => "Front of Medicare Card\nEnsure your ID is clear and readable, free of glare and all 4 corners of the ID is visible.",
            'passport' => 'Passport image and details page of passport.',
        ],

        'proof_of_income' => [
            'payg' => 'Two most recent payslips for all employment income.',
            'rental' => 'TBC',
            'individualTaxReturn' => 'TBC',
            'noticeOfAssessment' => 'TBC',
            'certifiedTrustDeed' => "Most recent Family/Discretionary Trust Deed\nTrust Deed amendments and variation pages.",
        ],

        'proof_of_property' => [
            'ratesNotice' => 'TBC',
        ],
    ],

    'label' => [
        'bank_statement' => [
            'centrelink' => 'Centrelink Statements',
            'unsecuredLoan' => 'Bank Statements',
        ],

        'proof_of_identity' => [
            'driversLicence' => 'Drivers Licence',
            'medicare' => 'Medicare Card',
            'passport' => 'Passport',
            'citizenship' => 'Vevo Visa Documentation',
        ],

        'proof_of_income' => [
            'payg' => 'Payslip',
            'rental' => 'Rental Income Statement',
            'individualTaxReturn' => 'Individual Tax Return',
            'noticeOfAssessment' => 'Notice of Assessment',
            'certifiedTrustDeed' => 'Certified Trust Deed',
        ],

        'proof_of_property' => [
            'ratesNotice' => 'Council Rates Notice',
        ],
    ],

    'prefix' => [
        'bank_statement' => [
            'centrelink' => 'centrelink_statement',
            'unsecuredLoan' => 'bank_statement',
        ],

        'proof_of_identity' => [
            'driversLicence' => 'drivers_licence',
            'medicare' => 'medicare_card',
            'passport' => 'passport',
            'citizenship' => 'vevo_visa_documentation',
        ],

        'proof_of_income' => [
            'payg' => 'payg_payslip',
            'rental' => 'rental_income_statement',
            'individualTaxReturn' => 'individual_tax_return',
            'noticeOfAssessment' => 'notice_of_assessment',
            'certifiedTrustDeed' => 'certified_trust_deed',
        ],

        'proof_of_property' => [
            'ratesNotice' => 'council_rates_notice',
        ],
    ],
];
