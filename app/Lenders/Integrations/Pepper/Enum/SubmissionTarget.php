<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum;

enum SubmissionTarget: string
{
    case Draft = 'Draft';

    case Credit = 'Credit';

    public static function fromSubmissionRequired(bool $submissionRequired): self
    {
        return $submissionRequired ? self::Credit : self::Draft;
    }

    public function isSubmissionRequired(): bool
    {
        return $this === self::Credit;
    }
}
