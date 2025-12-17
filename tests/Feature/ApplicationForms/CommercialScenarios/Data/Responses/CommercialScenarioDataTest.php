<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use App\ApplicationForms\CommercialScenarios\Data\Responses\CommercialScenarioData;
use App\Enums\CommercialLending\DebtServicingMethod;
use App\Models\Application\Application;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(CommercialScenarioData::class, function () {
    it('calculates totals', function () {
        $scenario = CommercialScenario::factory()
            ->for($application = Application::factory()->withLoan()->create())
            ->withEntity()
            ->withEntity()
            ->create()
            ->refresh();

        $scenario->commercialScenarioEntities->each(fn ($entity) => AddApplicationPart::make($application)
            ->add($entity->business)
            ->toLoan()
            ->as(Part::keyContact())
            ->save()
        );

        expect(CommercialScenarioData::from($scenario))
            ->debtServicingMethod->toBe(DebtServicingMethod::SelectBusinesses)
            ->proposedLending->toDecimal()->toBe('2000000.00')
            ->entities->toHaveCount(2)
            ->entities->first()->proposedAmountFinanced->toDecimal()->toBe('1000000.00')
            ->entities->first()->proposedMonthlyRepayment->toDecimal()->toBe('1200000.00');
    });

    it('handles including person entities only when on part tree', function () {
        $scenario = CommercialScenario::factory()
            ->for($application = Application::factory()->withLoan()->create())
            ->withEntity()
            ->withPersonEntity()
            ->create()
            ->refresh();

        $scenario->commercialScenarioEntities->each(fn ($entity) => AddApplicationPart::make($application)
            ->add($entity->entity)
            ->toLoan()
            ->as(Part::specialPurposeVehicle())
            ->save()
        );

        CommercialScenarioEntity::factory()
            ->for($scenario)
            ->for($excludedPerson = Person::factory()
                ->soleTrader()
                ->for($application)
                ->create()
            )
            ->create();

        expect(CommercialScenarioData::from($scenario))
            ->entities->toHaveCount(2)
            ->entities->{0}->borrower->id->not->toBe($excludedPerson->id)
            ->entities->{1}->borrower->id->not->toBe($excludedPerson->id);
    });
});
