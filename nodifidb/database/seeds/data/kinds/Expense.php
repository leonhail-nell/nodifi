<?php

return array(

    'resource' => 'expenses',

    // Head
    ['id' => '1', 'name' => '' /* will be added in the seeder */],

    // Accommodation Expense Family
    ['id' => '2', 'parent_kind_id' => '1', 'name' => 'Accommodation Expense'],
    ['id' => '3', 'parent_kind_id' => '2', 'name' => 'Boarder'],
    ['id' => '4', 'parent_kind_id' => '2', 'name' => 'Employer Provided'],
    ['id' => '5', 'parent_kind_id' => '2', 'name' => 'Living With Parents'],
    ['id' => '6', 'parent_kind_id' => '2', 'name' => 'Mortgage - Owner Occupied'],
    ['id' => '7', 'parent_kind_id' => '2', 'name' => 'Own Outright'],
    ['id' => '8', 'parent_kind_id' => '2', 'name' => 'Renter - Agent'],
    ['id' => '9', 'parent_kind_id' => '2', 'name' => 'Renter - Private'],

    // Card & Credit Payment Family
    ['id' => '10', 'parent_kind_id' => '1',  'name' => 'Card & Credit Payment'],
    ['id' => '11', 'parent_kind_id' => '10', 'name' => 'Credit Card'],
    ['id' => '12', 'parent_kind_id' => '10', 'name' => 'Fuel Card'],
    ['id' => '13', 'parent_kind_id' => '10', 'name' => 'Line Of Credit - Unsecured'],
    ['id' => '14', 'parent_kind_id' => '10', 'name' => 'Overdraft'],
    ['id' => '15', 'parent_kind_id' => '10', 'name' => 'Store Card'],

    // Living Expenses
    ['id' => '16', 'parent_kind_id' => '1', 'name' => 'Living Expenses'],

    // Loan Payment - Asset Finance Family
    ['id' => '17', 'parent_kind_id' => '1',  'name' => 'Loan Payment - Asset Finance'],
    ['id' => '18', 'parent_kind_id' => '17', 'name' => 'Car Loan'],
    ['id' => '19', 'parent_kind_id' => '17', 'name' => 'Equipment Finance'],
    ['id' => '20', 'parent_kind_id' => '17', 'name' => 'Novated Lease'],
    ['id' => '21', 'parent_kind_id' => '17', 'name' => 'Other Asset Loan'],

    // Loan Payment - Other Family
    ['id' => '22', 'parent_kind_id' => '1',  'name' => 'Loan Payment - Other'],
    ['id' => '23', 'parent_kind_id' => '22', 'name' => 'Interest-Free Finance'],
    ['id' => '24', 'parent_kind_id' => '22', 'name' => 'Loan as Guarantor'],
    ['id' => '25', 'parent_kind_id' => '22', 'name' => 'Other Loan'],
    ['id' => '26', 'parent_kind_id' => '22', 'name' => 'Pay-Day Loan'],
    ['id' => '27', 'parent_kind_id' => '22', 'name' => 'Unsecured Personal Loan'],

    // Loan Payment - Property Investment Family
    ['id' => '28', 'parent_kind_id' => '1',  'name' => 'Loan Payment - Property Investment'],
    ['id' => '29', 'parent_kind_id' => '28', 'name' => 'Line of Credit - Secured'],
    ['id' => '30', 'parent_kind_id' => '28', 'name' => 'Mortgage - Investment'],

    // Other Expense Family
    ['id' => '31', 'parent_kind_id' => '1',  'name' => 'Other Expense'],
    ['id' => '32', 'parent_kind_id' => '31', 'name' => 'HECS-Help'],
    ['id' => '33', 'parent_kind_id' => '31', 'name' => 'Other Expense'],
    ['id' => '34', 'parent_kind_id' => '31', 'name' => 'Outstanding Taxation'],
);