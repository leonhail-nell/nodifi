<?php

declare(strict_types=1);

use App\ApplicationForms\AssetsAndLiabilities\Data\Responses\LiabilityFormData;
use App\Enums\Kind;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Enum\Values\Frequency;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

it('creates a liability', function () {
    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $application->liabilities()->delete();
    $application->expenses()->delete();

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.forms.assets-liabilities.liabilities.store', [
            'application' => $application,
        ]),
        data: [
            'kind' => (string) Kinds\Liability::HECSHELP(),
            'assignedToKind' => Kind::Person->value,
            'description' => 'My liability.',
            'amountOwing' => '111.11',
            'amountFinanced' => '222.22',
            'creditLimit' => '333.33',
            'financialInstitution' => (string) FinancialInstitution::CBA()->value,
            'otherInstitution' => 'Bank of Haydn',
            'toBePaidOut' => true,
            'paymentAmount' => '44.44',
            'paymentFrequency' => (string) Frequency::weekly()->value,
            'assignedTo' => [
                $application->primaryApplicant()->id,
            ],
        ]
    )
        ->assertCreated()
        ->tap(fn ($response) => expect($response)->toHaveDataStructure(LiabilityFormData::class));

    expect($application->liabilities->count())->toBeOne();
    expect($application->expenses->count())->toBeOne();

    expect($application->liabilities->first())
        ->kind_id->toBe((string) Kinds\Liability::HECSHELP())
        ->description_other->toBe('My liability.')
        ->amount_owing->toBe(111.11)
        ->amount_financed->toBe(222.22)
        ->credit_limit->toBe(333.33)
        ->financial_institution->toBe((string) FinancialInstitution::CBA())
        ->other_institution->toBe('Bank of Haydn')
        ->to_be_paid_out->toBe(YesNo::Yes->value);

    expect($application->expenses->first())
        ->kind_id->toBe((string) Kinds\Expense::HECSHelp())
        ->payment_amount->toBe(44.44)
        ->payment_frequency->toBe((string) Frequency::weekly());
});

it('creates a liability for business', function () {
    $application = Application::factory()->commercialPartnership()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $application->liabilities()->delete();
    $application->expenses()->delete();

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.forms.assets-liabilities.liabilities.store', [
            'application' => $application,
        ]),
        data: [
            'kind' => (string) Kinds\Liability::HECSHELP(),
            'assignedToKind' => Kind::Business->value,
            'description' => 'My liability.',
            'amountOwing' => '111.11',
            'amountFinanced' => '222.22',
            'creditLimit' => '333.33',
            'financialInstitution' => (string) FinancialInstitution::CBA()->value,
            'otherInstitution' => 'Bank of Haydn',
            'toBePaidOut' => true,
            'paymentAmount' => '44.44',
            'paymentFrequency' => (string) Frequency::weekly()->value,
            'assignedTo' => [
                Business::factory()->for($application)->create()->id,
            ],
        ]
    )
        ->assertCreated()
        ->tap(fn ($response) => expect($response)->toHaveDataStructure(LiabilityFormData::class));

    expect($application->liabilities->count())->toBeOne();
    expect($application->expenses->count())->toBeOne();

    expect($application->liabilities->first())
        ->kind_id->toBe((string) Kinds\Liability::HECSHELP())
        ->description_other->toBe('My liability.')
        ->amount_owing->toBe(111.11)
        ->amount_financed->toBe(222.22)
        ->credit_limit->toBe(333.33)
        ->financial_institution->toBe((string) FinancialInstitution::CBA())
        ->other_institution->toBe('Bank of Haydn')
        ->to_be_paid_out->toBe(YesNo::Yes->value);

    expect($application->expenses->first())
        ->kind_id->toBe((string) Kinds\Expense::HECSHelp())
        ->payment_amount->toBe(44.44)
        ->payment_frequency->toBe((string) Frequency::weekly());
});

it('validates the payload', function ($payload, $errors) {
    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $application->liabilities()->delete();
    $application->expenses()->delete();

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.forms.assets-liabilities.liabilities.store', [
            'application' => $application,
        ]),
        data: $payload()
    )
        ->assertUnprocessable()
        ->assertValidationFields(...$errors);

    expect($application->liabilities->count())->toBe(0);
    expect($application->expenses->count())->toBe(0);
})->with([
    'Empty' => [
        fn () => [],
        [
            'kind',
            'assignedTo',
            'assignedToKind',
        ],
    ],
    'Invalid Data' => [
        fn () => [
            'kind' => (string) Kinds\Expense::mortgageInvestment(),
            'description' => 'fahdjlkslhjkafdsaflhjksdask dfaskjhdf kajshdf lkajhsdf jkahsdlkfj haslkdfh alkshd flkajshd fklash flkjdha slkfjhalksdh flkajshd flkjahsldkfjhaslkdhf aklshd flkajhsdf lkjhaslkdfh jalksjhd flkajshd lkfjhalskjhdf lkajshd flkjhasldkh flakshdf ljksdhf',
            'amountOwing' => '-111.11',
            'amountFinanced' => '-222.22',
            'creditLimit' => '-0.01',
            'financialInstitution' => 'lalala',
            'otherInstitution' => 1234,
            'toBePaidOut' => 'Yes',
            'paymentAmount' => '-44.44',
            'paymentFrequency' => 'asdf',
            'assignedTo' => [
                'foo',
            ],
        ],
        [
            'kind',
            'amountOwing',
            'assignedToKind',
            'amountFinanced',
            'creditLimit',
            'financialInstitution',
            'otherInstitution',
            'toBePaidOut',
            'paymentAmount',
            'paymentFrequency',
            'assignedTo.0',
        ],
    ],
]);
