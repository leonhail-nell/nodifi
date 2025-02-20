<?php

declare(strict_types=1);

use App\Equifax\CompanyFileCurrent\Data\Responses\CourtDetailData;
use App\Equifax\Enums\State;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-CompanyFileCurrent');

it('maps court details correctly', function () {
    $array = [
        'ns7:court-type' => [
            '_attributes' => [
                'description' => 'Test Court',
            ],
            '_value' => 'TC',
        ],
        'ns7:court-state' => [
            '_attributes' => [
                'description' => 'New South Wales',
            ],
            '_value' => 'NSW',
        ],
        'ns7:application-number' => '123',
        'ns7:application-year' => '2024',
    ];

    expect(CourtDetailData::fromArray($array))
        ->toBeInstanceOf(CourtDetailData::class)
        ->description->toBe('Test Court')
        ->state->toBe(State::NewSouthWales)
        ->applicationNumber->toBe('123')
        ->applicationYear->toBe('2024');
});
