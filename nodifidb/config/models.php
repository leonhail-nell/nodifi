<?php

return [
    'central' => [],
    /**
     * !!   Dependencies
     * !    Kinds Seeder Data (nodifidb\database\seeds\data\kinds)  
     * !    Relation::MorphMap (nodifidb\app\Providers\AppServiceProvider.php)    
     */
    'tenants' => [
        'addresses'    =>   [
                'class'       => \App\Models\Application\Address::class,
                'foreign_key' => \App\Models\Application\Address::foreignKeyName()
            ],
        
        'applications' =>   [
                'class'       => \App\Models\Application\Application::class,
                'foreign_key' => \App\Models\Application\Application::foreignKeyName()
            ],
        
        'approles' =>   [
                'class'       => \App\Models\Application\Role::class,
                'foreign_key' => \App\Models\Application\Role::foreignKeyName()
            ],
        
        'assets'       =>   [
                'class'       => \App\Models\Application\Asset::class,
                'foreign_key' => \App\Models\Application\Asset::foreignKeyName()
            ],
        
        'boxes'        =>   [
                'class'       => \App\Models\Application\Box::class,
                'foreign_key' => \App\Models\Application\Box::foreignKeyName()
            ],
        
        'businesses'   =>   [
                'class'       => \App\Models\Application\Business::class,
                'foreign_key' => \App\Models\Application\Business::foreignKeyName()
            ],
        
        'expenses'     =>   [
                'class'       => \App\Models\Application\Expense::class,
                'foreign_key' => \App\Models\Application\Expense::foreignKeyName()
            ],
        
        'groups'       =>   [
                'class'       => \App\Models\Application\Group::class,
                'foreign_key' => \App\Models\Application\Group::foreignKeyName()
            ],
        
        'incomes'      =>   [
                'class'       => \App\Models\Application\Income::class,
                'foreign_key' => \App\Models\Application\Income::foreignKeyName()
            ],
        
        'liabilities'  =>   [
                'class'       => \App\Models\Application\Liability::class,
                'foreign_key' => \App\Models\Application\Liability::foreignKeyName()
            ],
        
        'loans'        =>   [
                'class'       => \App\Models\Application\Loan::class,
                'foreign_key' => \App\Models\Application\Loan::foreignKeyName()
            ],
        
        'locations'    =>   [
                'class'       => \App\Models\Application\Location::class,
                'foreign_key' => \App\Models\Application\Location::foreignKeyName()
            ],
        
        'occupancies'  =>   [
                'class'       => \App\Models\Application\Occupancy::class,
                'foreign_key' => \App\Models\Application\Occupancy::foreignKeyName()
            ],
        
        'people'       =>   [
                'class'       => \App\Models\Application\Person::class,
                'foreign_key' => \App\Models\Application\Person::foreignKeyName()
            ],
        
        'purchases'    =>   [
                'class'       => \App\Models\Application\Purchase::class,
                'foreign_key' => \App\Models\Application\Purchase::foreignKeyName()
            ],
        
        'references'   =>   [
                'class'       => \App\Models\Application\Reference::class,
                'foreign_key' => \App\Models\Application\Reference::foreignKeyName()
            ],
        
        'roles'        =>   [
                'class'       => \App\Role::class,
                'foreign_key' => \App\Role::foreignKeyName()
            ],
        
        'kinds'        =>   [
                'class'       => \App\Models\Application\Kind::class,
                'foreign_key' => \App\Models\Application\Kind::foreignKeyName()
            ],
        
        'users'        =>   [
                'class'       => \App\User::class,
                'foreign_key' => \App\User::foreignKeyName()
            ],
        
        'visas'        =>   [
                'class'       => \App\Models\Application\Visa::class,
                'foreign_key' => \App\Models\Application\Visa::foreignKeyName()
            ],
        
        'validations'        =>   [
                'class'       => \App\Models\Application\Validation::class,
                'foreign_key' => \App\Models\Application\Validation::foreignKeyName()
            ],
        
        'validation-rules'        =>   [
                'class'       => \App\Models\Application\ValidationRule::class,
                'foreign_key' => \App\Models\Application\ValidationRule::foreignKeyName()
            ],
            
    ];
];
