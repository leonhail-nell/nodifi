<?php

namespace Tests\Feature\Api\Resources\FAM;

use Tests\Feature\Api\Resources\FAM\SubmissionResourcesTest;
use Tests\Concerns\FactoryHelpers;
use App\Models\Application\Lender;

final class LenderSubmissionTest extends SubmissionResourcesTest
{
    public string $submissionResource = "lender-submissions";
    /**
     * @test
     * @dataProvider externalDataProvider
     */
    public function it_requires_an_external_data_in_array_format_when_creating(
        ?array $externalData,
        int $status,
        ?array $returnedExternalData
    ) {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();

        /** @var \App\Models\Application\Lender $lender */
        $lender = Lender::fromQuoteAlgorithmSlug('api-personal-now-finance');
        
        $this
            ->withResourceType('lender-submissions')
            ->doCreate([
                'type' => 'lender-submissions',
                'attributes' => [
                    'external-data' => $externalData,
                ],
                'relationships' => [
                    'application' => [
                        'data' => [
                            'type' => 'applications',
                            'id' => (string) $application->getKey(),
                        ],
                    ],
                    'lender' => [
                        'data' => [
                            'type' => 'lenders',
                            'id' => (string) $lender->getKey(),
                        ],
                    ],
                ],
            ])
            ->assertStatus($status)
            ->assertJson([
                'data' => [
                    'attributes' => [
                        'external-data' => $returnedExternalData,
                    ],
                ],
            ]);
    }

    /** @test */
    public function it_can_update_a_single_property_in_nested_object_in_external_data()
    {
        parent::it_can_update_a_single_property_in_nested_object_in_external_data();
    }

    /** @test */
    public function it_can_return_a_json_object_from_external_data()
    {
        parent::it_can_return_a_json_object_from_external_data();
    }

}
