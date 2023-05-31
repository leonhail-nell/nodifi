<?php

namespace Tests\Unit;

use App\Enums\ConnectorTypeFeature;
use App\Enums\LenderFeature;
use App\Models\Application\ConnectorType;
use App\Models\Application\Lender;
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
        $model->features &= ~$feature->value;
        $model->save();

        $this->assertFalse($model->supports($feature));
        $this->assertFalse($model->query()->supports($feature)->where('id', $model->id)->exists());

        // Check the remaining supported loan types
        foreach (array_filter(
            $features::cases(),
            fn (BackedEnum $feature) => ($feature->value & $feature->value) !== $feature->value,
        ) as $type) {
            $this->assertTrue($model->supports($type));
        }
    }

    /** @test */
    public function it_supports_passing_integer()
    {
        $lender = Lender::factory()->create([
            'features' => LenderFeature::ConsumerSecured->value | LenderFeature::ConsumerUnsecured->value | LenderFeature::NovatedLease->value,
        ]);

        $this->assertTrue($lender->supports(LenderFeature::ConsumerUnsecured->value | LenderFeature::NovatedLease->value));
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

    public function supportedFeatureProvider(): iterable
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
}
