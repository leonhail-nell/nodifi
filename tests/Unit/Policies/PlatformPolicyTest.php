<?php

declare(strict_types=1);

use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Policy');

it('prevents the user from accessing AFX resources if crm is set', function () {
    expect($this->resolveActor('admin'))
        ->can('accessNodifi')
        ->toBeTrue()
        ->can('accessAfx')
        ->toBeFalse();
});

it('prevents the user from accessing Nodifi resources if crm is null', function () {
    $actor = $this->resolveActor('admin');

    $actor->defaultGroup()->update(['crm' => null]);

    expect($actor)
        ->can('accessNodifi')
        ->toBeFalse()
        ->can('accessAfx')
        ->toBeTrue();
});
