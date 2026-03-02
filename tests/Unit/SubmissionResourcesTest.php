<?php

namespace Tests\Unit;

use App\Models\Application\AssisterSubmission;
use App\Models\Application\LenderSubmission;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TenantedTestCase;

class SubmissionResourcesTest extends TenantedTestCase
{
    /**
     * @return iterable<string, array{string|null, class-string}>
     */
    public static function famSubmissionResourceProvider(): iterable
    {
        yield 'assister-submissions' => [
            'assister-submissions',
            AssisterSubmission::class,
        ];

        yield 'lender-submissions' => [
            'lender-submissions',
            LenderSubmission::class,
        ];
    }

    #[DataProvider('famSubmissionResourceProvider')]
    #[Test]
    public function it_can_update_a_single_property_in_external_data(?string $submissionResource, string $model): void
    {
        $submission = $model::factory()->create([
            'external_data' => [
                'test' => '123',
                'hello' => 'world',
            ],
        ]);

        $submission->update([
            'external_data' => [
                'test' => '456',
            ],
        ]);

        $this->assertSame([
            'test' => '456',
            'hello' => 'world',
        ], $submission->external_data);
    }

    #[DataProvider('famSubmissionResourceProvider')]
    #[Test]
    public function it_can_update_a_single_property_in_nested_object_in_external_data(
        ?string $submissionResource,
        string $model,
    ): void {
        $submission = $model::factory()->create([
            'external_data' => [
                'apple' => [
                    'taste' => 'sour',
                    'colour' => 'red',
                ],
                'banana' => 'yellow',
            ],
        ]);

        $submission->update([
            'external_data' => [
                'apple' => [
                    'colour' => 'pink',
                ],
            ],
        ]);

        $this->assertSame([
            'apple' => [
                'taste' => 'sour',
                'colour' => 'pink',
            ],
            'banana' => 'yellow',
        ], $submission->external_data);
    }

    #[DataProvider('famSubmissionResourceProvider')]
    #[Test]
    public function it_can_return_a_json_object_from_external_data(?string $submissionResource, string $model): void
    {
        $submission = $model::factory()->create([
            'external_data' => [
                'test' => '123',
                'hello' => 'world',
            ],
        ]);

        $this->assertJson($submission->getRawOriginal('external_data'));
    }

    #[DataProvider('famSubmissionResourceProvider')]
    #[Test]
    public function it_can_empty_an_external_data(?string $submissionResource, string $model): void
    {
        $submission = $model::factory()->create([
            'external_data' => [
                'test' => '123',
                'hello' => 'world',
            ],
        ]);

        $submission->update([
            'external_data' => null,
        ]);

        $this->assertNull($submission->external_data);
    }

    #[DataProvider('famSubmissionResourceProvider')]
    #[Test]
    public function it_can_set_a_single_property_null_in_external_data(?string $submissionResource, string $model): void
    {
        $submission = $model::factory()->create([
            'external_data' => [
                'apple' => [
                    'taste' => 'sour',
                    'colour' => 'red',
                ],
                'banana' => 'yellow',
            ],
        ]);

        $submission->update([
            'external_data' => [
                'apple' => [
                    'taste' => null,
                ],
            ],
        ]);

        $this->assertSame([
            'apple' => [
                'taste' => null,
                'colour' => 'red',
            ],
            'banana' => 'yellow',
        ], $submission->external_data);
    }
}
