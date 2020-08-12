<?php

use App\Http\Helpers\JsonApi\Resources;

$resourceType = 'expenses';

return array([
    'record_type' => Resources::getTable($resourceType),
    'name' => class_basename(Resources::getClass($resourceType)),
    'children' => array(
        [
            'name' => 'Accommodation Expense',
            'children' => array(
                ['name' => 'Boarder'],
                ['name' => 'Employer Provided'],
                ['name' => 'Living With Parents'],
                ['name' => 'Mortgage - Owner Occupied'],
                ['name' => 'Own Outright'],
                ['name' => 'Renter - Agent'],
                ['name' => 'Renter - Private'],
            )
        ],
        [
            'name' => 'Card & Credit Payment',
            'children' => array(
                ['name' => 'Credit Card'],
                ['name' => 'Fuel Card'],
                ['name' => 'Line Of Credit - Unsecured'],
                ['name' => 'Overdraft'],
                ['name' => 'Store Card'],
            )
        ],
        [
            'name' => 'Living Expenses'
        ],
        [
            'name' => 'Loan Payment - Asset Finance',
            'children' => array(
                ['name' => 'Car Loan'],
                ['name' => 'Equipment Finance'],
                ['name' => 'Novated Lease'],
                ['name' => 'Other Asset Loan'],
            )
        ],
        [
            'name' => 'Loan Payment - Other',
            'children' => array(
                ['name' => 'Interest-Free Finance'],
                ['name' => 'Loan as Guarantor'],
                ['name' => 'Other Loan'],
                ['name' => 'Pay-Day Loan'],
                ['name' => 'Unsecured Personal Loan'],
            )
        ],
        [
            'name' => 'Loan Payment - Property Investment',
            'children' => array(
                ['name' => 'Line of Credit - Secured'],
                ['name' => 'Mortgage - Investment'],
            )
        ],
        [
            'name' => 'Other Expense',
            'children' => array(
                ['name' => 'HECS-Help'],
                ['name' => 'Other Expense'],
                ['name' => 'Outstanding Taxation'],
            )
        ],
    )
]);