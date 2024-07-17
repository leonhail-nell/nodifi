<?php

declare(strict_types=1);

use App\ApplicationForms\AssetsAndLiabilities\Data\Responses\AssetFormData;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Enum\Values\Frequency;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

it('creates an asset', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.forms.assets-liabilities.assets.store', [
            'application' => $application->guid,
        ]),
        data: [
            'kind' => (string) Kinds\Asset::bus(),
            'value' => 123.45,
            'financialInstitution' => (string) FinancialInstitution::CBA(),
            'otherInstitution' => 'Bank of Haydn',
            'description' => 'Foo bar baz',
            'assignedTo' => [
                $person1 = Person::factory()->for($application)->create()->id,
                $person2 = Person::factory()->for($application)->create()->id,
            ],
        ]
    )
        ->assertCreated()
        ->tap(function (TestResponse $response) use ($person1, $person2) {
            expect($response)->toHaveDataStructure(AssetFormData::class);

            expect($response->json())
                ->kind->toBe((string) Kinds\Asset::bus())
                ->value->value->toBe('123.45')
                ->financialInstitution->toBe((string) FinancialInstitution::CBA())
                ->otherInstitution->toBe('Bank of Haydn')
                ->description->toBe('Foo bar baz')
                ->assignedTo->toEqualCanonicalizing([
                    $person1,
                    $person2,
                ]);
        });
});

it('validates an asset', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.forms.assets-liabilities.assets.store', [
            'application' => $application->guid,
        ]),
        data: [
            'kind' => 'LALALA',
            'value' => -123.45,
            'financialInstitution' => 'MY BANK',
            'otherInstitution' => 'kajsdh flkajsh dflkasjhdf lkjahsdlkfjh aslkdhf ;kjqhefp;iouqhwe;kjadsnfnbaqshfe ;jasndf lkajhs df;ahsdfjhna s;ldkjfh;askljndfl;ashjdfep;iahjf;kjlasdh ;f jh;as hj fg;asdjhfg; asdjhg;sdj fg; jsd;f goi jsd;oifgj ;sdjfg ; asidjgt;oirsj gs;odi s gjr;woisdej rgt;poidsfjoi gjgsdklf',
            'description' => 'uasdhf aalsjkdh f;laksjdf; likajsf;poijas;dlkmfnqpnevuiopnadsp;ofgi j;adsifjg;adijfg;oisdjfg;knsdlknjglaidh;rfgihs;dfioj ghoisd jhfg;oiajd ;fgi js;difjg oidasj gdfklj gslkdhjfglksjdhfgklsjdh flgkjhsdlkfgjh lsdkh fglksdjhfg;adh;fghjs dlkjfhg; sdfhjkg; slkdasdfa',
            'assignedTo' => [
                Person::factory()->create()->id,
                Person::factory()->create()->id,
                Person::factory()->create()->id,
            ],
        ]
    )
        ->assertBadRequest()
        ->assertValidationFields(
            'kind',
            'value',
            'financialInstitution',
            'otherInstitution',
            'description',
            'assignedTo',
            'assignedTo.0',
            'assignedTo.1',
            'assignedTo.2',
        );
});

it('creates an asset with a liability', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.forms.assets-liabilities.assets.store', [
            'application' => $application->guid,
        ]),
        data: [
            'kind' => (string) Kinds\Asset::bus(),
            'value' => '123.45',
            'financialInstitution' => (string) FinancialInstitution::CBA(),
            'otherInstitution' => 'Bank of Haydn',
            'description' => 'Foo bar baz',
            'assignedTo' => [
                $person1 = Person::factory()->for($application)->create()->id,
                $person2 = Person::factory()->for($application)->create()->id,
            ],
            'liability' => [
                'kind' => (string) Kinds\Liability::otherAssetLoan(),
                'description' => 'My bus has a loan.',
                'amountOwing' => '100.00',
                'amountFinanced' => '120.12',
                'creditLimit' => '2001.12',
                'financialInstitution' => (string) FinancialInstitution::CBA(),
                'otherInstitution' => 'Bank of James',
                'toBePaidOut' => true,
                'paymentAmount' => 12.12,
                'paymentFrequency' => (string) Frequency::weekly(),
            ],
        ]
    )
        ->assertCreated()
        ->tap(function (TestResponse $response) use ($person1, $person2) {
            expect($response)->toHaveDataStructure(AssetFormData::class);

            expect($response->json())
                ->kind->toBe((string) Kinds\Asset::bus())
                ->value->value->toBe('123.45')
                ->financialInstitution->toBe((string) FinancialInstitution::CBA())
                ->otherInstitution->toBe('Bank of Haydn')
                ->description->toBe('Foo bar baz')
                ->assignedTo->toEqualCanonicalizing([
                    $person1,
                    $person2,
                ]);

            expect($response->json('liability'))
                ->kind->toBe((string) Kinds\Liability::otherAssetLoan())
                ->description->toBe('My bus has a loan.')
                ->amountOwing->value->toBe('100.00')
                ->amountFinanced->value->toBe('120.12')
                ->creditLimit->value->toBe('2001.12')
                ->financialInstitution->toBe((string) FinancialInstitution::CBA())
                ->otherInstitution->toBe('Bank of James')
                ->toBePaidOut->toBeTrue()
                ->paymentAmount->value->toBe('12.12')
                ->paymentFrequency->toBe((string) Frequency::weekly())
                ->assignedTo->toEqualCanonicalizing([
                    $person1,
                    $person2,
                ]);
        });
});
