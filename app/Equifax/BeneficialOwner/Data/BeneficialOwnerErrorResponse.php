<?php

declare(strict_types=1);

namespace App\Equifax\BeneficialOwner\Data;

use App\Equifax\Data\ErrorResponse;
use App\Equifax\Enums\ErrorType;
use Illuminate\Http\Response;
use Saloon\XmlWrangler\XmlReader;

final class BeneficialOwnerErrorResponse extends ErrorResponse
{
    public static function fromXml(string $xml): self
    {
        $reader = XmlReader::fromString($xml);
        $reader->removeNamespaces();

        return filled($reader->element('policyResult')->first())
            ? new self(
                title: ErrorType::Unauthorized,
                message: $reader->value('status')->first() ?: 'Authentication Failed',
                code: Response::HTTP_UNAUTHORIZED
            )
            : new self(
                title: ErrorType::InvalidRequest,
                message: $reader->value('fault-string')->first() ?: $reader->value('faultstring')->first() ?: ErrorType::InvalidRequest->value,
                code: Response::HTTP_BAD_REQUEST
            );
    }
}
