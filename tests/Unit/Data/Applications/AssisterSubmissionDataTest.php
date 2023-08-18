<?php

declare(strict_types=1);

namespace Tests\Unit\Data\Applications;

use App\Data\Applications\AssisterSubmissionData;
use App\Models\Application\Assister;
use App\Models\Application\AssisterSubmission;
use App\Nodifi\Enum\Values\Assister as ValuesAssister;
use Tests\TestCase;

/**
 * @group Data
 */
class AssisterSubmissionDataTest extends TestCase
{
    /**
     * @test
     *
     * @dataProvider assisterSubmissionProvider
     */
    public function it_creates_from_assister_submissions($attributes)
    {
        $assisterSubmission = new AssisterSubmission();
        $assisterSubmission->forceFill($attributes);
        $assisterSubmission->setRelation('assister', Assister::make([
            'name' => 'foo',
            'slug' => ValuesAssister::nodifiReferralHub(),
        ]));

        $data = AssisterSubmissionData::from($assisterSubmission);

        $this->assertInstanceOf(AssisterSubmissionData::class, $data);
    }

    public function assisterSubmissionProvider(): iterable
    {
        yield [
            [
                'id' => 1,
                'application_id' => 1,
                'assister_id' => 1,
                'active' => 0,
                'external_data' => [],
            ],
        ];
    }
}
