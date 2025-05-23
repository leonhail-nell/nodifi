<?php

declare(strict_types=1);

namespace App\Equifax\Data\Responses;

use App\Equifax\BeneficialOwner\Data\BeneficialOwnerErrorResponse;
use App\Equifax\CompanyFileCurrent\Data\CompanyFileCurrentErrorResponse;
use App\Equifax\Data\EquifaxApply\ApplyErrorResponse;
use App\Equifax\Data\EquifaxResponseData;
use App\Equifax\Data\ErrorResponse;
use App\Equifax\Enums\ErrorType;
use App\Equifax\Enums\ReportType;
use App\Equifax\Ppsr\Data\PpsrErrorResponse;
use Illuminate\Http\Response;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class FailedEquifaxData extends EquifaxResponseData
{
    public function __construct(
        public string $title,
        public string $message,
        public int $code,
    ) {}

    public static function fromErrorResponse(ErrorResponse $errorResponse): self
    {
        return new self(
            title: $errorResponse->title->value,
            message: $errorResponse->message,
            code: $errorResponse->code
        );
    }

    public static function fromReportTypeXml(ReportType $reportType, ?string $xml): self
    {
        if (is_null($xml)) {
            return self::defaultInvalidResponse();
        }

        $errorResponse = match ($reportType) {
            ReportType::Apply,
            ReportType::CommercialApply,
            ReportType::ScoreSeeker => ApplyErrorResponse::fromXml($xml),
            ReportType::CompanyBeneficialOwnership => BeneficialOwnerErrorResponse::fromXml($xml),
            ReportType::CompanyFileCurrent => CompanyFileCurrentErrorResponse::fromXml($xml),
            ReportType::PpsrSearch => PpsrErrorResponse::fromXml($xml),
            default => null,
        };

        return filled($errorResponse)
            ? self::fromErrorResponse($errorResponse)
            : self::defaultInvalidResponse();
    }

    public static function defaultInvalidResponse(): self
    {
        return new self(
            title: ErrorType::InvalidRequest->value,
            message: ErrorType::InvalidRequest->value,
            code: Response::HTTP_BAD_REQUEST
        );
    }
}
