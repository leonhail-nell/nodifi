<?php

declare(strict_types=1);

namespace App\Equifax\OrganisationIdentification\Data;

use Saloon\XmlWrangler\Data\Element;
use Stringable;

final readonly class ErrorResponse implements Stringable
{
    public function __construct(
        public string $errorType,
        public string $errorMessage,
    ) {}

    public static function fromElement(Element $element): self
    {
        return new self(
            errorType: data_get($element->getContent(), 'error-type')?->getContent() ?? 'Unknown error type',
            errorMessage: data_get($element->getContent(), 'error-description')?->getContent() ?? 'Unknown error',
        );
    }

    public static function fromBCAElement(Element $element): self
    {
        return new self(
            errorType: $element->getAttribute('type'),
            errorMessage: data_get($element->getContent(), 'BCAerror-description')?->getContent() ?? 'Unknown error',
        );
    }

    public function __toString(): string
    {
        return sprintf('%s: %s', $this->errorType, $this->errorMessage);
    }
}
