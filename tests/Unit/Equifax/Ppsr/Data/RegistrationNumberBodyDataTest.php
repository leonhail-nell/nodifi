<?php

declare(strict_types=1);

use App\Equifax\Enums\SearchMethod;
use App\Equifax\Ppsr\Data\RegistrationNumberBodyData;
use App\Models\Application\EquifaxReport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps registration number body array correctly', function () {
    $equifaxReport = EquifaxReport::factory()
        ->for($user = $this->resolveActor('group_app_manager'))
        ->for($user->defaultGroup)
        ->create([
            'id' => 123,
            'form_request' => [
                'searchMethod' => SearchMethod::RegistrationNumber->value,
                'searchTerm' => 'test-registration-number',
            ],
        ]);

    expect(RegistrationNumberBodyData::fromEquifaxReport($equifaxReport))
        ->toArray()
        ->toMatchSnapshot();
});
