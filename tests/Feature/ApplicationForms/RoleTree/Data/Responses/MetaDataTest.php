<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\RoleTree\Data\Responses;

use App\ApplicationForms\RoleTree\Data\Responses\MetaData;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Calculator;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

describe(MetaData::class, function () {
    it('returns financial scorecard id for a person with a financial scorecard', function () {
        $application = Application::factory()->withLoan()->create();

        $person = Person::factory()->create();

        $part = AddApplicationPart::make($application)
            ->add($person)
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        $scorecard = Calculator::factory()
            ->financialScorecard()
            ->for($application)
            ->hasAttached($person)
            ->create();

        expect(MetaData::fromPart($part))->financialScorecardId->toBe($scorecard->id);
    });

    it('returns empty string when person has no financial scorecard', function () {
        $application = Application::factory()->withLoan()->create();

        $person = Person::factory()->create();

        $part = AddApplicationPart::make($application)
            ->add($person)
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        expect(MetaData::fromPart($part))->financialScorecardId->toBe('');
    });

    it('returns financial scorecard id for a business with a financial scorecard', function () {
        $application = Application::factory()->withLoan()->create();

        $business = Business::factory()->create();

        $part = AddApplicationPart::make($application)
            ->add($business)
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        $scorecard = Calculator::factory()
            ->financialScorecard()
            ->for($application)
            ->hasAttached($business)
            ->create();

        expect(MetaData::fromPart($part))->financialScorecardId->toBe($scorecard->id);
    });

    it('returns empty string when business has no financial scorecard', function () {
        $application = Application::factory()->withLoan()->create();

        $business = Business::factory()->create();

        $part = AddApplicationPart::make($application)
            ->add($business)
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        expect(MetaData::fromPart($part))->financialScorecardId->toBe('');
    });

    it('returns empty string for parts with non-person/business children', function () {
        $application = Application::factory()->withLoan()->create();

        $part = Part::factory()
            ->for($application)
            ->create();

        expect(MetaData::fromPart($part))->financialScorecardId->toBe('');
    });

    it('returns correct financial scorecard when person has multiple calculators', function () {
        $application = Application::factory()->withLoan()->create();

        $person = Person::factory()->create();

        $part = AddApplicationPart::make($application)
            ->add($person)
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        // Create a non-financial scorecard calculator
        Calculator::factory()
            ->for($application)
            ->hasAttached($person)
            ->create();

        // Create the financial scorecard
        $scorecard = Calculator::factory()
            ->financialScorecard()
            ->for($application)
            ->hasAttached($person)
            ->create();

        expect(MetaData::fromPart($part))->financialScorecardId->toBe($scorecard->id);
    });

    it('returns correct financial scorecard when business has multiple calculators', function () {
        $application = Application::factory()->withLoan()->create();

        $business = Business::factory()->create();

        $part = AddApplicationPart::make($application)
            ->add($business)
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        // Create a non-financial scorecard calculator
        Calculator::factory()
            ->for($application)
            ->hasAttached($business)
            ->create();

        // Create the financial scorecard
        $scorecard = Calculator::factory()
            ->financialScorecard()
            ->for($application)
            ->hasAttached($business)
            ->create();

        expect(MetaData::fromPart($part))->financialScorecardId->toBe($scorecard->id);
    });
});
