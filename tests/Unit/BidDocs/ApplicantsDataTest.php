<?php

declare(strict_types=1);

use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Occupancy;
use App\Traits\BidPDF;
use Tests\Concerns\MatchesSnapshots;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    BidPDF::class,
    MatchesSnapshots::class
);

it('returns applicants details', function () {
    $application = Application::factory()->consumerNonBorrowingSpouse()->create();
    ($primary = $application->primaryApplicant())->occupancies()->delete();
    ($nonBS = $application->getNonBorrower())->occupancies()->delete();

    $primary->update([
        'first_name' => 'Nezuko',
        'last_name' => 'Kamado',
        'email' => 'nezuko@demonslayer.com',
    ]);
    $primary->occupancies()->save(
        Occupancy::factory()
            ->for(Address::factory()->create([
                'street_number' => '31/266',
                'street_name' => 'Marion',
                'street_type' => 'Road',
                'suburb' => 'Netley',
                'state' => 'SA',
                'country' => 'Australia',
                'postcode' => '5000',
            ]))
            ->current()
            ->create()
    );

    $nonBS->update([
        'first_name' => 'Tanjiro',
        'last_name' => 'Kamado',
        'email' => 'tanj@demonslayer.com',
    ]);
    $nonBS->occupancies()->save(
        Occupancy::factory()
            ->for(Address::factory()->create([
                'street_number' => '31/266',
                'street_name' => 'Marion',
                'street_type' => 'Road',
                'suburb' => 'Netley',
                'state' => 'SA',
                'country' => 'Australia',
                'postcode' => '5000',
            ]))
            ->current()
            ->create()
    );

    expect($this->getApplicants($application))
        ->toMatchSnapshot()
        ->toEqualCanonicalizing([
            'borrower' => [
                [
                    'firstname' => 'Nezuko',
                    'lastname' => 'Kamado',
                    'address' => '31/266 Marion Road Netley SA 5000 Australia',
                    'email' => 'nezuko@demonslayer.com',
                    'type' => 'borrower',
                ],
            ],
            'non-borrower' => [
                [
                    'firstname' => 'Tanjiro',
                    'lastname' => 'Kamado',
                    'address' => '31/266 Marion Road Netley SA 5000 Australia',
                    'email' => 'tanj@demonslayer.com',
                    'type' => 'non-borrower',
                ],
            ],
        ]);
});

it('correctly splits the borrower and non borrower applicants', function () {
    $application = Application::factory()->consumerNonBorrowingSpouse()->create();
    $application->primaryApplicant()->occupancies()->delete();
    $application->getNonBorrower()->occupancies()->delete();

    $application->primaryApplicant()->occupancies()->save(
        Occupancy::factory()
            ->for(Address::factory()->create())
            ->current()
            ->create()
    );

    $application->getNonBorrower()->occupancies()->save(
        Occupancy::factory()
            ->for(Address::factory()->create())
            ->current()
            ->create()
    );

    expect($this->getApplicants($application))
        ->toHaveLength(2)
        ->toHaveKey('borrower')
        ->toHaveKey('non-borrower');
});

it('correctly gets multiple borrower applicants', function () {
    $application = Application::factory()->consumerJoint()->create();
    ($primary = $application->people->first->isPrimaryApplicant())->occupancies()->delete();
    ($secondary = $application->people->first->isNonPrimaryApplicant())->occupancies()->delete();

    $primary->occupancies()->save(
        Occupancy::factory()
            ->for(Address::factory()->create())
            ->current()
            ->create()
    );

    $secondary->occupancies()->save(
        Occupancy::factory()
            ->for(Address::factory()->create())
            ->current()
            ->create()
    );

    expect($this->getApplicants($application)['borrower'])->toHaveLength(2);
});

it('returns correctly gets the applicant addresses', function () {
    $application = Application::factory()->consumerIndividual()->create();

    $application->primaryApplicant()->occupancies->first->isCurrent()->address->update([
        'street_number' => '31/266',
        'street_name' => 'Marion',
        'street_type' => 'Road',
        'suburb' => 'Netley',
        'state' => 'SA',
        'country' => 'Australia',
        'postcode' => '5000',
    ]);

    expect($this->getApplicants($application)['borrower'][0]['address'])->toBe('31/266 Marion Road Netley SA 5000 Australia');
});
