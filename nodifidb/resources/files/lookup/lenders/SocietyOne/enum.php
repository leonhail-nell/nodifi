<?php

// * Society One Nodifi value => API value

return [
    'purpose' => [
        'Debt Consolidation' => 'Pay off credit cards or loans',
        'Education' => 'Education expenses',
        'Funeral Expenses' => 'Other purposes',
        'Furniture and Appliances' => 'Home improvement',
        'Home Improvements' => 'Home improvement',
        'Medical Expenses' => 'Medical expenses',
        'Motor or Leisure Vehicle' => 'Buy or refinance a vehicle',
        'Other' => 'Other purposes',
        'Solar Energy' => 'Solar and renewable energy',
        'Tax Debt' => 'Pay off credit cards or loans',
        'Travel' => 'Holiday',
        'Repairs' => 'Home improvement',
        'Wedding' => 'Wedding',
    ],

    'term' => [
        '24' => 2,
        '36' => 3,
        '60' => 5,
        '84' => 7,
    ],

    'residence_type' => [
        'Mortgage - Owner Occupied' => 'Own home with mortgage',
        'Own Outright' => 'Own home outright',
        'Employer Provided' => 'Renting',
        'Renter - Agent' => 'Renting',
        'Renter - Private' => 'Renting',
        'Living With Parents' => 'Living with Parents',
        'Boarder' => 'Boarding',
    ],

    'income_type' => [
        'Full-Time' => 'Full-time',
        'Part-Time' => 'Part-time',
        'Casual' => 'Casual',
        'Contract' => 'Seasonal',
        'Self-Employed - Sole-Trader' => 'Self-employed',
        'Self-Employed - Company' => 'Self-employed',
        'Self-Employed - Other' => 'Self-employed',
        'Not Gainfully Employed' => 'Other',
        'Other Income' => 'Other',
    ],

    'employment_type' => [
        'Full-Time' => 'Full-time',
        'Part-Time' => 'Part-time',
        'Casual' => 'Casual',
        'Contract' => 'Contract',
        'Self-Employed - Sole-Trader' => 'Self-employed',
        'Self-Employed - Company' => 'Self-employed',
        'Self-Employed - Other' => 'Self-employed',
        'Not Gainfully Employed' => 'Unemployed',
        'Other Income' => 'Self-employed',
    ],

    'debt_type' => [
        'Cards & Credit' => 'Credit Card/Overdraft',
        'Loan - Asset' => 'Personal loan/Car loan',
        'Loan - Other' => 'Personal loan/Car loan',
        'Loan - Real Estate' => 'Mortgage',
        'Other Liability' => 'Personal loan/Car loan',
    ],

    // 'asset_type' => [
    //     'Cash in Bank' => '',
    //     'Home Contents' => '',
    //     'Property - Investment' => '',
    //     'Property - Owner Occupied' => '',
    //     'Stock & Equipment' => '',
    //     'Vehicle - Motor' => '',
    //     'Vehicle - Other' => ''
    // ],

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

    'frequency' => [
        'Weekly' => 'Weekly',
        'Fortnightly' => 'Fortnightly',
        'Monthly' => 'Monthly',
        'Annual' => 'Yearly',
    ],

    'loan_type' => [
        'Unsecured' => 'Unsecured',
        'Asset Finance' => 'Secured',
    ],

    'terms' => [
        'personal' => [
            'privacyDisclosureStatement' => 'society-privacy-disclosure-001',
            'electronicCommunicationConsent' => 'society-privacy-disclosure-001',
            'creditCheckConsent' => 'society-credit-check-001',
        ],
    ],

    'marital_status' => [
        'Single' => 'Single',
        'Married' => 'Married',
        'DeFacto' => 'Defacto',
        'Separated' => 'Separated',
        'Divorced' => 'Divorced',
        'Widowed' => 'Widowed',
        'Other' => 'Single',
    ],

];
