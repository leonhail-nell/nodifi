<?php

// * Plenti Nodifi value => API value

return [
    
    'ownership_status' => [
        "Mortgage - Owner Occupied" => "OwnAHomeWithMortgage",
        "Own Outright" => "OwnAHomeWithoutMortgage",
        "Employer Provided" => "TenantWithoutMortgage",
        "Renter - Agent" => "TenantWithoutMortgage",
        "Renter - Private" => "TenantWithoutMortgage",
        "Living With Parents" => "LivingWithParents",
        "Boarder" => "Boarder"
    ],
    'marital_status' => [
        'Single' => 'Single',
        'Married' => 'Married',
        'DeFacto' => 'DeFacto',
        'Separated' => 'Other',
        'Divorced' => 'Other',
        'Widowed' => 'Other',
        'Other' => 'Other',
    ],
    'income_type' => [
        'Age Pension' => 'Pension',
        'Carer Allowance' => 'Benefits',
        'Child Care Benefit' => 'Benefits',
        'Defence Service Pension' => 'Pension',
        'Disability Support Pension' => 'Pension',
        'Family Allowance' => 'Benefits',
        'Family Tax Benefit' => 'Benefits',
        'Newstart' => 'Benefits',
        'Other Benefits' => 'Benefits',
        'Parenting Payments' => 'Benefits',
        'Widows Allowance' => 'Benefits',
        'Youth Allowance' => 'Benefits',
        'Child Support' => 'Other',
        'Dividends' => 'Other',
        'Other Investment' => 'Other',
        'Private Pension' => 'Other',
        'Private Pension' => 'Pension',
        'Rental Income' => 'Rent',
        'Superannuation' => 'Other',
        'Other Income' => 'Other',
        'Income Protection Payment' => 'Other',
        'Workers Compensation' => 'Other',
    ],
    'employment_type' => [
        'Full-Time' => 'FullTime',
        'Part-Time' => 'PartTime',
        'Contract' => 'Contract',
        'Self-Employed - Other' => 'SelfEmployed',
        'Self-Employed - Company' => 'SelfEmployed',
        'Self-Employed - Sole-Trader' => 'SoleTrader',
        'Not Gainfully Employed' => 'CurrentlyUnemployed',
        'Casual' => 'Casual',
        'Other Income' => 'Contract'
    ],
    'debt_type' => [
        'Cards & Credit' => 'CreditCard',
        'Credit Card' => 'CreditCard',
        'Fuel Card' => 'CreditCard',
        'Line of Credit - Unsecured' => 'CreditCard',
        'Overdraft' => 'Overdraft',
        'Store Card' => 'CreditCard',
        'Loan - Asset' => 'PersonalLoan',
        'Car Loan' => 'Car',
        'Novated Lease' => 'Car',
        'Other Asset Loan' => 'PersonalLoan',
        'Loan - Other' => 'PersonalLoan',
        'Interest-Free (non-card)' => 'PersonalLoan',
        'Loan as Guarantor' => 'PersonalLoan',
        'Other Loan' => 'PersonalLoan',
        'Pay-Day Loan' => 'PersonalLoan',
        'Unsecured Personal Loan' => 'PersonalLoan',
        'Other Liability' => 'PersonalLoan',
        'HECS-HELP' => 'PersonalLoan',
        'Other Liability' => 'PersonalLoan',
        'Outstanding Taxation' => 'PersonalLoan',
    ],
    'finance_type' => [
        'Dealer' => 'Purchase',
        'Private Sale' => 'Purchase',
        'Refinance' => 'Refinance',
        'Sale & Buyback' => 'Purchase',
        'Pre-Approval' => '', //* No Mapping
        'Purchase' => '', //* No Mapping
        'Top up' => '', //* No Mapping
        'Variation' => '',//* No Mapping
    ],
    'sale_type' => [
        'Dealer' => 'Dealer',
        'Private Sale' => 'Private',
        'Refinance' => 'Private',
        'Sale & Buyback' => 'Private',
    ],
    'purpose' => [
        'Debt Consolidation' => 'DebtConsolidation',
        'Education' => 'Other',
        'Funeral Expenses' => 'FuneralExpenses',
        'Furniture and Appliances' => 'Other',
        'Home Improvements' => 'HomeImprovement',
        'Medical Expenses' => 'MedicalDental',
        'Motor or Leisure Vehicle' => 'Car',
        'Other' => 'Other',
        'Solar Energy' => 'SolarBattery',
        'Tax Debt' => 'DebtConsolidation',
        'Travel Vehicle' => 'Car',
        'Repairs' => 'Repairs',
        'Wedding' => 'Wedding'
    ],
    'state' => [
        'New South Wales' => 'NSW',
        'Queensland' => 'QLD',
        'Victoria' => 'VIC',
        'Tasmania' => 'TAS',
        'Western Australia' => 'WA',
        'South Australia' => 'SA',
        'New Zealand' => 'NZ',
        'Northern Territory' => 'NT',
        'Australian Capital Territory' => 'ACT',
    ],
    'terms' => [

        'personal' => [

            'privacyAgreement' => 'plenti-privacy-001',
            'creditReportingAgreement' => 'plenti-credit-reporting-001',
            'creditGuideConfirmation' => 'plenti-credit-guide-001',
        ],
        'asset' => [

            'balloonPaymentConsentConfirmation' => 'plenti-balloon-001'

        ]

    ]

];