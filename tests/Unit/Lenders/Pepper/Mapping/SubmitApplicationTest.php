<?php

namespace Tests\Unit\Lenders\Pepper\Mapping;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\SubmitApplication;
use App\Lenders\Integrations\Pepper\Enum\ApplicationType;
use Spatie\Enum\Phpunit\EnumAssertions;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Pepper\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Pepper
 * @group Lenders-Pepper-Mapping
 */
final class SubmitApplicationTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_sets_notes_to_lender(): void
    {
        $this->application->loan->update([
            'submission_comments' => 'This is submission comment to Pepper.',
        ]);

        $details = SubmitApplication::fromApplication($this->application);

        $this->assertSame('This is submission comment to Pepper.', $details->messageToCreditAnalyst);
    }

    /**
     * @test
     *
     * @dataProvider applicationTypeProvider
     */
    public function it_correctly_sets_application_type(string $applicationType): void
    {
        $this->application->loan->update([
            'lender' => [
                'pepper' => [
                    'applicationType' => ApplicationType::$applicationType(),
                ],
            ],
        ]);

        $details = SubmitApplication::fromApplication($this->application);

        $this->assertInstanceOf(ApplicationType::class, $details->applicationType);
        EnumAssertions::assertSameEnum(ApplicationType::$applicationType(), $details->applicationType);
    }

    public function applicationTypeProvider(): iterable
    {
        yield 'FullDoc' => ['fullDoc'];
        yield 'FastTrack' => ['fastTrack'];
    }
}
