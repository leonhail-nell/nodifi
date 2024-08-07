<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact\CurrentAddress;
use Tests\Unit\Lixi\Resource\Mapping;

uses(Mapping::class)
    ->group('Lixi', 'Lixi-Action');

it('correctly maps a current address', function () {
    $address = new CurrentAddress($this->fixture('current-address'));

    expect($address->toNodifi())->toBe([
        'residential_situation' => 'Renter - Agent',
        'occupancy_situation' => 'Current',
        'start_date' => '2012-04-01',
    ]);
});

it('fingerprints a address', function () {
    $address = new CurrentAddress([
        '@HousingStatus' => 'Boarding',
        '@StartDate' => '2005-01-01',
        '@x_ResidentialAddress' => 'Address_6460323',
        'Duration' => [
            '@Length' => 161,
            '@Units' => 'Months',
        ],
    ]);

    expect($address->fingerprint())->toBe('be37979244b89813b677a0fa5190ad25b1b97c26');
});
