<?php

namespace Tests\Unit;

use App\Enums\ConnectorTypeFeature;
use App\Enums\LenderFeature;
use App\Models\Application\Application;
use App\Models\Application\ConnectorType;
use App\Models\Application\Lender;
use App\Models\Application\Loan;
use BackedEnum;
use Tests\TenantedTestCase;

class SupportedFeaturesTest extends TenantedTestCase
{
    /**
     * @test
     *
     * @param  class-string<\App\Models\Model>  $model
     * @param  class-string<\BackedEnum>  $features
     *
     * @dataProvider supportedFeatureProvider
     */
    public function it_identifies_supported_features(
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
    }

    /**
     * @test
     *
     * @param  class-string<\App\Models\Model>  $model
     * @param  class-string<\BackedEnum>  $features
     *
     * @dataProvider supportedFeatureProvider
     */
    public function it_identifies_unsupported_features(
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
    }

    /** @test */
    public function it_supports_passing_integer()
    {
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
    }

    /** @test */
    public function it_supports_checking_if_any_bits_are_flipped()
    {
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
    }

    /** @test */
    public function it_returns_mulitple_matching_lenders()
    {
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
    }

    /**
     * @test
     *
     * @dataProvider connectorTypeFeatureApplicationProvider
     */
    public function it_can_resolve_a_connector_type_feature_for_an_application(
        callable $application,
        ConnectorTypeFeature $feature,
    ) {
        $this->assertSame($feature, ConnectorTypeFeature::fromApplication($application()));
    }

    public static function supportedFeatureProvider(): iterable
    {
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
    }

    public static function connectorTypeFeatureApplicationProvider(): iterable
    {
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
    }
}
