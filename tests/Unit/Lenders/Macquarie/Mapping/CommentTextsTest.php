<?php

declare(strict_types=1);

use App\Lenders\Integrations\Macquarie\DataTransferObjects\CommentTexts;
use Tests\Unit\Lenders\Macquarie\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Macquarie', 'Lenders-Macquarie-Mapping');

it('correctly maps the comment texts', function () {
    expect(CommentTexts::fromLoan($this->application->loan)->toArray())->toMatchSnapshot();
});

it('correctly maps the comment text comment', function () {
    $this->application->loan->update([
        'submission_comments' => 'Test Submission Comment',
    ]);

    expect(CommentTexts::fromLoan($this->application->loan)->toArray()['comment_text_comment'])->toBe($this->application->loan->submission_comments);
});
