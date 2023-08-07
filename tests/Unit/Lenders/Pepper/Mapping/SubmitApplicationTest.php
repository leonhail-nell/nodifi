<?php

namespace Tests\Unit\Lenders\Pepper\Mapping;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\SubmitApplication;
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
}
