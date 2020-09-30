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

$config["mapColumns"] = [
        
    "loan_product" => [
        "resource" => "loan",
        "field" => null,
        "function" => "getLoanProduct"
    ],
    "term_requested" => [
        "resource" => "loan",
        "field" => "quoted_term_months",
        "function" => null
    ],
    "balloon_requested" => [
        "resource" => "loan",
        "field" => "quoted_balloon",
        "function" => null
    ],
    "vendor_type" => [
        "resource" => "loan",
        "field" => "sale_type",
        "function" => null
    ],
    "payment_terms" => [
        "resource" => "loan",
        "field" => "quoted_payment_terms",
        "function" => null
    ],
    "requested_broker_fee" => [
        "resource" => "loan",
        "field" => "quoted_broker_fee",
        "function" => null
    ],
    "requested_writing_fee" => [
        "resource" => "loan",
        "field" => "quoted_customer_fee",
        "function" => null
    ],
    
    "asset_type" => [
        "resource" => "purchases",
        "field" => "kind_id",
        "function" => "getKindName"
    ],
    "sub_asset_type" => [
        "resource" => "purchases",
        "field" => "kind_id",
        "function" => "getKindName"
    ],
    
    "client_age" => [
        "resource" => "people",
        "field" => "date_of_birth",
        "function" => "getClientAge"
    ],
    "date_of_birth" => [
        "resource" => "people",
        "field" => "date_of_birth",
        "function" => null
    ],
    "credit_history" => [
        "resource" => "people",
        "field" => "credit_status",
        "function" => null
    ],
    "previous_bankrupt" => [
        "resource" => "people",
        "field" => "previous_bankrupt",
        "function" => null
    ],
    
    
];

return $config;