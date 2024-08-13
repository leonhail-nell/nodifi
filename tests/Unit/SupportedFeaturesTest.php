<?php

declare(strict_types=1);

use App\Enums\ConnectorTypeFeature;
use App\Enums\LenderFeature;
use App\Models\Application\Application;
use App\Models\Application\ConnectorType;
use App\Models\Application\Lender;
use App\Models\Application\Loan;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('identifies supported features', function (
    string $model,
    string $features,
    BackedEnum $feature,
) {
    $model = $model::factory()->create([
        'features' => array_reduce(
            $features::cases(),
            fn (int $carry, BackedEnum $feature) => $carry | $feature->value,
            0
        ),
    ]);

    $this->assertTrue($model->supports($feature));
    $this->assertTrue($model->query()->supports($feature)->exists());
})->with('supportedFeatureProvider');

it('identifies unsupported features', function (
    string $model,
    string $features,
    BackedEnum $feature,
) {
    $model = $model::factory()->create([
        'features' => array_reduce(
            $features::cases(),
            fn (int $carry, BackedEnum $feature) => $carry | $feature->value,
            0
        ),
    ]);

    // Remove the bit for the loan type we want to test
    $model->features = $model->getRawOriginal('features') ^ $feature->value;
    $model->save();

    $this->assertFalse($model->supports($feature));
    $this->assertFalse($model->query()->supports($feature)->where('id', $model->id)->exists());

    // Check the remaining supported loan types
    foreach (array_filter(
        $features::cases(),
        fn (BackedEnum $feature) => ($feature->value & $feature->value) !== $feature->value,
    ) as $type) {
        $this->assertTrue($model->supportsAll($type));
    }
})->with('supportedFeatureProvider');

it('supports passing integer', function () {
    $lender = Lender::factory()->create([
        'features' => LenderFeature::ConsumerSecured->value | LenderFeature::ConsumerUnsecured->value | LenderFeature::NovatedLease->value,
    ]);

    $this->assertTrue($lender->supports(LenderFeature::ConsumerSecured->value));
    $this->assertFalse($lender->supports(LenderFeature::ConsumerUnsecured->value | LenderFeature::CommercialSecured->value | LenderFeature::NovatedLease->value));

    $this->assertTrue(
        $lender
            ->query()
            ->supports(LenderFeature::ConsumerUnsecured->value | LenderFeature::NovatedLease->value)
            ->where('id', $lender->id)
            ->exists()
    );

    $this->assertTrue(
        $lender
            ->query()
            ->supports(LenderFeature::ConsumerUnsecured->value | LenderFeature::CommercialSecured->value | LenderFeature::NovatedLease->value)
            ->where('id', $lender->id)
            ->doesntExist()
    );
});

it('supports supports checking if any bits are flipped', function () {
    $lender = Lender::factory()->create([
        'features' => LenderFeature::ConsumerSecured->value | LenderFeature::ConsumerUnsecured->value,
    ]);

    $this->assertTrue($lender->supportsAny([
        LenderFeature::ConsumerSecured,
        LenderFeature::CommercialSecured,
    ]));

    $this->assertTrue($lender->query()->supportsAny([
        LenderFeature::ConsumerSecured,
        LenderFeature::CommercialSecured,
    ])->where('id', $lender->id)->exists());
});

it('returns multiple matching lenders', function () {
    [$lenderA, $lenderB, $lenderC, $lenderD] = Lender::factory()->createMany([
        [
            'features' => LenderFeature::ConsumerSecured,
        ],
        [
            'features' => LenderFeature::ConsumerUnsecured,
        ],
        [
            'features' => LenderFeature::CommercialSecured,
        ],
        [
            'features' => LenderFeature::CommercialUnsecured,
        ],
    ]);

    $lenders = Lender::query()->supportsAny([
        LenderFeature::ConsumerSecured,
        LenderFeature::CommercialSecured,
    ])->get();

    $this->assertTrue($lenders->contains('id', $lenderA->id));
    $this->assertTrue($lenders->contains('id', $lenderC->id));

    $this->assertTrue($lenders->doesntContain('id', $lenderB->id));
    $this->assertTrue($lenders->doesntContain('id', $lenderD->id));
});

it('can resolve a connector type feature for an application', function (
    callable $application,
    ConnectorTypeFeature $feature,
) {
    $this->assertSame($feature, ConnectorTypeFeature::fromApplication($application()));
})->with('connectorTypeFeatureApplicationProvider');

dataset('supportedFeatureProvider', function () {
    foreach ([
        [Lender::class, LenderFeature::class],
        [ConnectorType::class, ConnectorTypeFeature::class],
    ] as $featureset) {
        [$model, $features] = $featureset;

        foreach ($features::cases() as $feature) {
            yield vsprintf('%s - %s', [
                class_basename($model),
                $feature->name,
            ]) => [
                $model,
                $features,
                $feature,
            ];
        }
    }
});

dataset('connectorTypeFeatureApplicationProvider', function () {
    yield 'Commercial - Secured' => [
        fn () => Application::factory()->has(Loan::factory(['finance_for_business_purposes' => 'Yes']))->create(),
        ConnectorTypeFeature::CommercialSecured,
    ];

    yield 'Commercial - Unsecured' => [
        fn () => Application::factory()->has(Loan::factory(['finance_for_business_purposes' => 'Yes'])->unsecured())->create(),
        ConnectorTypeFeature::CommercialUnsecured,
    ];

    yield 'Consumer - Secured' => [
        fn () => Application::factory()->has(Loan::factory(['finance_for_business_purposes' => 'No']))->create(),
        ConnectorTypeFeature::ConsumerSecured,
    ];

    yield 'Consumer - Unsecured' => [
        fn () => Application::factory()->has(Loan::factory(['finance_for_business_purposes' => 'No'])->unsecured())->create(),
        ConnectorTypeFeature::ConsumerUnsecured,
    ];
});
