<?php

declare(strict_types=1);

namespace Tests\Unit\Data;

use App\Data\FeatureData;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

#[Group('Data')]
class FeatureDataTest extends TestCase
{
    public static function itBuildsFeatureDataFromConfigDataProvider(): iterable
    {
        yield 'false values' => [
            [
                'broker_bible' => [
                    'enabled' => false,
                ],
                'serviceability_calculator' => [
                    'enabled' => false,
                ],
                'fill_application' => [
                    'enabled' => false,
                ],
                'login_with_mycrm' => [
                    'enabled' => false,
                ],
                'enablement_v2' => [
                    'enabled' => false,
                ],
                'commercial_enablement' => [
                    'enabled' => false,
                ],
            ],
            [
                'brokerBible' => false,
                'serviceabilityCalculator' => false,
                'fillApplication' => false,
                'loginWithMyCrm' => false,
                'enablementV2' => false,
                'commercialEnablement' => false,
            ],
        ];

        yield 'true values' => [
            [
                'broker_bible' => [
                    'enabled' => true,
                ],
                'serviceability_calculator' => [
                    'enabled' => true,
                ],
                'fill_application' => [
                    'enabled' => true,
                ],
                'login_with_mycrm' => [
                    'enabled' => true,
                ],
                'enablement_v2' => [
                    'enabled' => true,
                ],
                'commercial_enablement' => [
                    'enabled' => true,
                ],
            ],
            [
                'brokerBible' => true,
                'serviceabilityCalculator' => true,
                'fillApplication' => true,
                'loginWithMyCrm' => true,
                'enablementV2' => true,
                'commercialEnablement' => true,
            ],
        ];

        yield 'missing values' => [
            [],
            [
                'brokerBible' => false,
                'serviceabilityCalculator' => false,
                'fillApplication' => false,
                'loginWithMyCrm' => true,
                'enablementV2' => false,
                'commercialEnablement' => false,
            ],
        ];
    }

    #[DataProvider('itBuildsFeatureDataFromConfigDataProvider')]
    #[Test]
    public function it_builds_feature_data_from_config(array $featureConfig, array $expected): void
    {
        config(['features' => $featureConfig]);

        $data = FeatureData::fromConfig();

        $this->assertEquals($expected['brokerBible'], $data->brokerBible);
        $this->assertEquals($expected['serviceabilityCalculator'], $data->serviceabilityCalculator);
        $this->assertEquals($expected['fillApplication'], $data->fillApplication);
        $this->assertEquals($expected['loginWithMyCrm'], $data->loginWithMyCrm);
    }
}
