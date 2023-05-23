<?php

return [
    'description' => [
        'bank_statement' => [
            'centrelink' => 'Most recent Centrelink statement noting the most recent payment and the next expected payment.',
            'unsecuredLoan' => "3 months most recent transaction Bank Statements noting salary credits\n- Bank statements must be official statement and transaction listing\n- Bank statements cannot be CSV file.",
        ],

        'proof_of_identity' => [
            'citizenship' => "Visa Grant / VEVO documentation downloaded from the Departart of Home Affairs (ImmiAccount)\n- VISA Approval Date\n- VISA Expiry Date\n- VISA Conditions",
            'driversLicence' => "Colour scan or photograph of the front and back of valid driver's licence.",
            'medicare' => 'Colour scan or photograph of valid Medicare Card.',
            'passport' => 'Colour scan or photograph of passport image and details page of passport.',
        ],

        'proof_of_income' => [
            'payg' => 'Two most recent, consecutive payslips for all current employment income.',
            'rental' => 'Most recent monthly real estate agent prepared rental income statement.',
            'individualTaxReturn' => 'Two years most recent accountant prepared individual tax returns.',
            'noticeOfAssessment' => 'Most recent Notice of Assessment (NOA) generated from the Australian Taxation Office.',
            'certifiedTrustDeed' => "Most recent Family/Discretionary Trust Deed\nTrust Deed amendments and variation pages.",
        ],

        'proof_of_property' => [
            'ratesNotice' => 'Most recent council rates notice noting applicant ownership of property.',
        ],

        'other_document' => [
            'otherDocument' => "Other documents that you think will support the application. These can include:\n- Dealer Tax Invoices\n- Proof of Address",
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
            'payg' => 'PAYG Payslip',
            'rental' => 'Rental Income Statement',
            'individualTaxReturn' => 'Individual Tax Return',
            'noticeOfAssessment' => 'Notice of Assessment',
            'certifiedTrustDeed' => 'Certified Trust Deed',
        ],

        'proof_of_property' => [
            'ratesNotice' => 'Council Rates Notice',
        ],

        'other_document' => [
            'otherDocument' => 'Other Documents',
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

        'other_document' => [
            'otherDocument' => 'other_document',
        ],
    ],
];
