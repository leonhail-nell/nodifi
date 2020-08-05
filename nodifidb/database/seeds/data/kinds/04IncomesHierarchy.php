<?php

$models = config('models.tenants');
$name = 'incomes';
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
            'name' => 'Centrelink',
            'children' => array(
                ['name' => 'Age Pension'],
                ['name' => 'Carer Allowance'],
                ['name' => 'Child Care Benefit'],
                ['name' => 'Defence Service Pension'],
                ['name' => 'Disability Support Pension'],
                ['name' => 'Family Allowance'],
                ['name' => 'Family Tax Benefit'],
                ['name' => 'Newstart'],
                ['name' => 'Other Benefits'],
                ['name' => 'Parenting Payments'],
                ['name' => 'Widows Allowance'],
                ['name' => 'Youth Allowance'],
            )
        ],
        [
            'name' => 'Child Support'
        ],
        [
            'name' => 'Company Director'
        ],
        [
            'name' => 'Investment Income',
            'children' => array(
                ['name' => 'Dividends'],
                ['name' => 'Other Investment'],
                ['name' => 'Private Pension'],
                ['name' => 'Rental Income'],
                ['name' => 'Superannuation'],
            )
        ],
        [
            'name' => 'No Income'
        ],
        [
            'name' => 'Other Income',
            'children' => array(
                ['name' => 'Income Protection Payment'],
                ['name' => 'Other Income'],
                ['name' => 'Workers Compensation'],
            )
        ],
        [
            'name' => 'PAYG Employment'
        ],
        [
            'name' => 'Self-Employed'
        ],
    )
]);