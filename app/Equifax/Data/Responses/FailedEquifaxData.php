<?php

declare(strict_types=1);

namespace App\Equifax\Data\Responses;

use App\Equifax\Data\EquifaxResponseData;
use App\Equifax\Enums\ScoreSeekerError;
use App\Equifax\Exceptions\BeneficialOwnerException;
use App\Equifax\Exceptions\CompanyFileCurrentException;
use App\Equifax\Exceptions\EquifaxClientException;
use App\Models\Application\EquifaxReport;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Vyuldashev\XmlToArray\XmlToArray;

#[TypeScript]
class FailedEquifaxData extends EquifaxResponseData
{
    public function __construct(
        public ScoreSeekerError $title,
        public string $message,
        public int $code,
    ) {}

    public static function fromModel(EquifaxReport $equifax): self
    {
        if (blank($equifax->response)) {
            return new self(
                title: ScoreSeekerError::InvalidRequest,
                message: ScoreSeekerError::InvalidRequest->value,
                code: Response::HTTP_BAD_REQUEST
            );
        }

        $xmlArray = XmlToArray::convert(
            preg_replace("/>[\\s\r\n]*</", '><', $equifax->response)
        )['soapenv:Envelope'] ?? [];

        $result = $xmlArray['soapenv:Body'] ?? $xmlArray['soap:Body'];

        [$title, $message, $code] = match (true) {
            Arr::exists($result['vs:response'] ?? [], 'vs:general-messages') => [
                ScoreSeekerError::NoReportReturned,
                EquifaxClientException::notFound($result, Response::HTTP_NOT_FOUND, $equifax->response)->getMessage(),
                Response::HTTP_NOT_FOUND,
            ],
            Arr::exists($result['soapenv:Fault']['soapenv:Detail'] ?? [], 'l7:policyResult') => [
                ScoreSeekerError::Unauthorized,
                BeneficialOwnerException::unauthorized($result, Response::HTTP_UNAUTHORIZED, $equifax->response)->getMessage(),
                Response::HTTP_UNAUTHORIZED,
            ],
            Arr::exists($result, 'soapenv:Fault') => [
                ScoreSeekerError::InvalidRequest,
                EquifaxClientException::invalidRequest($result, Response::HTTP_BAD_REQUEST, $equifax->response)->getMessage(),
                Response::HTTP_BAD_REQUEST,
            ],
            Arr::exists($result['vs:response'] ?? [], 'vs:errors') => [
                ScoreSeekerError::UnsupportedScorecard,
                EquifaxClientException::unsupportedScorecardId($result, Response::HTTP_BAD_REQUEST, $equifax->response)->getMessage(),
                Response::HTTP_BAD_REQUEST,
            ],
            Arr::exists($result['vs:response']['vs:product-data'] ?? [], 'vs:file-ban-report') => [
                ScoreSeekerError::BannedFile,
                EquifaxClientException::bannedFile($result, Response::HTTP_BAD_REQUEST, $equifax->response)->getMessage(),
                Response::HTTP_BAD_REQUEST,
            ],
            Arr::exists($result['cbo:response'] ?? [], 'cbo:error') => [
                ScoreSeekerError::InvalidRequest,
                BeneficialOwnerException::invalidRequest($result, Response::HTTP_BAD_REQUEST, $equifax->response)->getMessage(),
                Response::HTTP_BAD_REQUEST,
            ],
            Arr::exists($result['company-file-current-response'] ?? [], 'error') => [
                ScoreSeekerError::InvalidRequest,
                CompanyFileCurrentException::invalidRequest($result, Response::HTTP_BAD_REQUEST, $equifax->response)->getMessage(),
                Response::HTTP_BAD_REQUEST,
            ],
            default => [
                ScoreSeekerError::InvalidRequest,
                ScoreSeekerError::InvalidRequest->value,
                Response::HTTP_BAD_REQUEST,
            ]
        };

        return new self(
            title: $title,
            message: $message,
            code: $code
        );
    }
}
