<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Pepper\Mapping;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Serviceability\ApplicantAsset;
use App\Lenders\Integrations\Pepper\Enum\Owner;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use InvalidArgumentException;
use Tests\Unit\Lenders\Pepper\ApplicationSubmission;

uses(ApplicationSubmission::class)->group(
    'Lenders',
    'Lenders-Mapping',
    'Lenders-Submission',
    'Lenders-Pepper',
    'Lenders-Pepper-Mapping',
);

it('returns asset owner if primary applicant', function () {
    $application = Application::factory()
        ->consumerIndividual()
        ->create();

    $application
        ->primaryApplicant()
        ->assets()
        ->delete();

    $newAsset = FinancialObject::empty()
        ->addAsset(Asset::factory()->businessAccount()->create())
        ->attachApplication($application)
        ->attachParty($application->primaryApplicant())
        ->asset;

    tap(ApplicantAsset::fromAsset($newAsset->refresh()), function (ApplicantAsset $asset) {
        $this->assertArrayHasKey('owner', $asset->toArray());
        $this->assertSame(Owner::Primary, $asset->owner);
    });
});

it('returns asset owner if secondary applicant', function () {
    $application = Application::factory()
        ->consumerJoint()
        ->create();

    $application
        ->secondaryPerson()
        ->assets()
        ->delete();

    $newAsset = FinancialObject::empty()
        ->addAsset(Asset::factory()->businessAccount()->create())
        ->attachApplication($application)
        ->attachParty($application->secondaryPerson())
        ->asset;

    tap(ApplicantAsset::fromAsset($newAsset->refresh()), function (ApplicantAsset $asset) {
        $this->assertArrayHasKey('owner', $asset->toArray());
        $this->assertSame(Owner::CoBorrower, $asset->owner);
    });
});

it('fails if the applicant type cannot be resolved', function () {
    $asset = FinancialObject::empty()
        ->addAsset(Asset::factory()
            ->businessAccount()
            ->create()
        )
        ->asset;

    expect(fn () => ApplicantAsset::fromAsset($asset->refresh()))->toThrow(
        InvalidArgumentException::class,
        'Financial object must have an owner.',
    );
});

it('excludes orphaned people when resolving the owner', function () {
    $application = Application::factory()
        ->consumerIndividual()
        ->create();

    $application
        ->primaryApplicant()
        ->assets()
        ->delete();

    $orphan = $application->people()->save(Person::factory()->make());

    $newAsset = FinancialObject::empty()
        ->addAsset(Asset::factory()->businessAccount()->create())
        ->attachApplication($application)
        ->attachParties([
            $application->primaryApplicant(),
            $orphan,
        ])
        ->asset;

    expect(ApplicantAsset::fromAsset($newAsset->refresh()))->owner->toBe(Owner::Primary);
});

it('returns asset owner as joint', function () {
    $application = Application::factory()
        ->consumerJoint()
        ->create();

    $application
        ->secondaryPerson()
        ->assets()
        ->delete();

    $sharedAsset = FinancialObject::empty()
        ->addAsset(Asset::factory()->businessAccount()->create())
        ->attachApplication($application)
        ->attachParties([
            $application->primaryApplicant(),
            $application->secondaryPerson(),
        ])
        ->asset;

    tap(ApplicantAsset::fromAsset($sharedAsset->refresh()), function (ApplicantAsset $asset) {
        $this->assertArrayHasKey('owner', $asset->toArray());
        $this->assertSame(Owner::Joint, $asset->owner);
    });
});

it('resolves the description when the asset type is "other"', function () {
    $asset = Asset::factory()
        ->withApplication()
        ->withPerson(Person::factory()->applicant()->create())
        ->create([
            'kind_id' => Kinds\Asset::managedFunds(),
            'asset_value' => 123.45,
        ]);

    expect(ApplicantAsset::fromAsset($asset))->description->toBe(Kinds\Asset::managedFunds()->label);
    expect(ApplicantAsset::fromAsset($asset)->toArray()['description'])->toBe(Kinds\Asset::managedFunds()->label);
});

it('resolves the asset value', function (?float $value, float $expected) {
    $asset = Asset::factory()
        ->withApplication()
        ->withPerson(Person::factory()->applicant()->create())
        ->create([
            'kind_id' => Kinds\Asset::managedFunds(),
            'asset_value' => $value,
        ]);

    expect(ApplicantAsset::fromAsset($asset)->value)->toBe($expected);
    expect(ApplicantAsset::fromAsset($asset)->toArray()['value'])->toBe($expected);
})->with([
    'round up' => [123.455, 123.46],
    'round down' => [123.454, 123.45],
    'null' => [null, 0.0],
]);
