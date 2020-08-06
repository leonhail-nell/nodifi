<?php

use App\Http\Helpers\JsonApi\Resources;

$resourceType = 'liabilities';

return array([
    'record_type' => Resources::getTable($resourceType),
    'name' => class_basename(Resources::getClass($resourceType)),
    'children' => array(
        [
            'name' => 'Cards & Credit',
            'children' => array(
                ['name' => 'Credit Card'],
                ['name' => 'Fuel Card'],
                ['name' => 'Line of Credit - Unsecured'],
                ['name' => 'Overdraft'],
                ['name' => 'Store Card'],
            )
        ],
        [
            'name' => 'Loan - Asset',
            'children' => array(
                ['name' => 'Car Loan'],
                ['name' => 'Novated Lease'],
                ['name' => 'Other Asset Loan'],
            )
        ],
        [
            'name' => 'Loan - Other',
            'children' => array(
                ['name' => 'Interest-Free (non-card)'],
                ['name' => 'Loan as Guarantor'],
                ['name' => 'Other Loan'],
                ['name' => 'Pay-Day Loan'],
                ['name' => 'Unsecured Personal Loan'],
            )
        ],
        [
            'name' => 'Loan - Real Estate',
            'children' => array(
                ['name' => 'Line of Credit - Secured'],
                ['name' => 'Mortgage - Investment'],
                ['name' => 'Mortgage - Owner Occupied'],
            )
        ],
        [
            'name' => 'Other Liability',
            'children' => array(
                ['name' => 'HECS-HELP'],
                ['name' => 'Other Liability'],
                ['name' => 'Outstanding Taxation'],
            )
        ],
    )
]);