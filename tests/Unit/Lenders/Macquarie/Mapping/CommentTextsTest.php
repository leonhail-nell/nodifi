<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Macquarie\Mapping;

use App\Lenders\Integrations\Macquarie\DataTransferObjects\CommentTexts;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Macquarie\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Macquarie
 * @group Lenders-Macquarie-Mapping
 */
final class CommentTextsTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_the_comment_texts(): void
    {
        $this->assertMatchesJsonSnapshot(CommentTexts::fromLoan($this->application->loan)->toArray());
    }

    /** @test */
    public function it_correctly_maps_the_comment_text_comment(): void
    {
        $this->application->loan->update([
            'submission_comments' => 'Test Submission Comment',
        ]);

        $this->assertSame($this->application->loan->submission_comments, CommentTexts::fromLoan($this->application->loan)->toArray()['comment_text_comment']);
    }
}
