<?php

declare(strict_types=1);

use App\Equifax\Data\ScoreSeeker\CurrentNameData;
use Tests\Fakes\Equifax\FakeScoreSeekerRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps current name data correctly', function () {
    expect(CurrentNameData::from(new FakeScoreSeekerRequest))
        ->toArray()->toMatchSnapshot()

        ->familyName->toBe('Hunt')
        ->firstGivenName->toBe('Anne')
        ->otherGivenName->toBe('Smith');
});

it('maps current name without other given name', function () {
    $request = new FakeScoreSeekerRequest([
        'otherGivenName' => null,
    ]);

    expect(CurrentNameData::from($request))
        ->otherGivenName->toBeNull();
});
