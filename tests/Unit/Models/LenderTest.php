<?php

declare(strict_types=1);

use App\Enums\LenderFeature;
use App\Models\Application\Lender;
use App\Models\Application\LenderQuoteAlgorithm;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('identifies a lender by quote algorithm slug', function (): void {
    /** @var \App\Models\Application\Lender $lender */
    $lender = Lender::factory()->create();

    $lender->lenderQuoteAlgorithms()->save(
        LenderQuoteAlgorithm::factory()->make([
            'slug' => 'a-test-slug',
        ])
    );

    $this->assertTrue(Lender::fromQuoteAlgorithmSlug('a-test-slug')->is($lender));
});

it('handles non existent algorighm slug', function (): void {
    $this->assertNull(Lender::fromQuoteAlgorithmSlug('non-existent'));
});

it('returns supported features in human readable format', function () {
    $lender = Lender::factory()->create([
        'features' => LenderFeature::CommercialSecured->value | LenderFeature::ConsumerSecured->value,
    ]);

    $this->assertEqualsCanonicalizing([
        'CommercialSecured',
        'ConsumerSecured',
    ], $lender->features);
});

it('identifies active lender', function () {
    expect(Lender::all()->count())->toBe(119);
    expect(Lender::forPrivacy()->get()->count())->toBe(43);

    // add new 4 lenders
    Lender::factory()->createMany([
        [
            'name' => 'Lender One',
            'slug' => 'lender-one',
            'logo' => 'lender-logo-lender-one',
            'active' => true,
            'website_url' => 'lenderOne.com',
        ],
        [
            'name' => 'Lender Two',
            'slug' => 'lender-two',
            'logo' => 'lender-logo-lender-two',
            'active' => true,
            'website_url' => 'lenderTwo.com',
        ],
        [
            'name' => 'Lender Inactive',
            'slug' => 'lender-inactive',
            'logo' => 'lender-logo-inactive',
            'active' => false,
            'website_url' => 'lenderInactive.com',
        ],
        [
            'name' => 'Lender Empty URL',
            'slug' => 'lender-empty-url',
            'logo' => 'lender-logo-empty',
            'active' => true,
            'website_url' => '',
        ],
    ]);

    expect(Lender::all()->count())->toBe(123);
    expect(Lender::forPrivacy()->get()->count())->toBe(45);
});
