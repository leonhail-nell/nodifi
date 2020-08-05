<?php

$models = config('models.tenants');
$name = 'liabilities';
$modelClass = null;

foreach ($models as $model) {
    if(($name == $model['name'])){
        $modelClass = $model['class'];
        break;
    }
}

return array([
    'record_type' => (new $modelClass)->getTable(),
    'name' => class_basename($modelClass),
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