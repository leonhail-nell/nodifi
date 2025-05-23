<?php

declare(strict_types=1);

namespace App\Equifax\CompanyFileCurrent\Data;

use App\Equifax\Data\ErrorResponse;
use App\Equifax\Enums\ErrorType;
use Illuminate\Http\Response;
use Saloon\XmlWrangler\XmlReader;

final class CompanyFileCurrentErrorResponse extends ErrorResponse
{
    public static function fromXml(string $xml): self
    {
        $reader = XmlReader::fromString($xml);
        $reader->removeNamespaces();

        return filled($reader->element('company-file-current-response')->first())
            ? new self(
                title: ErrorType::InvalidRequest,
                message: $reader->value('detail')->first() ?: ErrorType::InvalidRequest->value,
                code: Response::HTTP_BAD_REQUEST
            )
            : new self(
                title: ErrorType::InvalidRequest,
                message: ErrorType::InvalidRequest->value,
                code: Response::HTTP_BAD_REQUEST
            );
    }
}
