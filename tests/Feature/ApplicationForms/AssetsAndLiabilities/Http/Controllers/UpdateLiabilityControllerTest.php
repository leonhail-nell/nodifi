<?php

declare(strict_types=1);

use App\ApplicationForms\AssetsAndLiabilities\Data\Responses\LiabilityFormData;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Liability;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class);

it('updates a liability', function () {
    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $application->liabilities()->delete();
    $application->expenses()->delete();

    $liability = FinancialObject::empty()
        ->addLiability(Liability::factory()->create([
            'kind_id' => Kinds\Liability::HECSHELP(),
        ]))
        ->attachApplication($application)
        ->liabilities->first();

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.forms.assets-liabilities.liabilities.update', [
            'application' => $application,
            'liability' => $liability,
        ]),
        data: [
            'kind' => (string) Kinds\Liability::otherLoan(),
            'description' => 'My liability.',
            'amountOwing' => '111.11',
            'amountFinanced' => '222.22',
            'creditLimit' => '333.33',
            'financialInstitution' => (string) FinancialInstitution::CBA(),
            'otherInstitution' => 'Bank of Haydn',
            'toBePaidOut' => true,
            'paymentAmount' => '44.44',
            'paymentFrequency' => (string) Frequency::weekly(),
            'assignedTo' => [
                $application->primaryApplicant()->id,
            ],
        ]
    )
        ->assertOk()
        ->tap(fn ($response) => expect($response)->toHaveDataStructure(LiabilityFormData::class));

    expect($application->liabilities->count())->toBeOne();
    expect($application->expenses->count())->toBeOne();

    expect($application->liabilities->first())
        ->kind_id->toBe((string) Kinds\Liability::otherLoan())
        ->description_other->toBe('My liability.')
        ->amount_owing->toBe(111.11)
        ->amount_financed->toBe(222.22)
        ->credit_limit->toBe(333.33)
        ->financial_institution->toBe((string) FinancialInstitution::CBA())
        ->other_institution->toBe('Bank of Haydn')
        ->to_be_paid_out->toBe(YesNo::Yes->value);

    expect($application->expenses->first())
        ->kind_id->toBe((string) Kinds\Expense::otherLoan())
        ->payment_amount->toBe(44.44)
        ->payment_frequency->toBe((string) Frequency::weekly());
});

it('updates null values', function () {
    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $application->liabilities()->delete();
    $application->expenses()->delete();

    $liability = FinancialObject::empty()
        ->addLiability(Liability::factory()->create([
            'kind_id' => Kinds\Liability::HECSHELP(),
        ]))
        ->attachApplication($application)
        ->liabilities->first();

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.forms.assets-liabilities.liabilities.update', [
            'application' => $application,
            'liability' => $liability,
        ]),
        data: [
            'kind' => (string) Kinds\Liability::otherLoan(),
            'description' => null,
            'amountOwing' => null,
            'amountFinanced' => null,
            'creditLimit' => null,
            'financialInstitution' => null,
            'otherInstitution' => null,
            'toBePaidOut' => null,
            'paymentAmount' => null,
            'paymentFrequency' => null,
            'assignedTo' => [
                $application->primaryApplicant()->id,
            ],
        ]
    )
        ->assertOk()
        ->tap(fn ($response) => expect($response)->toHaveDataStructure(LiabilityFormData::class));

    expect($application->liabilities->count())->toBeOne();
    expect($application->expenses->count())->toBeOne();

    expect($application->liabilities->first())
        ->kind_id->toBe((string) Kinds\Liability::otherLoan())
        ->description_other->toBeNull()
        ->amount_owing->toBeNull()
        ->amount_financed->toBeNull()
        ->credit_limit->toBeNull()
        ->financial_institution->toBeNull()
        ->other_institution->toBeNull()
        ->to_be_paid_out->toBe(YesNo::No->value);

    expect($application->expenses->first())
        ->kind_id->toBe((string) Kinds\Expense::otherLoan())
        ->payment_amount->toBeNull()
        ->payment_frequency->toBeNull();
});
