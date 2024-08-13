<?php

declare(strict_types=1);

use App\Equifax\Data\ScoreSeeker\CurrentNameData;
use Spatie\LaravelData\Optional;
use Tests\Fakes\Equifax\FakeScoreSeekerRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps current name data correctly', function () {
    expect(CurrentNameData::from(new FakeScoreSeekerRequest()))
        ->toArray()->toMatchSnapshot()

        ->familyName->toBe('Hunt')
        ->firstGivenName->toBe('Anne')
        ->otherGivenName->toBe('Smith');
});

it('can omit other given name', function (?string $otherGivenName) {
    $data = CurrentNameData::from(new FakeScoreSeekerRequest([
        'otherGivenName' => $otherGivenName,
    ]));

    expect($data)
        ->otherGivenName->toBeInstanceOf(Optional::class)
        ->and($data->toArray())
        ->not->toHaveKey('scor:other-given-name');
})->with([
    'Null input' => [null],
    'Empty input' => [''],
    'Only whitespace' => [' '],
]);
