<?php

use App\Http\Helpers\Console;

$config = [
    'models' => [
        'central' => [],
        'tenants' => [],
    ]
];

$resources = [
    'App' => [
        'roles' => ['Role', null, null],
        'users' => ['User', null, null],
    ],
    'App\Models\Application' => [
        'addresses'         => ['Address'         ,  null, '8'],
        'applications'      => ['Application'     ,  null, '1'],
        'approles'          => ['Role'            ,  null, null],
        'assets'            => ['Asset'           ,  null, '10'],
        'boxes'             => ['Box'             ,  null, '14'],
        'businesses'        => ['Business'        ,  null, '5'],
        'expenses'          => ['Expense'         ,  null, '11'],
        'fields'            => ['Field'           ,  null, null],
        'organisations'     => ['Organisation'    ,  null, null],
        'themes'            => ['Theme'           ,  null, null],
        'groups'            => ['Group'           ,  null, null],
        'incomes'           => ['Income'          ,  null, '12'],
        'liabilities'       => ['Liability'       ,  null, '13'],
        'loans'             => ['Loan'            ,  null, '2'],
        'locations'         => ['Location'        ,  null, null],
        'occupancies'       => ['Occupancy'       ,  null, '7'],
        'parts'             => ['Part'            ,  null, '3'],
        'people'            => ['Person'          ,  null, '4'],
        'purchases'         => ['Purchase'        ,  null, '9'],
        'references'        => ['Reference'       ,  null, '6'],
        'kinds'             => ['Kind'            ,  null, null],
        'validations'       => ['Validation'      ,  null, null],
        'validation-rules'  => ['ValidationRule'  ,  'validation_rules', null],
        'visas'             => ['Visa'            ,  null, null],
    ],
    'App\Models\Flex' => [
        'blocks'        => ['Block'       , null, null],
        'components'    => ['Component'   , null, null],
        'flows'         => ['Flow'        , null, null],
        'flow-statuses' => ['FlowStatus'  , 'flow_statuses', null],
        'layouts'       => ['Layout'      , null, null],
        'settings'      => ['Setting'     , null, null],
        'spaces'        => ['Space'       , null, null],
        'steps'         => ['Step'        , null, null],
        'step-statuses' => ['StepStatus'  , 'step_statuses', null],
        'subscriptions' => ['Subscription', null, null],
    ],
    'App\Models\Salesforce' => [
        'salesforce-cases' => ['SalesforceCase'  , 'salesforce_cases', null]
    ],
];

foreach ($resources as $modelPath => $models) {
    foreach($models as $resource => $data)
    {
        list($model, $morphMapName, $referencePrefix) = $data;

        $morphMapName = is_null($morphMapName) ? $resource : $morphMapName;

        $class = "$modelPath\\$model";

        try {
            $foreignKey = $class::foreignKeyName();
        } catch (\Throwable $th) {
            Console::alert("Error: " . $th->getMessage());
            Console::warning("Please check if foreignKeyName() method exists on $class");
            die();
        }

        // Config Structure in models.tenants
        /**
         * [
         *      'resourceName' => [
         *          'name' => name used by morph mapping
         *          'class' => ModelDirPath/ModelName
         *          'foreign_key' => Model Foreign Key
         *      ]
         * ]
         */
        $config['models']['tenants'][$resource] = [
            'name' => $morphMapName,
            'class' => $class,
            'foreign_key' => $foreignKey,
            'reference_prefix' => $referencePrefix,
        ];
    }
}

return $config;