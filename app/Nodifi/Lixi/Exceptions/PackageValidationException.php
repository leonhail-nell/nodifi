<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Exceptions;

use InvalidArgumentException;
use Throwable;

class PackageValidationException extends InvalidArgumentException
{
    public function __construct(
        string $message = '',
        int $code = 0,
        ?Throwable $previous = null,
        public protected(set) ?string $key = null,
    ) {
        parent::__construct($message, $code, $previous);
    }

    public static function missingApplicant(): self
    {
        return new self('Unable to determine loan applicant from package content.', key: 'Package.Content.Application.Applicant');
    }
}
