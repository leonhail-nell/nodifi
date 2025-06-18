<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Income;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Lixi\Actions\AssociateOtherIncome;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    InvokesActions::class,
)->group('Lixi', 'Lixi-Action');

describe(AssociateOtherIncome::class, function () {
    it('associates other income to a person applicant', function () {
        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->withLoan()->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/loan-options-pkg-0b0f971b-fd49-4857-ade9-5e23ad620ecf-credit-privacy')));

        $traveler->setFamResource(
            'person-24cc2de7-e019-4b7f-a645-1200165812ae',
            ($person = $application->people()->save(Person::factory()->make()))->getKey()
        );

        $this->invokeAction(AssociateOtherIncome::class, $traveler);

        expect($person->incomes()->where([
            'kind_id' => Income::otherIncome()->value,
            'additional_notes' => null,
            'start_date' => null,
            'end_date' => null,
            'income_period' => Frequency::weekly()->value,
            'income_situation' => IncomeSituation::secondary()->value,
            'net_income' => 62_400.0,
            'net_monthly_amount' => 5_200.0,
        ])->exists())->toBeTrue();
    });
});
