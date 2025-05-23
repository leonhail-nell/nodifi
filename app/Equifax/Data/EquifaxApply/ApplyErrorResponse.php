<?php

declare(strict_types=1);

namespace App\Equifax\Data\EquifaxApply;

use App\Equifax\Data\ErrorResponse;
use App\Equifax\Enums\ErrorType;
use Illuminate\Http\Response;
use Saloon\XmlWrangler\XmlReader;

final class ApplyErrorResponse extends ErrorResponse
{
    public static function fromXml(string $xml): self
    {
        $reader = XmlReader::fromString($xml);
        $reader->removeNamespaces();

        $errorType = match (true) {
            filled($reader->element('general-messages')->first()) => ErrorType::NoReportReturned,
            filled($reader->element('file-ban-report')->first()) => ErrorType::BannedFile,
            filled($reader->element('errors')->first()) => ErrorType::UnsupportedScorecard,
            default => ErrorType::InvalidRequest,
        };

        return match ($errorType) {
            ErrorType::NoReportReturned => new self(
                title: ErrorType::NoReportReturned,
                message: $reader->value('message')->first() ?: 'Score was not found for the provided details.',
                code: Response::HTTP_NOT_FOUND
            ),
            ErrorType::BannedFile => new self(
                title: ErrorType::BannedFile,
                message: filled($reportedDate = $reader->value('reported-date')->first())
                    ? "Selected file is banned. Reported at {$reportedDate}"
                    : 'Selected file is banned.',
                code: Response::HTTP_BAD_REQUEST
            ),
            ErrorType::UnsupportedScorecard => new self(
                title: ErrorType::UnsupportedScorecard,
                message: $reader->value('detail')->first() ?: 'Selected scorecard is not supported for this product.',
                code: Response::HTTP_BAD_REQUEST
            ),
            default => new self(
                title: ErrorType::InvalidRequest,
                message: $reader->value('fault-string')->first() ?: $reader->value('faultstring')->first() ?: 'Request invalid',
                code: Response::HTTP_BAD_REQUEST
            ),
        };
    }
}
