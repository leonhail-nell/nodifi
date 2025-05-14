<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Lixi\Actions\AssociateCreditReports;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    InvokesActions::class,
)->group('Lixi', 'Lixi-Action');

describe(AssociateCreditReports::class, function () {
    it('associates credit scores with applicants', function () {
        $fixture = $this->fixture('lixi/package/loan-options-pkg-2d60ebd5-8dcb-4b55-bc58-b98080bf204e');

        Arr::set($fixture, 'Package.Content.CreditReport', [
            [
                '@RiskScore' => 900,
                '@Source' => 'Equifax Comprehensive Score',
                '@x_Party' => 'person-5965c8ed-ac67-4eff-a8ff-47446c089438',
            ],
            [
                '@RiskScore' => 850,
                '@Source' => 'Equifax One Score',
                '@x_Party' => 'person-5965c8ed-ac67-4eff-a8ff-47446c089438',
            ],
            [
                '@RiskScore' => 861,
                '@Source' => 'Equifax Veda Score',
                '@x_Party' => 'person-5965c8ed-ac67-4eff-a8ff-47446c089438',
            ],
        ]);

        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->withLoan()->create()
        )->setLixiPackage(LixiPackage::make($fixture));

        $traveler->setFamResource(
            'person-5965c8ed-ac67-4eff-a8ff-47446c089438',
            ($person = $application->people()->save(Person::factory()->make()))->getKey()
        );

        $this->invokeAction(AssociateCreditReports::class, $traveler);

        expect($person->fresh())
            ->comprehensive_credit_score->toBe(900)
            ->one_score->toBe(850)
            ->one_to_one_score->toBe(861);
    });
});
