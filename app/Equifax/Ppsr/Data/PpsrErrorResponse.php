<?php

declare(strict_types=1);

namespace App\Equifax\Ppsr\Data;

use App\Equifax\Data\ErrorResponse;
use App\Equifax\Enums\ErrorType;
use Illuminate\Http\Response;
use Saloon\XmlWrangler\XmlReader;

final class PpsrErrorResponse extends ErrorResponse
{
    public static function fromXml(string $xml): self
    {
        $reader = XmlReader::fromString($xml);
        $reader->removeNamespaces();

        $message = $reader->value('additionalDetails')->first()
            ?: $reader->value('message')->first()
            ?: ErrorType::InvalidRequest->value;

        return new self(
            title: ErrorType::InvalidRequest,
            message: $message,
            code: Response::HTTP_BAD_REQUEST
        );
    }
}
