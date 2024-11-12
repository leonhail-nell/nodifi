<?php

declare(strict_types=1);

use App\ApplicationForms\Actions\DeletePartsForBusiness;
use App\Models\Application\Application;
use App\Models\Application\Business;

use App\Models\Application\Part;
use App\Nodifi\Enum\Kinds\Business as KindsBusiness;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('it removes the linked parts to the business', function () {
    $application = Application::factory()->commercialTrustIndividualTrustee()->create();
    $business = $application->primaryBusiness();

    expect(Part::where('parent_partable_id', $business->id)->count())->toBe(3);

    app(DeletePartsForBusiness::class)->__invoke(
        business: $business,
        kind: KindsBusiness::partnership(),
    );

    expect(Part::where('parent_partable_id', $business->id)->count())->toBe(0);
});

it('will not throw an error if there is no related parts to delete', function () {
    $part = Part::factory()->withApplication()->individualPriority1()->create();
    $part->child()->associate($business = Business::factory()->commercialCompany()->create())->save();

    expect(Part::where('parent_partable_id', $part->child->id)->count())->toBe(0);

    app(DeletePartsForBusiness::class)->__invoke(
        business: $business,
        kind: KindsBusiness::partnership(),
    );

    expect($part->count())->toBe(1);
});

it('will not delete the part if kind is null', function () {
    $application = Application::factory()->commercialPartnership()->create();
    $business = $application->primaryBusiness();

    expect(Part::where('parent_partable_id', $business->id)->count())->toBe(1);

    app(DeletePartsForBusiness::class)->__invoke(
        business: $business,
        kind: null,
    );

    expect(Part::where('parent_partable_id', $business->id)->count())->toBe(1);
});
