<?php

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
        'addresses'         => ['Address'         ,  null, '08'],
        'applications'      => ['Application'     ,  null, '01'],
        'approles'          => ['Role'            ,  null, null],
        'assets'            => ['Asset'           ,  null, '10'],
        'boxes'             => ['Box'             ,  null, '14'],
        'businesses'        => ['Business'        ,  null, '05'],
        'expenses'          => ['Expense'         ,  null, '11'],
        'fields'            => ['Field'           ,  null, null],
        'groups'            => ['Group'           ,  null, null],
        'incomes'           => ['Income'          ,  null, '12'],
        'liabilities'       => ['Liability'       ,  null, '13'],
        'loans'             => ['Loan'            ,  null, '02'],
        'locations'         => ['Location'        ,  null, null],
        'occupancies'       => ['Occupancy'       ,  null, '07'],
        'parts'             => ['Part'            ,  null, '03'],
        'people'            => ['Person'          ,  null, '04'],
        'purchases'         => ['Purchase'        ,  null, '09'],
        'references'        => ['Reference'       ,  null, '06'],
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
];

foreach ($resources as $modelPath => $models) {
    foreach($models as $resource => $data)
    {
        list($model, $morphMapName, $referencePrefix) = $data;

        $morphMapName = is_null($morphMapName) ? $resource : $morphMapName;

        $class = "$modelPath\\$model";
        $foreignKey = $class::foreignKeyName();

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