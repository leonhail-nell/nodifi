<?php

// * Plenti Nodifi value => API value

return [

    'residential_status' => [
        'Mortgage - Owner Occupied' => 'mortgaged',
        'Own Outright' => 'owner',
        'Employer Provided' => 'other',
        'Renter - Agent' => 'renting',
        'Renter - Private' => 'renting',
        'Living With Parents' => 'boarding_with_parents',
        'Boarder' => 'boarding_other',
    ],
    'gender' => [
        'Female' => 'f',
        'Male' => 'm',
    ],
    'marital_status' => [
        'Single' => 'single',
        'Married' => 'married',
        'DeFacto' => 'de_facto',
        'Separated' => 'separated',
        'Divorced' => 'divorced',
        'Widowed' => 'widowed',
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
    'employment_status' => [
        'Full-Time' => 'permanent',
        'Part-Time' => 'part_time',
        'Contract' => 'casual',
        'Self-Employed - Other' => 'self_employed',
        'Self-Employed - Company' => 'self_employed',
        'Self-Employed - Sole-Trader' => 'self_employed',
        'Not Gainfully Employed' => 'other',
        'Casual' => 'casual',
        'Other Income' => 'other',
    ],
    'income_frequency' => [
        'Weekly' => 'weekly',
        'Fortnightly' => 'fortnightly',
        'Monthly' => 'monthly',
        'Annual' => '',
    ],
    'billing_frequency' => [
        'Weekly' => 'weekly',
        'Fortnightly' => 'fortnightly',
        'Monthly' => 'weekly',
        'Annual' => '',
    ],
    'loan_purpose' => [
        'Debt Consolidation' => 'Debt Consolidation',
        'Education' => 'Educational Expenses',
        'Funeral Expenses' => 'Funeral Expenses',
        'Furniture and Appliances' => 'Household Furnishings',
        'Home Improvements' => 'Home Improvements',
        'Medical Expenses' => 'Medical Expenses',
        'Motor or Leisure Vehicle' => 'Other Vehicle Purchase',
        'Other' => 'Other',
        'Solar Energy' => 'Other',
        'Tax Debt' => 'Other',
        'Travel Vehicle' => 'Travel',
        'Repairs' => 'Other',
        'Wedding' => 'Wedding Expenses',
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
        'Outside Australia' => null,
    ],
    'street' => ['ALLEY', 'ALLY', 'APPROACH', 'APP', 'ARCADE', 'ARC', 'AVENUE', 'AVE', 'BOULEVARD', 'BVD', 'BLVD', 'BROW', 'BYPASS', 'BYPA', 'CAUSEWAY', 'CWAY', 'CIRCUIT', 'CCT', 'CIRCUS', 'CIRC', 'CLOSE', 'CL', 'COPSE', 'CPSE', 'CORNER', 'CNR', 'COVE', 'COURT', 'CT', 'CRESCENT', 'CRES', 'DRIVE', 'DR', 'ELBOW', 'ELB', 'END', 'ESPLANADE', 'ESP', 'FLAT', 'FREEWAY', 'FWAY', 'FRONTAGE', 'FRNT', 'GARDENS', 'GDNS', 'GLADE', 'GLD', 'GLEN', 'GREEN', 'GRN', 'GROVE', 'GR', 'HEIGHTS', 'HTS', 'HIGHWAY', 'HWY', 'LANE', 'LN', 'LINK', 'LOOP', 'MALL', 'MEWS', 'PACKET', 'PCKT', 'PARADE', 'PDE', 'PARK', 'PARKWAY', 'PKWY', 'PLACE', 'PL', 'PROMENADE', 'PROM', 'RESERVE', 'RES', 'RIDGE', 'RDGE', 'RISE', 'ROAD', 'RD', 'ROW', 'SQUARE', 'SQ', 'STREET', 'ST', 'STRIP', 'STRP', 'TARN', 'TERRACE', 'TCE', 'THOROUGHFARE', 'TFRE', 'TRACK', 'TRAC', 'TRUNKWAY', 'TWAY', 'VIEW', 'VISTA', 'VSTA', 'WALK', 'WAY', 'WALKWAY', 'WWAY', 'YARD'],

    'monthly_rental_repayments' => ['Boarder', 'Employer Provided', 'Living With Parents', 'Renter - Agent', 'Renter - Private'],
    'mortgage_repayment_periodic_amount' => ['Mortgage - Investment', 'Mortgage - Owner Occupied'],

    'credit_card_limit' => ['Credit Card', 'Fuel Card', 'Store Card'],
    'credit_card_balance' => ['Credit Card', 'Fuel Card', 'Store Card'],

    'other_loan_repayment_periodic_amount' => ['Novated Lease', 'Other Asset Loan', 'Interest-Free (non-card)', 'Loan as Guarantor', 'Other Loan', 'Pay-Day Loan', 'Unsecured Personal Loan', 'Line of Credit - Secured', 'HECS-HELP', 'Other Liability', 'Outstanding Taxation', 'Line of Credit - Unsecured', 'Overdraft', 'Car Loan'],

    'other_loan_current_balance' => ['Novated Lease', 'Other Asset Loan', 'Interest-Free (non-card)', 'Loan as Guarantor', 'Other Loan', 'Pay-Day Loan', 'Unsecured Personal Loan', 'Line of Credit - Secured', 'HECS-HELP', 'Other Liability', 'Outstanding Taxation', 'Line of Credit - Unsecured', 'Overdraft', 'Car Loan'],

    'mortgage_current_balance' => ['Mortgage - Investment', 'Mortgage - Owner Occupied'],
    
    'access_seeker_authorisation' => [
        'individual' => 'now-access-001',
        'joint'      => 'now-access-002'
    ],
    
    'accuracy_acknowledgement' => [
        'individual' => 'now-accuracy-001',
        'joint'      => 'now-accuracy-002'
    ],
    
    'privacy_consent_provided' => [
        'individual' => 'now-privacy-001',
        'joint'      => 'now-privacy-002'
    ],
    
    'discretionary_expenses_acknowledgement' => [
        'individual' => 'now-discretionary-expenses-001',
        'joint'      => 'now-discretionary-expenses-002'
    ],
    
    'electronic_communication_acknowledgement' => [
        'individual' => 'now-electronic-communication-001',
        'joint'      => 'now-electronic-communication-002'
    ],
    
    'equifax_ve_acknowledgement' => [
        'individual' => 'now-equifax-verification-exchange-001',
        'joint'      => 'now-equifax-verification-exchange-002'
    ],

];
