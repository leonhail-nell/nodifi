<?php

namespace Tests\Feature\Api\Resources\Fam;

use App\Models\Application\Application;
use App\Models\Application\Assister;
use App\Models\Application\AssisterSubmission;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

final class AssisterSubmissionTest extends SubmissionResources
{
    public string $submissionModel = AssisterSubmission::class;

    public string $submissionResource = 'assister-submissions';

    #[DataProvider('externalDataProvider')]
    #[Test]
    public function it_requires_an_external_data_in_array_format_when_creating(
        ?array $externalData,
        int $status,
        ?array $returnedExternalData,
    ): void {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create();

        /** @var \App\Models\Application\Assister $assister */
        $assister = Assister::factory()->create();

        $this
            ->withResourceType('assister-submissions')
            ->doCreate([
                'type' => 'assister-submissions',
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
                    'assister' => [
                        'data' => [
                            'type' => 'assisters',
                            'id' => (string) $assister->getKey(),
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

    #[Test]
    public function it_can_update_a_single_property_in_nested_object_in_external_data(): void
    {
        parent::it_can_update_a_single_property_in_nested_object_in_external_data();
    }

    #[Test]
    public function it_can_return_a_json_object_from_external_data(): void
    {
        parent::it_can_return_a_json_object_from_external_data();
    }

    #[Test]
    public function it_identifies_active_submissions(): void
    {
        parent::it_identifies_active_submissions();
    }
}
