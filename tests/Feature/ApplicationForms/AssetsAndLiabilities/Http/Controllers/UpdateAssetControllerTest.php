<?php

declare(strict_types=1);

use App\ApplicationForms\AssetsAndLiabilities\Data\Responses\AssetFormData;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\FinancialInstitution;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class);

it('updates an asset', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $asset = $application->assets()->save(Asset::factory()->create([
        'kind_id' => (string) Kinds\Asset::cashInBank(),
        'asset_value' => 123.45,
        'financial_institution' => (string) FinancialInstitution::CBA(),
        'other_institution' => 'Bank of Haydn',
        'asset_description' => 'There is some cash in this bank.',
    ]));

    $asset->people()->saveMany([
        Person::factory()->create(),
        Person::factory()->create(),
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.forms.assets-liabilities.assets.update', [
            'application' => $application->guid,
            'asset' => $asset->id,
        ]),
        data: [
            'kind' => (string) Kinds\Asset::bus(),
            'value' => 678.90,
            'financialInstitution' => (string) FinancialInstitution::other(),
            'otherInstitution' => 'Bank of Morgo',
            'description' => 'Foo bar baz',
            'assignedTo' => [
                $person1 = Person::factory()->for($application)->create()->id,
                $person2 = Person::factory()->for($application)->create()->id,
            ],
        ]
    )
        ->assertOk()
        ->tap(function (TestResponse $response) use ($person1, $person2) {
            expect($response)->toHaveDataStructure(AssetFormData::class);

            expect($response->json())
                ->kind->toBe((string) Kinds\Asset::bus())
                ->value->value->toBe('678.90')
                ->financialInstitution->toBe((string) FinancialInstitution::other())
                ->otherInstitution->toBe('Bank of Morgo')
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

    $asset = $application->assets()->save(Asset::factory()->create());

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.forms.assets-liabilities.assets.update', [
            'application' => $application->guid,
            'asset' => $asset->id,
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
