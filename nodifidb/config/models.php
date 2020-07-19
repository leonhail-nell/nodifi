<?php

return [
    'central' => [],
    /**
     * !!   Dependencies
     * !    Kinds Seeder Data (nodifidb\database\seeds\data\kinds)
     */
    'tenants' => [

        // FAM ------------------------------------------------------
        'addresses'          => \App\Models\Application\Address::class,
        'applications'       => \App\Models\Application\Application::class,
        'approles'           => \App\Models\Application\Role::class,
        'assets'             => \App\Models\Application\Asset::class,
        'boxes'              => \App\Models\Application\Box::class,
        'businesses'         => \App\Models\Application\Business::class,
        'expenses'           => \App\Models\Application\Expense::class,
        'groups'             => \App\Models\Application\Group::class,
        'incomes'            => \App\Models\Application\Income::class,
        'liabilities'        => \App\Models\Application\Liability::class,
        'loans'              => \App\Models\Application\Loan::class,
        'locations'          => \App\Models\Application\Location::class,
        'occupancies'        => \App\Models\Application\Occupancy::class,
        'people'             => \App\Models\Application\Person::class,
        'purchases'          => \App\Models\Application\Purchase::class,
        'references'         => \App\Models\Application\Reference::class,
        'roles'              => \App\Role::class,
        'kinds'              => \App\Models\Application\Kind::class,
        'users'              => \App\User::class,
        'validations'        => \App\Models\Application\Validation::class,
        'validation-rules'   => \App\Models\Application\ValidationRule::class,
        'visas'              => \App\Models\Application\Visa::class,

        // FLEX ---------------------------------------------------
        'blocks'        => \App\Models\Flex\Block::class,
        'components'    => \App\Models\Flex\Component::class,
        'flows'         => \App\Models\Flex\Flow::class,
        'flow-statuses' => \App\Models\Flex\FlowStatus::class,
        'layouts'       => \App\Models\Flex\Layout::class,
        'settings'      => \App\Models\Flex\Setting::class,
        'spaces'        => \App\Models\Flex\Space::class,
        'steps'         => \App\Models\Flex\Step::class,
        'step-statuses' => \App\Models\Flex\StepStatus::class,
        'subscriptions' => \App\Models\Flex\Subscription::class,
    ],
];
