<?php

return [
    'central' => [],
    /**
     * !!   Dependencies
     * !    Kinds Seeder Data (nodifidb\database\seeds\data\kinds)  
     * !    Relation::MorphMap (nodifidb\app\Providers\AppServiceProvider.php)    
     */
    'tenants' => [
            [
                'name'        => 'addresses',
                'class'       => \App\Models\Application\Address::class,
                'foreign_key' => \App\Models\Application\Address::foreignKeyName()
            ],
        
            [
                'name'        => 'applications',
                'class'       => \App\Models\Application\Application::class,
                'foreign_key' => \App\Models\Application\Application::foreignKeyName()
            ],
        
            [
                'name'        => 'approles',
                'class'       => \App\Models\Application\Role::class,
                'foreign_key' => \App\Models\Application\Role::foreignKeyName()
            ],
        
            [
                'name'        => 'assets',
                'class'       => \App\Models\Application\Asset::class,
                'foreign_key' => \App\Models\Application\Asset::foreignKeyName()
            ],
        
            [
                'name'        => 'boxes',
                'class'       => \App\Models\Application\Box::class,
                'foreign_key' => \App\Models\Application\Box::foreignKeyName()
            ],
        
            [
                'name'        => 'businesses',
                'class'       => \App\Models\Application\Business::class,
                'foreign_key' => \App\Models\Application\Business::foreignKeyName()
            ],
        
            [
                'name'        => 'expenses',
                'class'       => \App\Models\Application\Expense::class,
                'foreign_key' => \App\Models\Application\Expense::foreignKeyName()
            ],
        
            [
                'name'        => 'groups',
                'class'       => \App\Models\Application\Group::class,
                'foreign_key' => \App\Models\Application\Group::foreignKeyName()
            ],
        
            [
                'name'        => 'incomes',
                'class'       => \App\Models\Application\Income::class,
                'foreign_key' => \App\Models\Application\Income::foreignKeyName()
            ],
        
            [
                'name'        => 'liabilities',
                'class'       => \App\Models\Application\Liability::class,
                'foreign_key' => \App\Models\Application\Liability::foreignKeyName()
            ],
        
            [
                'name'        => 'loans',
                'class'       => \App\Models\Application\Loan::class,
                'foreign_key' => \App\Models\Application\Loan::foreignKeyName()
            ],
        
            [
                'name'        => 'locations',
                'class'       => \App\Models\Application\Location::class,
                'foreign_key' => \App\Models\Application\Location::foreignKeyName()
            ],
        
            [
                'name'        => 'occupancies',
                'class'       => \App\Models\Application\Occupancy::class,
                'foreign_key' => \App\Models\Application\Occupancy::foreignKeyName()
            ],
        
            [
                'name'        => 'people',
                'class'       => \App\Models\Application\Person::class,
                'foreign_key' => \App\Models\Application\Person::foreignKeyName()
            ],
        
            [
                'name'        => 'purchases',
                'class'       => \App\Models\Application\Purchase::class,
                'foreign_key' => \App\Models\Application\Purchase::foreignKeyName()
            ],
        
            [
                'name'        => 'references',
                'class'       => \App\Models\Application\Reference::class,
                'foreign_key' => \App\Models\Application\Reference::foreignKeyName()
            ],
        
            [
                'name'        => 'roles',
                'class'       => \App\Role::class,
                'foreign_key' => \App\Role::foreignKeyName()
            ],
        
            [
                'name'        => 'kinds',
                'class'       => \App\Models\Application\Kind::class,
                'foreign_key' => \App\Models\Application\Kind::foreignKeyName()
            ],
        
            [
                'name'        => 'users',
                'class'       => \App\User::class,
                'foreign_key' => \App\User::foreignKeyName()
            ],
        
            [
                'name'        => 'visas',
                'class'       => \App\Models\Application\Visa::class,
                'foreign_key' => \App\Models\Application\Visa::foreignKeyName()
            ],
        
            [
                'name'        => 'validations',
                'class'       => \App\Models\Application\Validation::class,
                'foreign_key' => \App\Models\Application\Validation::foreignKeyName()
            ],
        
            [
                'name'        => 'validation-rules',
                'class'       => \App\Models\Application\ValidationRule::class,
                'foreign_key' => \App\Models\Application\ValidationRule::foreignKeyName()
            ],
            
    ]
];
