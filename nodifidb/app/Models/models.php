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
        'roles'       => ['Role', null, '15'],
        'users'       => ['User', null, '16'],
        'permissions' => ['Permission', null, '17'],
        // 'user-preferences' => ['UserPreference', null, null],
    ],
    'App\Models\Application' => [
        'addresses'          => ['Address'         ,  null, '8'],
        'applications'       => ['Application'     ,  null, '1'],
        'approles'           => ['Role'            ,  null, null],
        'assets'             => ['Asset'           ,  null, '10'],
        'boxes'              => ['Box'             ,  null, '14'],
        'businesses'         => ['Business'        ,  null, '5'],
        'calculations'       => ['Calculation'     ,  null, '40'],
        'expenses'           => ['Expense'         ,  null, '11'],
        'fields'             => ['Field'           ,  null, '18'],
        'organisations'      => ['Organisation'    ,  null, '19'],
        'themes'             => ['Theme'           ,  null, '20'],
        'groups'             => ['Group'           ,  null, '21'],
        'incomes'            => ['Income'          ,  null, '12'],
        'liabilities'        => ['Liability'       ,  null, '13'],
        'loans'              => ['Loan'            ,  null, '2'],
        'locations'          => ['Location'        ,  null, '22'],
        'occupancies'        => ['Occupancy'       ,  null, '7'],
        'parts'              => ['Part'            ,  null, '3'],
        'people'             => ['Person'          ,  null, '4'],
        'purchases'          => ['Purchase'        ,  null, '9'],
        'references'         => ['Reference'       ,  null, '6'],
        'kinds'              => ['Kind'            ,  null, '23'],
        'validations'        => ['Validation'      ,  null, '24'],
        'validation-rules'   => ['ValidationRule'  ,  'validation_rules', '25'],
        'visas'              => ['Visa'            ,  null, '26'],
        'subs'               => ['Sub'             ,  null, '37'],
        'bids'               => ['Bid'             ,  null, '38'],
        'bid-lenders'        => ['BidLender'       ,  'bid_lenders', '39'],
        'leads'              => ['Lead'            ,  null, '41'],
        'user-settings'      => ['UserSetting'     ,  null, '42'],
        'quotes'             => ['Quote'           ,  null, '43'],
        'quote-settings'     => ['QuoteSetting'    ,  null, '44'],
        'softwares'          => ['Software'        ,  null, '45'],
        'mappings'           => ['Mapping'         ,  null, '46'],
        'mapping-results'    => ['MappingResult'   ,  null, '48'],
        'file-notes'         => ['FileNote'        ,  null, '49'],
        'events'             => ['Event'           ,  null, '50'],
        'event-logs'         => ['EventLog'        ,  null, '51'],
        'lender-subs'        => ['LenderSub' ,  null, '55'],
        'terms'              => ['Term'            ,  null, '56'],
        'term-groups'        => ['TermGroup'       ,  null, '57'],
        'commitments'        => ['Commitment'      ,  null, '58']

    ],
    
    'App\Models\Application\Auxiliary\Plenti' => [
        'aux-plenti-people'  => ['Person' ,  null, '52'],
        'aux-plenti-loans'   => ['Loan'   ,  null, '53'],
        'aux-plenti-incomes' => ['Income' ,  null, '54']
    ],
    
    'App\Models\Application\Auxiliary\NowFinance' => [
        'aux-now-finance-expenses'  => ['Expense' ,  null, '59']
    ],
    
    'App\Models\Flex' => [
        'blocks'        => ['Block'       , null, '27'],
        'components'    => ['Component'   , null, '28'],
        'flows'         => ['Flow'        , null, '29'],
        'flow-statuses' => ['FlowStatus'  , 'flow_statuses', '30'],
        'layouts'       => ['Layout'      , null, '31'],
        'settings'      => ['Setting'     , null, '32'],
        'spaces'        => ['Space'       , null, '33'],
        'steps'         => ['Step'        , null, '34'],
        'step-statuses' => ['StepStatus'  , 'step_statuses', '35'],
        'subscriptions' => ['Subscription', null, '36'],
        'states'        => ['State'       , null, null],
        'state-types'   => ['StateType'   , 'state_types', null],
        'methods'       => ['Method'      , null, null],
        'method-types'  => ['MethodType'  , 'method_types', null],
        'tags'          => ['Tag'         , null, null],
    ],
];

foreach ($resources as $modelPath => $models)
{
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