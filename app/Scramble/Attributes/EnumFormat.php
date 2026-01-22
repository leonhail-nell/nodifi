<?php

declare(strict_types=1);

namespace App\Scramble\Attributes;

use Attribute;
use InvalidArgumentException;

/**
 * Specifies the format for displaying allowed enum values in API documentation.
 *
 * This attribute can be placed on Spatie Enum classes to control whether
 * Scramble documents them using labels or values by default.
 *
 * @example
 * ```php
 * #[EnumFormat('labels')]
 * class BusinessKind extends Kind {
 *     // Will be documented as: Company, Partnership, Trust
 * }
 * ```
 */
#[Attribute(Attribute::TARGET_CLASS)]
final readonly class EnumFormat
{
    public function __construct(public string $format)
    {
        throw_unless(
            condition: in_array($format, $this->allowed()),
            exception: new InvalidArgumentException(vsprintf('Invalid format `%s`. Allowed formats: %s', [
                $this->format,
                implode(', ', $this->allowed()),
            ]))
        );
    }

    /** @return string[] */
    private function allowed(): array
    {
        return ['labels', 'values'];
    }
}
