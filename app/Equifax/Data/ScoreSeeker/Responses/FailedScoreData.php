<?php

declare(strict_types=1);

namespace App\Equifax\Data\ScoreSeeker\Responses;

use App\Data\Data;
use App\Equifax\Enums\ScoreSeekerError;
use App\Equifax\Exceptions\ScoreSeekerClientException;
use App\Models\Application\EquifaxReport;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Vyuldashev\XmlToArray\XmlToArray;

class FailedScoreData extends Data
{
    public function __construct(
        public ScoreSeekerError $title,
        public string $message,
        public int $code,
    ) {
    }

    public static function fromModel(EquifaxReport $equifax): self
    {
        $result = XmlToArray::convert(
            preg_replace("/>[\\s\r\n]*</", '><', $equifax->response)
        )['soapenv:Envelope']['soapenv:Body'] ?? [];

        [$title, $message, $code] = match (true) {
            Arr::exists($result['vs:response'] ?? [], 'vs:general-messages') => [
                ScoreSeekerError::NoReportReturned,
                ScoreSeekerClientException::notFound($result, Response::HTTP_NOT_FOUND, $equifax->response)->getMessage(),
                Response::HTTP_NOT_FOUND,
            ],
            Arr::exists($result, 'soapenv:Fault') => [
                ScoreSeekerError::InvalidRequest,
                ScoreSeekerClientException::invalidRequest($result, Response::HTTP_BAD_REQUEST, $equifax->response)->getMessage(),
                Response::HTTP_BAD_REQUEST,
            ],
            Arr::exists($result['vs:response'] ?? [], 'vs:errors') => [
                ScoreSeekerError::UnsupportedScorecard,
                ScoreSeekerClientException::unsupportedScorecardId($result, Response::HTTP_BAD_REQUEST, $equifax->response)->getMessage(),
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
