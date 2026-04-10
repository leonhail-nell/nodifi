<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Exceptions;

use RuntimeException;

final class IntroducerException extends RuntimeException
{
    private function __construct(
        string $message,
        public readonly string $field,
        public readonly bool $duplicate,
    ) {
        parent::__construct($message);
    }

    public static function alreadyIntroducer(): self
    {
        return new self(
            message: 'This individual is already an introducer for this organisation.',
            field: 'individual',
            duplicate: true,
        );
    }

    public static function invalidGroupPlatform(): self
    {
        return new self(
            message: 'This organisation is not an introducer.',
            field: 'organisationId',
            duplicate: false,
        );
    }
}
