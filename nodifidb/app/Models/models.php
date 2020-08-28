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
        'roles' => ['Role', null],
        'users' => ['User', null],
    ],
    'App\Models\Application' => [
        'addresses'         => ['Address'         ,  null],
        'applications'      => ['Application'     ,  null],
        'approles'          => ['Role'            ,  null],
        'assets'            => ['Asset'           ,  null],
        'boxes'             => ['Box'             ,  null],
        'businesses'        => ['Business'        ,  null],
        'expenses'          => ['Expense'         ,  null],
        'fields'            => ['Field'           ,  null],
        'groups'            => ['Group'           ,  null],
        'incomes'           => ['Income'          ,  null],
        'liabilities'       => ['Liability'       ,  null],
        'loans'             => ['Loan'            ,  null],
        'locations'         => ['Location'        ,  null],
        'occupancies'       => ['Occupancy'       ,  null],
        'parts'             => ['Part'            ,  null],
        'people'            => ['Person'          ,  null],
        'purchases'         => ['Purchase'        ,  null],
        'references'        => ['Reference'       ,  null],
        'kinds'             => ['Kind'            ,  null],
        'validations'       => ['Validation'      ,  null],
        'validation-rules'  => ['ValidationRule'  ,  'validation_rules'],
        'visas'             => ['Visa'            ,  null],
    ],
    'App\Models\Flex' => [
        'blocks'        => ['Block'       , null],
        'components'    => ['Component'   , null],
        'flows'         => ['Flow'        , null],
        'flow-statuses' => ['FlowStatus'  , 'flow_statuses'],
        'layouts'       => ['Layout'      , null],
        'settings'      => ['Setting'     , null],
        'spaces'        => ['Space'       , null],
        'steps'         => ['Step'        , null],
        'step-statuses' => ['StepStatus'  , 'step_statuses'],
        'subscriptions' => ['Subscription', null],
    ],
];

foreach ($resources as $modelPath => $models) {
    foreach($models as $resource => $data)
    {
        list($model, $morphMapName) = $data;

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
        ];
    }
}

return $config;