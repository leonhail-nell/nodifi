<?php

declare(strict_types=1);

namespace Tests\Feature\Api\Resources\Fam;

use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Models\Application\LenderSubmission;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

final class LenderSubmissionTest extends SubmissionResources
{
    public string $submissionModel = LenderSubmission::class;

    public string $submissionResource = 'lender-submissions';

    public static function statusMessageProvider()
    {
        return [
            'Lender Submission Successful' => ['Lender Submission Successful', 201],
            'Lender Submission Failed' => ['Lender Submission Failed', 201],
            'Lender Submission Dispatched' => ['Lender Submission Dispatched', 201],
            "It's Complicated" => ["It's Complicated", 422],
            'Null' => [null, 201],
        ];
    }

    #[DataProvider('externalDataProvider')]
    #[Test]
    public function it_requires_an_external_data_in_array_format_when_creating(
        ?array $externalData,
        int $status,
        ?array $returnedExternalData,
    ): void {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create();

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

    #[DataProvider('statusMessageProvider')]
    #[Test]
    public function it_requires_valid_status_when_creating(?string $statusName, int $status): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create();

        /** @var \App\Models\Application\Lender $lender */
        $lender = Lender::fromQuoteAlgorithmSlug('api-personal-now-finance');

        $this
            ->withResourceType('lender-submissions')
            ->doCreate([
                'type' => 'lender-submissions',
                'attributes' => [
                    'status' => $statusName,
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
            ->assertStatus($status);
    }
}
