<?php

declare(strict_types=1);

use App\Autograb\Requests\GetFacetsRequest;
use Illuminate\Testing\Fluent\AssertableJson;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Saloon;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

it('orders years in descending order', function () {
    Saloon::fake([
        GetFacetsRequest::class => MockResponse::make([
            'success' => true,
            'year' => [
                [
                    'value' => '2020',
                    'count' => 1,
                ],
                [
                    'value' => '2021',
                    'count' => 1,
                ],
                [
                    'value' => '2022',
                    'count' => 1,
                ],
            ],
        ]),
    ]);

    actingAs($this->resolveActor('user'));

    getJson(uri: route('api.v2.autograb.facets', ['facet' => 'year']))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has(3)
            ->where('0.value', '2022')
            ->where('1.value', '2021')
            ->where('2.value', '2020')
        );
});
