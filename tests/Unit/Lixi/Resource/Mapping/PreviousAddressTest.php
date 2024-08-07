<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact\PreviousAddress;
use Tests\Unit\Lixi\Resource\Mapping;

uses(Mapping::class)
    ->group('Lixi', 'Lixi-Mapping');

it('correctly maps previous address', function () {
    $address = new PreviousAddress($this->fixture('previous-address'));

    expect($address->toNodifi())->toBe([
        'residential_situation' => 'Renter - Agent',
        'occupancy_situation' => 'Previous',
        'start_date' => '2012-04-01',
        'end_date' => '2020-03-31',
    ]);
});

it('fingerprints a address', function () {
    $address = new PreviousAddress([
        '@EndDate' => '2018-06-01',
        '@HousingStatus' => 'Boarding',
        '@StartDate' => '2005-01-01',
        '@x_ResidentialAddress' => 'Address_6460323',
        'Duration' => [
            '@Length' => 161,
            '@Units' => 'Months',
        ],
    ]);

    expect($address->fingerprint())->toBe('e69451ea029691ee137837cae08fe54abe168edc');
});
